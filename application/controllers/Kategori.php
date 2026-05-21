<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Kategori_model');
        $this->load->model('Audit_model');
        $this->load->helper('alert'); // helper notifikasi swal
    }

    public function index() {
         $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => $this->Pengaturan_model->get_data()->nama_toko
        ];
        $this->load->view('kategori/index', $data);
    }

    public function ajax_list() {
        $list = $this->Kategori_model->tabel()->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars($k->nama_kategori);
            $btn_edit = has_akses('kategori', 'edit') ? '
                <button class="btn btn-warning btn-sm btn-icon-xs" title="Edit" onclick="editKategori(\'' . $k->id . '\')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>' : '';

            $btn_delete = has_akses('kategori', 'delete') ? '
                <button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deleteKategori(\'' . $k->id . '\')">
                    <i class="fas fa-trash-alt fa-sm"></i>
                </button>' : '';

            $row[] = $btn_edit . ' ' . $btn_delete;

            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Kategori_model->tabel()->num_rows(),
            "recordsFiltered" => $this->Kategori_model->tabel()->num_rows(),
            "data" => $data,
        ]);
    }

    public function ajax_edit($id) {
        echo json_encode($this->Kategori_model->detail($id)->row_array());
    }

    public function ajax_save() {
        $id_kategori = $this->input->post('id_kategori');
        if ($id_kategori !== '') {
            if (!has_akses('kategori', 'edit')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk mengedit kategori.']);
                return;
            }
        } else {
            if (!has_akses('kategori', 'add')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah kategori.']);
                return;
            }
        }

        $nama = $this->input->post('nama_kategori');
        if (!$nama) {
            echo json_encode(['status' => false, 'message' => 'Nama kategori wajib diisi']);
            return;
        }

        $data = [
            'id' => $this->input->post('id_kategori'),
            'nama_kategori' => $nama
        ];

        if ($this->input->post('id_kategori') !== '') {
            $this->Kategori_model->update($data);
            set_swal('success', 'Data berhasil diperbarui');
        } else {
            $this->Kategori_model->insert($data);
            set_swal('success', 'Data berhasil ditambahkan');
        }
        
        $this->Audit_model->log($this->input->post('id_kategori') !== '' ? 'Edit Kategori' : 'Tambah Kategori', 'kategori', $this->input->post('id_kategori') ?: $this->db->insert_id(), ($this->input->post('id_kategori') !== '' ? 'Mengubah' : 'Menambah') . ' data kategori ' . $this->input->post('nama_kategori'));

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function ajax_delete($id) {
        if (!has_akses('kategori', 'delete')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menghapus kategori.']);
            return;
        }

        $cek = $this->Kategori_model->detail($id)->row_array();
        $this->Kategori_model->delete($id);
        
        $this->Audit_model->log('Hapus Kategori', 'kategori', $id, 'Menghapus data kategori ' . ($cek['nama_kategori'] ?? '-'));

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }
}
