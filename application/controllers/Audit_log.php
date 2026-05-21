<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_log extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login();
        $this->load->model('Pengaturan_model');
        $this->load->model('Audit_model');
        $this->load->helper('tgl_indo');
    }

    public function index() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = "Log Audit Aktivitas";
        $data['js'] = 'audit_log.js';
        
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('laporan/audit_log', $data);
        $this->load->view('layouts/footer');
    }

    public function ajax_list()
    {
        $list = $this->Audit_model->get_datatables();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = '<div class="text-center text-muted">' . $no . '</div>';
            $row[] = '<span class="badge badge-info px-2 py-1" style="border-radius:6px;">' . htmlspecialchars($k->username) . '</span>';
            $row[] = '<span class="font-weight-bold text-dark">' . htmlspecialchars($k->action) . '</span>';
            
            $desc = htmlspecialchars($k->description);
            if ($k->table_name) {
                $desc .= ' <br><small class="text-muted">Target: ' . htmlspecialchars($k->table_name) . ' (#' . htmlspecialchars($k->record_id) . ')</small>';
            }
            $row[] = $desc;

            $row[] = '<div class="small">' . date('d/m/Y', strtotime($k->timestamp)) . '<br><span class="text-muted">' . date('H:i:s', strtotime($k->timestamp)) . '</span></div>';
            
            $data[] = $row;
        }

        echo json_encode([
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Audit_model->count_all(),
            "recordsFiltered" => $this->Audit_model->count_filtered(),
            "data" => $data,
        ]);
    }
}
