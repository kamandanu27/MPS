<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sync extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /** Alias for the sync button in footer */
    public function run() {
        return $this->process_queue();
    }

    public function process_queue() {
        $pengaturan = $this->db->get('pengaturan')->row();
        $sync_url = $pengaturan->sync_url ?? ''; 
        $sync_key = $pengaturan->sync_key ?? '';
        
        if (empty($sync_url)) {
            echo json_encode(['status' => false, 'message' => 'Sync URL not configured. Harap set sync_url di tabel pengaturan.']);
            return;
        }

        // Mengambil batch 10 data
        $this->db->where_in('status', ['pending', 'failed']);
        $this->db->where('retry_count <', 5);
        $this->db->order_by('created_at', 'ASC');
        $this->db->limit(10);
        $queue = $this->db->get('sync_queue')->result();

        if (empty($queue)) {
            echo json_encode(['status' => true, 'message' => 'No items to sync']);
            return;
        }

        $payload = [];
        $id_cabang_lokal = $pengaturan->id_cabang ?? '1';
        
        foreach ($queue as $q) {
            $item = [
                'queue_id' => $q->id,
                'table_name' => $q->table_name,
                'record_id' => $q->record_id,
                'action' => $q->action,
                'id_cabang' => $id_cabang_lokal, // Kirim ID Cabang lokal
                'data' => null
            ];

            if ($q->action != 'delete') {
                $row = $this->db->where('id', $q->record_id)->get($q->table_name)->row_array();
                if ($row) {
                    $item['data'] = $row;
                } else {
                    $item['action'] = 'delete';
                }
            }
            $payload[] = $item;
        }

        // Endpoint di server menggunakan route: api/sync/receive
        $ch = curl_init(rtrim($sync_url, '/') . '/api/sync/receive');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['data' => $payload]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $sync_key
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($httpcode == 200 && $response) {
            $res = json_decode($response, true);
            if (isset($res['status']) && $res['status'] === true) {
                // Berhasil
                $count_processed = $res['processed'] ?? count($queue);
                foreach ($queue as $q) {
                    $this->db->where('id', $q->id)->update('sync_queue', ['status' => 'synced', 'last_error' => '']);
                }
                echo json_encode(['status' => true, 'message' => "Berhasil menyinkronkan $count_processed data ke server pusat.", 'count' => $count_processed]);
                return;
            } else {
                $error_msg = isset($res['message']) ? $res['message'] : 'Server returned error: ' . $response;
            }
        } else {
            $error_msg = $error ? $error : "HTTP Code: $httpcode. Response: " . $response;
        }

        // Gagal, tambah retry count
        foreach ($queue as $q) {
            $this->db->where('id', $q->id)
                     ->set('status', 'failed')
                     ->set('retry_count', 'retry_count + 1', FALSE)
                     ->set('last_error', $error_msg)
                     ->update('sync_queue');
        }
        
        echo json_encode(['status' => false, 'message' => 'Sync failed', 'error' => $error_msg]);
    }

    public function pull_restore() {
        $pengaturan = $this->db->get('pengaturan')->row();
        $sync_url = $pengaturan->sync_url ?? ''; 
        $sync_key = $pengaturan->sync_key ?? '';
        
        if (empty($sync_url)) {
            echo json_encode(['status' => false, 'message' => 'Sync URL not configured. Harap set sync_url di tabel pengaturan.']);
            return;
        }

        // Endpoint di server menggunakan route: api/sync/pull
        $ch = curl_init(rtrim($sync_url, '/') . '/api/sync/pull');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $sync_key
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 120); // Longer timeout for bulk download

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($httpcode == 200 && $response) {
            $res = json_decode($response, true);
            if (isset($res['status']) && $res['status'] === true) {
                // Berhasil mendapatkan data, mulai proses timpa data lokal
                $this->db->trans_start();

                // Kita asumsikan array tables berurutan dari response
                foreach ($res['data'] as $table => $rows) {
                    if (!$this->db->table_exists($table)) continue;
                    
                    // Untuk keamanan dan meminimalisir tabrakan data, kita bisa melakukan TRUNCATE 
                    // pada transaksi yang spesifik cabang, atau REPLACE INTO untuk semuanya.
                    // Menggunakan REPLACE INTO lebih aman karena kita tidak menghapus data master (seperti akun)
                    // yang tidak ikut ter-download.
                    foreach ($rows as $row) {
                        $keys = array_keys($row);
                        $values = array_values($row);
                        $escaped_values = array_map(function($val) {
                            return $val === null ? 'NULL' : $this->db->escape($val);
                        }, $values);

                        $sql = "REPLACE INTO `" . $table . "` (`" . implode("`, `", $keys) . "`) VALUES (" . implode(", ", $escaped_values) . ")";
                        $this->db->query($sql);
                    }
                }

                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE) {
                    echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data restore ke database lokal.']);
                } else {
                    echo json_encode(['status' => true, 'message' => 'Data berhasil direstore dari server. Cabang: ' . $res['cabang']]);
                }
                return;
            } else {
                $error_msg = isset($res['message']) ? $res['message'] : 'Server returned error: ' . $response;
            }
        } else {
            $error_msg = $error ? $error : "HTTP Code: $httpcode. Response: " . $response;
        }

        echo json_encode(['status' => false, 'message' => 'Pull Restore failed', 'error' => $error_msg]);
    }
}
