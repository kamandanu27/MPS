<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        cek_login(); // pastikan user login
        $this->load->model('Pengguna_model');
        $this->load->model('Pengaturan_model');
        $this->load->model('Audit_model');
        $this->load->helper('alert'); // helper notifikasi swal
    }

    public function index()
    {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = $this->Pengaturan_model->get_data()->nama_toko;
        $this->load->view('pengguna/index', $data);
    }

    public function ajax_list()
    {
        $list = $this->Pengguna_model->tabel()->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            if ($k->status = 1) {
                $status = '<span class="badge badge-success">Aktif</span>';
            } else {
                $status = '<span class="badge badge-danger">Tidak Aktif</span>';
            }
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars($k->nama);
            $row[] = htmlspecialchars($k->username);
            $row[] = htmlspecialchars($k->role);
            $row[] = $status;
            $btn_edit = has_akses('pengguna', 'edit') ? '
                <button class="btn btn-warning btn-sm btn-icon-xs" title="Edit" onclick="editPengguna(\'' . $k->id . '\')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>' : '';
                
            $btn_delete = has_akses('pengguna', 'delete') ? '
                <button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deletePengguna(\'' . $k->id . '\')">
                    <i class="fas fa-trash-alt fa-sm"></i>
                </button>' : '';
                
            $row[] = '<div class="btn-group">' . $btn_edit . $btn_delete . '</div>';


            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Pengguna_model->tabel()->num_rows(),
            "recordsFiltered" => $this->Pengguna_model->tabel()->num_rows(),
            "data" => $data,
        ]);
    }

    public function ajax_edit($id)
    {
        echo json_encode($this->Pengguna_model->detail($id)->row_array());
    }

    public function ajax_save()
    {
        $id = $this->input->post('id');
        if ($id !== '') {
            if (!has_akses('pengguna', 'edit')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk mengedit pengguna.']);
                return;
            }
        } else {
            if (!has_akses('pengguna', 'add')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah pengguna.']);
                return;
            }
        }
        $nama = $this->input->post('nama');
        $password = $this->input->post('password');
        $username = $this->input->post('username');
        if (!$nama) {
            echo json_encode(['status' => false, 'message' => 'Nama pengguna wajib diisi']);
            return;
        }
        if (!$username) {
            echo json_encode(['status' => false, 'message' => 'Username wajib diisi']);
            return;
        }

        if ($this->input->post('password') == '') {
            $data = [
                'id' => $this->input->post('id'),
                'nama' => $nama,
                'username' => $this->input->post('username'),
                'role' => $this->input->post('role'),
                'status' => $this->input->post('status'),
            ];
        } else {
            $data = [
                'id' => $this->input->post('id'),
                'nama' => $nama,
                'username' => $this->input->post('username'),
                'password' => hash('sha256', $this->input->post('password')),
                'role' => $this->input->post('role'),
                'status' => $this->input->post('status'),
            ];
        }



        if ($this->input->post('id') !== '') {
            $this->Pengguna_model->update($data);
            set_swal('success', 'Data berhasil diperbarui');
        } else {
            if (!$password) {
                echo json_encode(['status' => false, 'message' => 'Password wajib diisi']);
                return;
            }

            $this->Pengguna_model->insert($data);
            set_swal('success', 'Data berhasil ditambahkan');
        }
        
        $this->Audit_model->log($this->input->post('id') !== '' ? 'Edit Pengguna' : 'Tambah Pengguna', 'users', $this->input->post('id') ?: $this->db->insert_id(), ($this->input->post('id') !== '' ? 'Mengubah' : 'Menambah') . ' data pengguna ' . $this->input->post('nama'));

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function ajax_delete($id)
    {
        if (!has_akses('pengguna', 'delete')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menghapus pengguna.']);
            return;
        }
        $cek = $this->Pengguna_model->detail($id)->row_array();
        $this->Pengguna_model->delete($id);
        
        $this->Audit_model->log('Hapus Pengguna', 'users', $id, 'Menghapus data pengguna ' . ($cek['nama'] ?? '-'));

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }
}
