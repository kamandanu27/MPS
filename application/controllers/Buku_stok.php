<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_stok extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login(); 
        $this->load->model('Pengaturan_model');
        $this->load->model('Buku_stok_model');
        $this->load->model('Barang_model');
        $this->load->helper('tgl_indo');
        $this->load->helper('rupiah');
    }

    public function index() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = "Buku Stok";
        $data['js'] = "buku_stok.js";
        $data['list_barang'] = $this->Barang_model->tabel()->result();
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('buku_stok/index', $data);
        $this->load->view('layouts/footer', $data);
    }

    public function ajax_list() {
        $id_barang  = $this->input->post('id_barang');
        $tgl_awal   = $this->input->post('tgl_awal');
        $tgl_akhir  = $this->input->post('tgl_akhir');
        
        if (empty($id_barang)) {
            echo json_encode(["data" => []]);
            return;
        }
        
        if (strpos($tgl_awal, '/') !== false) $tgl_awal = implode("-", array_reverse(explode("/", $tgl_awal)));
        if (strpos($tgl_akhir, '/') !== false) $tgl_akhir = implode("-", array_reverse(explode("/", $tgl_akhir)));

        $stok_awal = $this->Buku_stok_model->get_stok_awal($id_barang, $tgl_awal) ?: 0;
        $list = $this->Buku_stok_model->get_riwayat($id_barang, $tgl_awal, $tgl_akhir)->result();
        
        $data = [];
        
        // Row stok awal
        $row = [];
        $row[] = ""; 
        $row[] = "STOK AWAL";
        $row[] = ""; 
        $row[] = ""; 
        $row[] = ""; 
        $row[] = ""; 
        $row[] = (int)$stok_awal;
        $data[] = $row;
        
        $saldo = $stok_awal;
        foreach ($list as $k) {
            $saldo = $saldo + $k->masuk - $k->keluar;
            $row = [];
            $row[] = date_indo($k->tgl);
            $row[] = $k->no_faktur;
            $row[] = $k->tipe;
            
            $mitra = ($k->mitra && $k->mitra != '-') ? ' | ' . $k->mitra : '';
            $user  = ($k->username) ? ' [User: ' . $k->username . ']' : '';
            $row[] = $k->memo . $mitra . $user;
            
            $row[] = $k->masuk;
            $row[] = $k->keluar;
            $row[] = $saldo;
            $data[] = $row;
        }

        echo json_encode([
            "data" => $data,
        ]);
    }
}
