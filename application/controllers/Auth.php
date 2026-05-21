<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->model('Audit_model');
        $this->load->model('Pengaturan_model');
    }

    public function index() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $this->load->view('auth/login', $data);
    }

    public function proses_login()
    {
        $username = $this->input->post('username');
        $password = hash('sha256', $this->input->post('password')); // pastikan pakai sha256
        $cek = $this->Auth_model->login($username, $password);

        if ($cek) {
            $cabang = $this->db->get_where('cabang', ['id' => $cek->id_cabang])->row();
            $data = [
                'user_id'   => $cek->id,
                'username'  => $cek->username,
                'nama'      => $cek->nama,
                'role'      => $cek->role,
                'id_cabang' => $cek->id_cabang,
                'nama_cabang' => $cabang ? $cabang->nama_cabang : 'Pusat',
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($data);
            
            // Log audit
            $this->Audit_model->log('Login', 'users', $cek->id, 'Pengguna berhasil masuk ke sistem');
            
            echo json_encode(['status' => 'success', 'message' => 'Login berhasil!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Username atau password salah!']);
        }
    }


    public function logout() {
        $this->Audit_model->log('Logout', 'users', $this->session->userdata('user_id'), 'Pengguna keluar dari sistem');
        $this->session->sess_destroy();
        redirect('auth');
    }
}

