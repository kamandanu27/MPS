<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Daftar_akun extends CI_Controller {

    public function __construct() {
        parent::__construct();
         cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Kategori_akun_model');
        $this->load->model('Daftar_akun_model');
        $this->load->helper('alert'); // helper notifikasi swal
    }

    public function index() {
         $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => $this->Pengaturan_model->get_data()->nama_toko,
            'list_kategori' 		=> $this->Kategori_akun_model->tabel()->result(),
        ];
        $this->load->view('daftar_akun/index', $data);
    }

    public function ajax_list() {
        $list_kategori = $this->Kategori_akun_model->tabel()->result();
        $data = [];
        foreach ($list_kategori as $k) {
            $row = [];

            $row[] = '<b>'.$k->kategori_akun.'</b>';
            $row[] = '';
            $row[] = '';
            $row[] = '';
            $row[] = '';
            $row[] = '';

            $data[] = $row;

            // FIX: Add quotes around category ID for UUID compatibility
            $list = $this->Daftar_akun_model->tabel('daftar_akun.id_kategori_akun = "' . $k->id . '"')->result();
            foreach ($list as $l) {
                $roww = [];
                
                $roww[] = htmlspecialchars($l->nomor_akun);
                $roww[] = htmlspecialchars($l->nama_akun);
                $roww[] = htmlspecialchars($l->kelompok);
                $roww[] = htmlspecialchars($l->posisi);
                $roww[] = htmlspecialchars(number_format($l->saldo_awal,0));
                
                // FIX: Add quotes around $l->id for UUID compatibility in onclick
                $btn_edit = has_akses('daftar_akun', 'edit') ? '
                    <button class="btn btn-warning btn-sm btn-icon-xs" title="Edit" onclick="editdaftar_akun(\'' . $l->id . '\')">
                        <i class="fas fa-edit fa-sm"></i>
                    </button>' : '';
                
                $btn_delete = has_akses('daftar_akun', 'delete') ? '
                    <button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deletedaftar_akun(\'' . $l->id . '\')">
                        <i class="fas fa-trash-alt fa-sm"></i>
                    </button>' : '';
                
                $roww[] = '<div class="btn-group">' . $btn_edit . $btn_delete . '</div>';


                $data[] = $roww;
            }
        }

        if (ob_get_length()) ob_clean();
        echo json_encode([
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data,
        ]);
    }

    public function ajax_edit($id) {
        if (ob_get_length()) ob_clean();
        echo json_encode($this->Daftar_akun_model->detail($id)->row_array());
    }

    public function ajax_save() {
        if (!$this->input->post('nomor_akun')) {
            echo json_encode(['status' => false, 'message' => 'Nomor Akun wajib diisi']);
            return;
        }
        if (!$this->input->post('nama_akun')) {
            echo json_encode(['status' => false, 'message' => 'Nama Akun wajib diisi']);
            return;
        }

        $pattern = array(',','_','%');
        $replace = array('','','');
        $saldo_awal_3 = str_replace($pattern, $replace,$this->input->post('saldo_awal'));
        $saldo_awal_2 = str_replace($pattern, $replace,$saldo_awal_3);
        $saldo_awal_1 = str_replace($pattern, $replace,$saldo_awal_2);

        $data = [
            'id' => $this->input->post('id'),
            'nomor_akun' => $this->input->post('nomor_akun'),
            'nama_akun' => $this->input->post('nama_akun'),
            'kelompok' => $this->input->post('kelompok'),
            'posisi' => $this->input->post('posisi'),
            'saldo_awal' => $saldo_awal_1,
            'id_kategori_akun' => $this->input->post('id_kategori_akun'),
        ];

        if ($this->input->post('id') !== '') {
            $this->Daftar_akun_model->update($data);
            set_swal('success', 'Data berhasil diperbarui');
        } else {
            
            if($this->Daftar_akun_model->insert($data)){
                set_swal('success', 'Data berhasil ditambahkan');
            }else{
                set_swal('error', 'Data berhasil ditambahkan');
            }
            
        }

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function ajax_delete($id) {
        $this->Daftar_akun_model->delete($id);
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }
}
