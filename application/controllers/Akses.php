<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akses extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login();
        cek_akses('akses'); // Only admin/authorized can manage roles
        $this->load->model('Akses_model');
        $this->load->model('Pengaturan_model');
        $this->load->model('Audit_model');
        $this->load->helper('alert');
    }

    public function index($role = 'kasir') {
        $allowed_roles = ['admin', 'kasir', 'manager'];
        if (!in_array($role, $allowed_roles)) {
            $role = 'kasir';
        }

        $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => 'Management Akses Role',
            'role_aktif' => $role,
            'access_list' => $this->Akses_model->get_role_access($role),
            'roles' => $allowed_roles
        ];
        $this->load->view('akses/index', $data);
    }

    public function update() {
        $id = $this->input->post('id');
        $field = $this->input->post('field');
        $value = $this->input->post('value');

        $data = [$field => $value];
        $update = $this->Akses_model->update_access($id, $data);

        if ($update) {
            $this->Audit_model->log('Update Akses', 'user_access', $id, "Mengubah permission $field pada ID $id menjadi $value");
            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false]);
        }
    }
}
