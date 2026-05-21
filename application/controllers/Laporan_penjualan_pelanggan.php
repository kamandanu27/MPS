<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_penjualan_pelanggan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login(); 
        $this->load->model('Pengaturan_model');
        $this->load->model('Laporan_penjualan_pelanggan_model');
        $this->load->helper('tgl_indo');
        $this->load->helper('rupiah');
    }

    public function index() {
        $tgl_awal  = tgl_db($this->input->get('tgl_awal') ?: date('01/01/Y'));
        $tgl_akhir = tgl_db($this->input->get('tgl_akhir') ?: date('d/m/Y'));

        // Generate list of months for pivot
        $months = $this->get_months_between($tgl_awal, $tgl_akhir);
        
        $data['list'] = $this->Laporan_penjualan_pelanggan_model->get_penjualan_per_pelanggan($tgl_awal, $tgl_akhir, $months)->result();
        $data['months'] = $months;
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = "Rincian Penjualan per Pelanggan";
        $data['js'] = "laporan_penjualan_pelanggan.js";

        if ($this->input->get('print')) {
            $this->load->view('laporan/penjualan_pelanggan_print', $data);
        } else {
            $this->load->view('layouts/header', $data);
            $this->load->view('layouts/sidebar');
            $this->load->view('laporan/penjualan_pelanggan', $data);
            $this->load->view('layouts/footer', $data);
        }
    }

    private function get_months_between($start, $end) {
        $months = [];
        $startTime = strtotime($start);
        $endTime = strtotime($end);

        // Normalize timestamps to first day of month to avoid issues with leap years or shorter months
        $currentDate = date('Y-m-01', $startTime);
        $endDate     = date('Y-m-01', $endTime);

        while (strtotime($currentDate) <= strtotime($endDate)) {
            $months[] = [
                'alias' => date('M Y', strtotime($currentDate)),
                'month' => date('n', strtotime($currentDate)),
                'year'  => date('Y', strtotime($currentDate))
            ];
            $currentDate = date('Y-m-d', strtotime("+1 month", strtotime($currentDate)));
        }

        return $months;
    }
}
