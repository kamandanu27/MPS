<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        cek_login(); 
        $this->load->model('Pengguna_model');
        $this->load->model('Pengaturan_model');
        $this->load->model('Audit_model');
        $this->load->helper('alert'); 
    }

    public function index()
    {
        $id = $this->session->userdata('user_id');
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = "Profil Saya";
        $data['user'] = $this->Pengguna_model->detail($id)->row_array();
        
        $this->load->view('profile/index', $data);
    }

    public function update()
    {
        $id = $this->session->userdata('user_id');
        $nama = $this->input->post('nama');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $konfirmasi = $this->input->post('konfirmasi_password');

        if (!$nama || !$username) {
            echo json_encode(['status' => false, 'message' => 'Nama dan Username wajib diisi']);
            return;
        }

        $data = [
            'id' => $id,
            'nama' => $nama,
            'username' => $username,
        ];

        if ($password != '') {
            if ($password !== $konfirmasi) {
                echo json_encode(['status' => false, 'message' => 'Konfirmasi password tidak cocok']);
                return;
            }
            $data['password'] = hash('sha256', $password);
        }

        $this->Pengguna_model->update($data);

        // Update session data if username changed
        $this->session->set_userdata('username', $username);

        $this->Audit_model->log('Update Profil', 'users', $id, 'Memperbarui data profil mandiri');

        echo json_encode(['status' => true, 'message' => 'Profil berhasil diperbarui']);
    }
}
