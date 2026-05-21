<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_pelanggan_model extends CI_Model {

    private $table = 'jenis_pelanggan';

    public function tabel($where = null) {
        $this->db->where('id_cabang', $this->session->userdata('id_cabang'));
        if ($where) {
            $this->db->where($where);
        }
        return $this->db->get($this->table);
    }

    public function detail($id) {
        $this->db->where('id', $id);
        return $this->db->get($this->table);
    }

    public function insert($data) {
        if (!isset($data['id_cabang'])) {
            $data['id_cabang'] = $this->session->userdata('id_cabang');
        }
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}
