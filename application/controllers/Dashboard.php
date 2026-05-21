<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        $this->load->model('Pengaturan_model');
        $this->load->model('Barang_model');
        $this->load->model('Pelanggan_model');
        $this->load->model('Pembelian_model');
        $this->load->model('Penjualan_model');
        $this->load->model('Piutang_model');
        $this->load->helper('my_helper');
        $this->load->helper('rupiah');
    }

    public function index() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = $this->Pengaturan_model->get_data()->nama_toko;
        $data['total_barang'] = $this->Barang_model->tabel()->num_rows();
        $data['total_pelanggan'] = $this->Pelanggan_model->tabel()->num_rows();
        $data['total_pembelian'] = $this->Pembelian_model->sum('year(tgl) = '.date('Y').' and month(tgl) = '.date('m').'')->row_array();
        $data['total_penjualan'] = $this->Penjualan_model->sum('year(tgl) = '.date('Y').' and month(tgl) = '.date('m').'')->row_array();
        
        // Data Jatuh Tempo untuk Dashboard
        $data['overdue_piutang'] = $this->Piutang_model->get_all_overdue();
        
        $this->load->view('dashboard/index', $data);
    }

    public function update_reminder($id) {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $this->Piutang_model->update_reminder($id);
        echo json_encode(['status' => true, 'time' => date('d/m/Y H:i')]);
    }

    public function load(){
        $limit = $this->Barang_model->limit()->result();
        echo '
            <div style="overflow-y: auto; height:300px; ">
                <table class="table" padding="0px">
                    <thead>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                    </thead>
                    <tbody>';
                        $i=1;
                        foreach($limit as $row){
                            echo '<tr>';
                            echo '<td>'.$row->nama_barang.'</td>';
                            echo '<td>'.$row->stokks.'</td>';
                            echo '</tr>';
                            $i++; 	  
                        }  
                    echo '
                    </tbody>
                </table>
            </div>
        ';
    }
}


