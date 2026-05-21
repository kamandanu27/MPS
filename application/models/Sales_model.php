<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all() {
        $this->db->where('id_cabang', $this->session->userdata('id_cabang'));
        return $this->db->get('sales')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('sales', ['id' => $id])->row();
    }

    public function insert($data) {
        if (!isset($data['id_cabang'])) {
            $data['id_cabang'] = $this->session->userdata('id_cabang');
        }
        return $this->db->insert('sales', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('sales', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('sales');
    }
}
