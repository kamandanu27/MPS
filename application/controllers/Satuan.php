<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class satuan extends CI_Controller {

    public function __construct() {
        parent::__construct();
         cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Satuan_model');
        $this->load->model('Audit_model');
        $this->load->helper('alert'); // helper notifikasi swal
    }

    public function index() {
         $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => $this->Pengaturan_model->get_data()->nama_toko
        ];
        $this->load->view('satuan/index', $data);
    }

    public function ajax_list() {
        $list = $this->Satuan_model->tabel()->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars($k->nama_satuan);
            $btn_edit = has_akses('satuan', 'edit') ? '
                <button class="btn btn-warning btn-sm btn-icon-xs" title="Edit" onclick="editsatuan(\'' . $k->id . '\')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>' : '';

            $btn_delete = has_akses('satuan', 'delete') ? '
                <button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deletesatuan(\'' . $k->id . '\')">
                    <i class="fas fa-trash-alt fa-sm"></i>
                </button>' : '';

            $row[] = $btn_edit . ' ' . $btn_delete;

            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Satuan_model->tabel()->num_rows(),
            "recordsFiltered" => $this->Satuan_model->tabel()->num_rows(),
            "data" => $data,
        ]);
    }

    public function ajax_edit($id) {
        echo json_encode($this->Satuan_model->detail($id)->row_array());
    }

    public function ajax_save() {
        $id_satuan = $this->input->post('id_satuan');
        if ($id_satuan !== '') {
            if (!has_akses('satuan', 'edit')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk mengedit satuan.']);
                return;
            }
        } else {
            if (!has_akses('satuan', 'add')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah satuan.']);
                return;
            }
        }

        $nama = $this->input->post('nama_satuan');
        if (!$nama) {
            echo json_encode(['status' => false, 'message' => 'Nama satuan wajib diisi']);
            return;
        }

        $data = [
                    'id' => $this->input->post('id_satuan'),
                    'nama_satuan' => $nama
                ];

        if ($this->input->post('id_satuan') !== '') {
            $this->Satuan_model->update($data);
            set_swal('success', 'Data berhasil diperbarui');
        } else {
            $this->Satuan_model->insert($data);
            set_swal('success', 'Data berhasil ditambahkan');
        }
        
        $this->Audit_model->log($this->input->post('id_satuan') !== '' ? 'Edit Satuan' : 'Tambah Satuan', 'satuan', $this->input->post('id_satuan') ?: $this->db->insert_id(), ($this->input->post('id_satuan') !== '' ? 'Mengubah' : 'Menambah') . ' data satuan ' . $this->input->post('nama_satuan'));

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function ajax_delete($id) {
        if (!has_akses('satuan', 'delete')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menghapus satuan.']);
            return;
        }

        $cek = $this->Satuan_model->detail($id)->row_array();
        $this->Satuan_model->delete($id);
        
        $this->Audit_model->log('Hapus Satuan', 'satuan', $id, 'Menghapus data satuan ' . ($cek['nama_satuan'] ?? '-'));

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }
}
