<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_piutang extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login(); 
        $this->load->model('Pengaturan_model');
        $this->load->model('Laporan_piutang_model');
        $this->load->helper('tgl_indo');
        $this->load->helper('rupiah');
    }

    public function index() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = "Laporan Rincian Umur Piutang";
        $data['js'] = "laporan_piutang.js";
        $data['list'] = $this->Laporan_piutang_model->get_umur_piutang()->result();
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('laporan/umur_piutang', $data);
        $this->load->view('layouts/footer', $data);
    }

    public function cetak() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['list'] = $this->Laporan_piutang_model->get_umur_piutang()->result();
        $data['judul'] = "Cetak Rincian Umur Piutang";
        $this->load->view('laporan/umur_piutang_print', $data);
    }
}
