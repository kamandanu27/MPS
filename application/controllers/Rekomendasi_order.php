<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekomendasi_order extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        cek_login();
        $this->load->model('Pengaturan_model');
        $this->load->model('Rekomendasi_model');
        $this->load->model('Supplier_model');
        $this->load->helper('rupiah');
    }

    public function index()
    {
        $id_supplier = $this->input->get('supplier');
        
        $data_rec = $this->Rekomendasi_model->get_recommendations($id_supplier);

        // Calculate Widgets
        $total_urgent = 0;
        $total_warning = 0;
        $estimasi_investasi = 0;

        foreach ($data_rec as $r) {
            if ($r['status'] === 'Urgent') $total_urgent++;
            if ($r['status'] === 'Warning') $total_warning++;
            
            if ($r['status'] !== 'Aman') {
                $estimasi_investasi += ($r['saran_order'] * $r['harga_beli']);
            }
        }

        $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => 'Rekomendasi Order',
            'recommendations' => $data_rec,
            'list_supplier' => $this->Supplier_model->tabel()->result(),
            'selected_supplier' => $id_supplier,
            'summary' => [
                'total_urgent' => $total_urgent,
                'total_warning' => $total_warning,
                'total_rekomendasi' => $total_urgent + $total_warning,
                'estimasi_investasi' => $estimasi_investasi
            ]
        ];

        $this->load->view('rekomendasi/index', $data);
    }
}
