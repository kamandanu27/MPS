<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ApiServer extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        
        // CORS Headers
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding, Authorization");
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            exit(0);
        }
    }

    private function _get_cabang() {
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');
        
        if (empty($auth_header)) {
            $this->_response(['status' => false, 'message' => 'Missing Authorization Header'], 401);
        }

        $parts = explode(' ', $auth_header);
        if (count($parts) < 2 || strtolower($parts[0]) !== 'bearer') {
            $this->_response(['status' => false, 'message' => 'Invalid Authorization Format'], 401);
        }

        $token = $parts[1];
        
        // 1. Check global API key from pengaturan table first
        $pengaturan = $this->db->get('pengaturan')->row();
        if ($pengaturan && isset($pengaturan->sync_key) && $pengaturan->sync_key === $token) {
            // Key matches global pengaturan — try to find cabang by sync_key, or return a default object
            $cabang = $this->db->get_where('cabang', ['sync_key' => $token])->row();
            if (!$cabang) {
                // Return first cabang as default context
                $cabang = $this->db->get('cabang')->row();
            }
            if ($cabang) return $cabang;
        }

        // 2. Fallback: Find cabang by its own sync_key column
        $cabang = $this->db->get_where('cabang', ['sync_key' => $token])->row();
        
        if (!$cabang) {
            $this->_response(['status' => false, 'message' => 'Invalid Sync Key / Unregistered Store. Pastikan API Key di lokal sama dengan di server pusat.'], 403);
        }
        
        return $cabang;
    }

    private function _response($data, $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // Endpoint for receiving pushed data from stores
    public function receive() {
        $cabang = $this->_get_cabang();
        
        $input = file_get_contents('php://input');
        $payload = json_decode($input, true);
        
        if (!isset($payload['data']) || !is_array($payload['data'])) {
            $this->_response(['status' => false, 'message' => 'Invalid payload structure'], 400);
        }

        $this->db->trans_start();

        foreach ($payload['data'] as $item) {
            $table = $item['table_name'] ?? '';
            $record_id = $item['record_id'] ?? '';
            $action = $item['action'] ?? '';
            $data = $item['data'] ?? [];

            if (empty($table) || empty($record_id) || empty($action)) continue;
            
            // Validate table exists to prevent SQL injection or bad data
            if (!$this->db->table_exists($table)) continue;

            // Optional: Skip triggers if we had a way, but CI doesn't have an easy way. 
            // However, the triggers on the server will just queue syncs back...
            // To prevent echo loops, we can set a session variable or use a specific DB user, but
            // for now, we just insert. The server's sync_queue won't be processed anyway since it's the server.

            if ($action === 'delete') {
                $this->db->where('id', $record_id)->delete($table);
            } else {
                if (!empty($data)) {
                    // Force tag the data with this cabang's ID to prevent mixing
                    if ($this->db->field_exists('id_cabang', $table)) {
                        $data['id_cabang'] = $cabang->id;
                    }
                    
                    // Upsert mechanism (Replace into)
                    // Building REPLACE INTO query manually for CI3
                    $keys = array_keys($data);
                    $values = array_values($data);
                    
                    $escaped_values = array_map(function($val) {
                        return $val === null ? 'NULL' : $this->db->escape($val);
                    }, $values);

                    $sql = "REPLACE INTO `" . $table . "` (`" . implode("`, `", $keys) . "`) VALUES (" . implode(", ", $escaped_values) . ")";
                    $this->db->query($sql);
                }
            }
        }

        $this->db->trans_complete();

        $processed_count = count($payload['data']);

        if ($this->db->trans_status() === FALSE) {
            $this->_response(['status' => false, 'message' => 'Database transaction failed'], 500);
        } else {
            $this->_response([
                'status' => true, 
                'message' => 'Batch received and processed',
                'processed' => $processed_count
            ]);
        }
    }

    // Endpoint for offline stores to pull all their data for Disaster Recovery
    public function pull_all() {
        $cabang = $this->_get_cabang();
        
        $tables_to_pull = [
            'daftar_akun', 'kategori_akun', 'barang', 'kategori', 'satuan', 'produk_satuan', 'harga_tier',
            'pelanggan', 'jenis_pelanggan', 'supplier',
            'jurnal', 'kas', 'penjualan', 'penjualan_detail', 'pembelian_detail',
            'retur_jual_detail', 'retur_beli_detail', 'stok_detail', 'stok_opname', 'stok_opname_detail',
            'hutang_bayar', 'piutang_bayar', 'poin_history'
        ];

        $dump = [];

        foreach ($tables_to_pull as $table) {
            if ($this->db->table_exists($table)) {
                // If table has id_cabang, filter by this cabang.
                // Otherwise, pull all (e.g., master data shared across branches if applicable, but usually we filter)
                if ($this->db->field_exists('id_cabang', $table)) {
                    // Also include records where id_cabang is NULL (shared global master data)
                    $this->db->group_start()
                             ->where('id_cabang', $cabang->id)
                             ->or_where('id_cabang IS NULL', null, false)
                             ->group_end();
                }
                
                $rows = $this->db->get($table)->result_array();
                if (!empty($rows)) {
                    $dump[$table] = $rows;
                }
            }
        }

        $this->_response([
            'status' => true, 
            'message' => 'Data extraction successful',
            'cabang' => $cabang->nama_cabang,
            'data' => $dump
        ]);
    }
}
