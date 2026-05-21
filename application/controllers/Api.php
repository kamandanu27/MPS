<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pengaturan_model');
        // allow CORS for API
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    }

    private function _cek_auth() {
        $pengaturan = $this->Pengaturan_model->get_data();
        if ($pengaturan->sync_mode !== 'online') {
            $this->_response(['status' => false, 'message' => 'API is disabled. Server is not in online mode.']);
        }

        $inputData = json_decode(file_get_contents('php://input'), true);
        if (!$inputData || !isset($inputData['api_key'])) {
            $this->_response(['status' => false, 'message' => 'Missing Payload or API Key.']);
        }

        if ($inputData['api_key'] !== $pengaturan->sync_key) {
            $this->_response(['status' => false, 'message' => 'Invalid API Key.']);
        }

        return $inputData;
    }

    public function push_data() {
        $payload = $this->_cek_auth();
        
        if (!isset($payload['data']) || !is_array($payload['data'])) {
            $this->_response(['status' => false, 'message' => 'No data payload provided']);
        }

        $processed_tables = [];
        $errors = [];

        // Begin transaction for safety
        $this->db->trans_start();

        foreach ($payload['data'] as $table => $rows) {
            if (!is_array($rows)) continue;

            foreach ($rows as $row) {
                if (!isset($row['uuid'])) continue;
                
                $uuid = $row['uuid'];
                // Set sync status for the receiver explicitly to synced
                $row['sync_status'] = 'synced';
                $row['sync_date'] = date('Y-m-d H:i:s');
                
                // Cek apakah data sudah ada
                $exists = $this->db->where('uuid', $uuid)->get($table)->row();
                
                if ($exists) {
                    // Update
                    unset($row['id']); // Prevent overriding PK natively
                    $this->db->where('uuid', $uuid);
                    $this->db->update($table, $row);
                } else {
                    // Insert
                    $this->db->insert($table, $row);
                }
            }
            $processed_tables[] = $table;
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->_response(['status' => false, 'message' => 'Database Transaction Failed', 'processed' => $processed_tables]);
        }

        $this->_response([
            'status' => true, 
            'message' => 'Data synced successfully', 
            'processed' => $processed_tables
        ]);
    }

    private function _response($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
