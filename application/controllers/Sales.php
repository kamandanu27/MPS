<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login(); 
        $this->load->model('Sales_model');
        $this->load->model('Pengaturan_model');
        $this->load->model('Audit_model');
        $this->load->helper('my_helper');
    }

    public function index() {
        $data['title'] = 'Data Sales';
        $data['js'] = 'sales.js';
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['sales'] = $this->Sales_model->get_all();
        $this->load->view('sales/index', $data);
    }

    public function tambah() {
        cek_akses('sales', 'add');
        $data['title'] = 'Tambah Sales';
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $this->load->view('sales/tambah', $data);
    }

    public function simpan() {
        cek_akses('sales', 'add');
        $config['upload_path']   = './assets/uploads/ktp/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048; // 2MB
        $config['file_name']     = 'ktp_' . time();

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('foto_ktp')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('sales/tambah');
        } else {
            $upload_data = $this->upload->data();
            $data = [
                'nik'      => $this->input->post('nik'),
                'nama'     => $this->input->post('nama'),
                'alamat'   => $this->input->post('alamat'),
                'no_hp'    => $this->input->post('no_hp'),
                'foto_ktp' => $upload_data['file_name']
            ];
            $id = $this->Sales_model->insert($data);
            
            $this->Audit_model->log('Tambah Sales', 'sales', $id, 'Menambah data sales ' . $this->input->post('nama'));
            
            $this->session->set_flashdata('success', 'Data Sales berhasil ditambahkan');
            redirect('sales');
        }
    }

    public function edit($id) {
        cek_akses('sales', 'edit');
        $data['title'] = 'Edit Sales';
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['sales'] = $this->Sales_model->get_by_id($id);
        $this->load->view('sales/edit', $data);
    }

    public function update() {
        cek_akses('sales', 'edit');
        $id = $this->input->post('id');
        $data = [
            'nik'    => $this->input->post('nik'),
            'nama'   => $this->input->post('nama'),
            'alamat' => $this->input->post('alamat'),
            'no_hp'  => $this->input->post('no_hp'),
        ];

        if (!empty($_FILES['foto_ktp']['name'])) {
            $config['upload_path']   = './assets/uploads/ktp/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size']      = 2048;
            $config['file_name']     = 'ktp_' . time();

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto_ktp')) {
                $upload_data = $this->upload->data();
                $data['foto_ktp'] = $upload_data['file_name'];
                
                // Hapus foto lama
                $old_sales = $this->Sales_model->get_by_id($id);
                if (file_exists('./assets/uploads/ktp/' . $old_sales->foto_ktp)) {
                    unlink('./assets/uploads/ktp/' . $old_sales->foto_ktp);
                }
            }
        }

        $this->Sales_model->update($id, $data);
        
        $this->Audit_model->log('Edit Sales', 'sales', $id, 'Mengubah data sales ' . $this->input->post('nama'));
        
        $this->session->set_flashdata('success', 'Data Sales berhasil diupdate');
        redirect('sales');
    }

    public function hapus($id) {
        cek_akses('sales', 'delete');
        $sales = $this->Sales_model->get_by_id($id);
        if (file_exists('./assets/uploads/ktp/' . $sales->foto_ktp)) {
            unlink('./assets/uploads/ktp/' . $sales->foto_ktp);
        }
        $this->Sales_model->delete($id);
        
        $this->Audit_model->log('Hapus Sales', 'sales', $id, 'Menghapus data sales ' . ($sales->nama ?? '-'));
        
        $this->session->set_flashdata('success', 'Data Sales berhasil dihapus');
        redirect('sales');
    }
}
