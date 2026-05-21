<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_pelanggan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login();
        $this->load->model('Pengaturan_model');
        $this->load->model('Jenis_pelanggan_model');
        $this->load->model('Audit_model');
        $this->load->helper('alert');
    }

    public function index() {
        $data = [
            'pengaturan'  => $this->Pengaturan_model->get_data(),
            'judul'       => $this->Pengaturan_model->get_data()->nama_toko,
        ];
        $this->load->view('jenis_pelanggan/index', $data);
    }

    public function ajax_list() {
        $list = $this->Jenis_pelanggan_model->tabel()->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars($k->jenis);
            $row[] = $k->diskon_item_barang . ' %';
            $row[] = $k->diskon_nota . ' %';
            $btn_edit = has_akses('jenis_pelanggan', 'edit') ? '
                <button class="btn btn-warning btn-sm btn-icon-xs" title="Edit" onclick="editJenis(\'' . $k->id . '\')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>' : '';

            $btn_delete = has_akses('jenis_pelanggan', 'delete') ? '
                <button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deleteJenis(\'' . $k->id . '\')">
                    <i class="fas fa-trash-alt fa-sm"></i>
                </button>' : '';

            $row[] = $btn_edit . ' ' . $btn_delete;
            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data,
        ]);
    }

    public function ajax_edit($id) {
        echo json_encode($this->Jenis_pelanggan_model->detail($id)->row_array());
    }

    public function ajax_save() {
        $id_jenis = $this->input->post('id_jenis');
        if ($id_jenis !== '') {
            if (!has_akses('jenis_pelanggan', 'edit')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk mengedit jenis pelanggan.']);
                return;
            }
        } else {
            if (!has_akses('jenis_pelanggan', 'add')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah jenis pelanggan.']);
                return;
            }
        }

        $jenis = $this->input->post('jenis');
        if (!$jenis) {
            echo json_encode(['status' => false, 'message' => 'Jenis pelanggan wajib diisi']);
            return;
        }

        $data = [
            'jenis'               => $jenis,
            'diskon_item_barang'  => $this->input->post('diskon_item_barang'),
            'diskon_nota'         => $this->input->post('diskon_nota'),
        ];

        $id = $this->input->post('id_jenis');
        if ($id !== '') {
            $this->Jenis_pelanggan_model->update($data, $id);
            set_swal('success', 'Data berhasil diperbarui');
        } else {
            $this->Jenis_pelanggan_model->insert($data);
            $id = $this->db->insert_id();
            set_swal('success', 'Data berhasil ditambahkan');
        }

        $this->Audit_model->log($this->input->post('id_jenis') !== '' ? 'Edit Jenis Pelanggan' : 'Tambah Jenis Pelanggan', 'jenis_pelanggan', $id, ($this->input->post('id_jenis') !== '' ? 'Mengubah' : 'Menambah') . ' data jenis pelanggan ' . $jenis);

        echo json_encode(['status' => true]);
    }

    public function ajax_delete($id) {
        if (!has_akses('jenis_pelanggan', 'delete')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menghapus jenis pelanggan.']);
            return;
        }

        $cek = $this->Jenis_pelanggan_model->detail($id)->row_array();
        $this->Jenis_pelanggan_model->delete($id);
        $this->Audit_model->log('Hapus Jenis Pelanggan', 'jenis_pelanggan', $id, 'Menghapus data jenis pelanggan ' . ($cek['jenis'] ?? '-'));
        echo json_encode(['status' => true]);
    }
}
