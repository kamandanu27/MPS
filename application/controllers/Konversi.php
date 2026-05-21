<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Konversi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Barang_model');
        $this->load->model('Satuan_model');
        $this->load->model('Kategori_model');
        $this->load->model('Stok_detail_model');
        $this->load->model('Konversi_model');
        $this->load->helper('tgl_indo');
		$this->load->helper('rupiah');
        $this->load->helper('alert'); // helper notifikasi swal
    }


    public function ajax_list($id) {
        $list = $this->Konversi_model->tabel("produk_satuan.id_produk = '$id'")->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = '<div class="text-center px-2">'.$no.'</div>';
            $row[] = '<strong>'.htmlspecialchars($k->nama_satuan).'</strong>';
            $row[] = '<div class="text-center font-weight-bold">'.htmlspecialchars($k->konversi).'</div>';
            $row[] = '<div class="text-right text-primary font-weight-bold">Rp '.rupiah($k->harga_jual).'</div>';
            
            $btn_edit = '
                <button class="btn btn-primary btn-sm btn-icon-xs" title="Edit" onclick="editKonversi(\'' . $k->id . '\')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>';
            
            $btn_delete = '
                <button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deleteKonversi(\'' . $k->id . '\')">
                    <i class="fas fa-trash-alt fa-sm"></i>
                </button>';

            $row[] = '<div class="text-center">'.$btn_edit . ' ' . $btn_delete.'</div>';

            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data,
        ]);
    }


    public function ajax_edit($id) {
        echo json_encode($this->Konversi_model->detail($id)->row_array());
    }

    public function ajax_save() {
        $konversi     = $this->input->post('konversi');
        $nama_satuan  = $this->input->post('nama_satuan');
        if (!$nama_satuan) {
            echo json_encode(['status' => false, 'message' => 'Nama Satuan wajib diisi']);
            return;
        }
        if (!$konversi) {
            echo json_encode(['status' => false, 'message' => 'Isi Konversi wajib diisi']);
            return;
        }

        $pattern = array(',','_','%');
        $replace = array('','','');

        $data = [
            'id_produk'     => $this->input->post('id_produk'),
            'nama_satuan'   => $nama_satuan,
            'konversi'      => $this->input->post('konversi'),
            'harga_jual'    => str_replace($pattern, $replace,$this->input->post('harga_jual')),
        ];


        if ($this->input->post('id') !== '') {
            $this->Konversi_model->update($data, $this->input->post('id'));
            set_swal('success', 'Data berhasil diperbarui');
        } else {
            $this->Konversi_model->insert($data);

            set_swal('success', 'Data berhasil ditambahkan');
        }

        echo json_encode(['status' => true]);
    }

    public function ajax_delete($id) {
        $this->Konversi_model->delete($id);
        echo json_encode(['status' => true]);
    }
}
