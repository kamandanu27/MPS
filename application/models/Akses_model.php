<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akses_model extends CI_Model {

    public function get_role_access($role = null) {
        if ($role) {
            $this->db->where('role', $role);
        }
        return $this->db->get('user_access')->result();
    }

    public function get_modules() {
        $this->db->select('module');
        $this->db->distinct();
        return $this->db->get('user_access')->result();
    }

    public function update_access($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('user_access', $data);
    }
}
