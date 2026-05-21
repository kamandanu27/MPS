<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cabang extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login();
        if ($this->session->userdata('role') !== 'owner' && $this->session->userdata('role') !== 'programmer') {
            redirect('dashboard');
        }
    }

    public function index() {
        $this->load->model('Pengaturan_model');
        $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul'      => 'Pilih Cabang',
            'list_cabang' => $this->db->get('cabang')->result()
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('cabang/index', $data);
        $this->load->view('layouts/footer');
    }

    public function switch_cabang($id) {
        $cabang = $this->db->get_where('cabang', ['id' => $id])->row();
        if ($cabang) {
            $this->session->set_userdata('id_cabang', (int)$id); // cast to int to match DB type
            $this->session->set_userdata('nama_cabang', $cabang->nama_cabang);
            $this->session->set_flashdata('success', 'Berhasil beralih ke Cabang: ' . $cabang->nama_cabang);
        }
        redirect('cabang/debug');
    }

    public function debug() {
        $id_cabang = $this->session->userdata('id_cabang');
        $nama_cabang = $this->session->userdata('nama_cabang');
        $role = $this->session->userdata('role');
        $nama = $this->session->userdata('nama');

        // Count data per cabang
        $jml_jurnal   = $this->db->where('id_cabang', $id_cabang)->count_all_results('jurnal');
        $jml_barang   = $this->db->where('id_cabang', $id_cabang)->count_all_results('barang');
        $jml_pelanggan = $this->db->where('id_cabang', $id_cabang)->count_all_results('pelanggan');

        // All branches
        $all_cabang = $this->db->get('cabang')->result();
        $dist_jurnal = $this->db->query("SELECT COALESCE(id_cabang,'NULL') as id_cabang, count(*) as total FROM jurnal GROUP BY id_cabang")->result();

        echo '<!DOCTYPE html><html><head><title>Debug Cabang</title>
        <link rel="stylesheet" href="' . base_url('assets/adminlte/css/adminlte.min.css') . '">
        </head><body class="p-4">';
        echo '<div class="container">';
        echo '<h2 class="mb-4">🔍 Debug Cabang & Session</h2>';

        echo '<div class="alert alert-info">';
        echo '<strong>User:</strong> ' . htmlspecialchars($nama) . ' | ';
        echo '<strong>Role:</strong> ' . htmlspecialchars($role) . ' | ';
        echo '<strong>id_cabang (session):</strong> <b style="color:red">' . htmlspecialchars($id_cabang) . '</b> | ';
        echo '<strong>nama_cabang:</strong> <b>' . htmlspecialchars($nama_cabang) . '</b>';
        echo '</div>';

        echo '<div class="card mb-3"><div class="card-header">Data di Cabang Aktif (id_cabang=' . $id_cabang . ')</div><div class="card-body">';
        echo '<table class="table table-sm"><tr><th>Tabel</th><th>Jumlah Row</th></tr>';
        echo '<tr><td>jurnal</td><td>' . $jml_jurnal . '</td></tr>';
        echo '<tr><td>barang</td><td>' . $jml_barang . '</td></tr>';
        echo '<tr><td>pelanggan</td><td>' . $jml_pelanggan . '</td></tr>';
        echo '</table></div></div>';

        echo '<div class="card mb-3"><div class="card-header">Distribusi id_cabang di tabel JURNAL</div><div class="card-body">';
        echo '<table class="table table-sm"><tr><th>id_cabang</th><th>Total Baris</th></tr>';
        foreach ($dist_jurnal as $r) {
            echo '<tr><td>' . $r->id_cabang . '</td><td>' . $r->total . '</td></tr>';
        }
        echo '</table></div></div>';

        echo '<div class="card mb-3"><div class="card-header">Pilih Cabang</div><div class="card-body">';
        echo '<div class="d-flex flex-wrap gap-2">';
        foreach ($all_cabang as $c) {
            $active = ($c->id == $id_cabang) ? 'btn-success' : 'btn-outline-primary';
            echo '<a href="' . site_url('cabang/switch_cabang/' . $c->id) . '" class="btn ' . $active . ' mr-2">';
            echo ($c->id == $id_cabang ? '✅ ' : '') . $c->nama_cabang . ' (id=' . $c->id . ')';
            echo '</a>';
        }
        echo '</div></div></div>';

        echo '<a href="' . site_url('dashboard') . '" class="btn btn-primary">Ke Dashboard</a>';
        echo '</div></body></html>';
    }
}
