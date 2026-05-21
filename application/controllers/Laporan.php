<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login();
        $this->load->model('Pengaturan_model');
        $this->load->helper('rupiah');
        $this->load->helper('tgl_indo');
    }

    public function laba_rugi() {
        $tgl_awal  = tgl_db($this->input->get('tgl_awal') ?: date('d/m/Y', strtotime('-1 month')));
        $tgl_akhir = tgl_db($this->input->get('tgl_akhir') ?: date('d/m/Y'));
        
        // Dynamically find category IDs by name
        $kat_res = $this->db->select('id, kategori_akun')
                            ->from('kategori_akun')
                            ->where('id_cabang', $this->session->userdata('id_cabang'))
                            ->get()->result();
        
        $id_pendapatan = 4;
        $id_hpp = 5;
        $id_beban = 6;
        
        foreach ($kat_res as $k) {
            $nama = strtolower($k->kategori_akun);
            if (strpos($nama, 'pendapatan') !== false) {
                $id_pendapatan = $k->id;
            } elseif (strpos($nama, 'harga pokok') !== false || strpos($nama, 'hpp') !== false) {
                $id_hpp = $k->id;
            } elseif (strpos($nama, 'beban') !== false || strpos($nama, 'biaya') !== false) {
                $id_beban = $k->id;
            }
        }

        // Sum accounts by category
        $data['pendapatan'] = $this->get_laporan_data($id_pendapatan, $tgl_awal, $tgl_akhir);
        $data['hpp']        = $this->get_laporan_data($id_hpp, $tgl_awal, $tgl_akhir);
        $data['beban']      = $this->get_laporan_data($id_beban, $tgl_awal, $tgl_akhir);
        
        $data['tgl_awal']  = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul']      = "Laba Rugi";

        if ($this->input->get('print')) {
            $this->load->view('laporan/laba_rugi_print', $data);
        } else {
            $data['js'] = 'laporan.js';
            $this->load->view('layouts/header', $data);
            $this->load->view('layouts/sidebar');
            $this->load->view('laporan/laba_rugi', $data);
            $this->load->view('layouts/footer');
        }
    }

    public function neraca() {
        $tgl = tgl_db($this->input->get('tgl') ?: date('d/m/Y'));
        
        // Dynamically find category IDs by name so it works regardless of DB ID
        $kat_res = $this->db->select('id, kategori_akun')
                            ->from('kategori_akun')
                            ->where('id_cabang', $this->session->userdata('id_cabang'))
                            ->get()->result();
        
        $id_aset      = 1;
        $id_kewajiban = 2;
        $id_modal     = 3;
        foreach ($kat_res as $k) {
            $nama = strtolower($k->kategori_akun);
            if (strpos($nama, 'aset') !== false || strpos($nama, 'aktiva') !== false) {
                $id_aset = $k->id;
            } elseif (strpos($nama, 'kewajiban') !== false || strpos($nama, 'hutang') !== false || strpos($nama, 'liabilit') !== false) {
                $id_kewajiban = $k->id;
            } elseif (strpos($nama, 'ekuitas') !== false || strpos($nama, 'modal') !== false || strpos($nama, 'equity') !== false) {
                $id_modal = $k->id;
            }
        }
        
        // Assets, Liabilities, Equity (Cumulative up to selected date)
        $data['aset']       = $this->get_laporan_data($id_aset, null, $tgl);
        $data['kewajiban']  = $this->get_laporan_data($id_kewajiban, null, $tgl);
        $data['modal']      = $this->get_laporan_data($id_modal, null, $tgl);
        
        // Calculate cumulative Profit/Loss using dynamic categories
        // Get category IDs for Profit/Loss calculation
        $pl_cat_ids = [];
        foreach ($kat_res as $k) {
            $nama = strtolower($k->kategori_akun);
            if (strpos($nama, 'pendapatan') !== false || strpos($nama, 'harga pokok') !== false || strpos($nama, 'hpp') !== false || strpos($nama, 'beban') !== false || strpos($nama, 'biaya') !== false) {
                $pl_cat_ids[] = $this->db->escape($k->id);
            }
        }
        $cat_in = !empty($pl_cat_ids) ? implode(',', $pl_cat_ids) : "'4','5','6'";
        
        $p = $this->db->query(
            "SELECT SUM(kredit) - SUM(debit) as profit 
             FROM jurnal 
             JOIN daftar_akun ON jurnal.id_akun = daftar_akun.id 
             WHERE daftar_akun.id_kategori_akun IN ($cat_in) 
             AND jurnal.tgl <= ? 
             AND jurnal.id_cabang = ? 
             AND daftar_akun.id_cabang = ?",
            [$tgl, $this->session->userdata('id_cabang'), $this->session->userdata('id_cabang')]
        )->row();
        $data['laba_berjalan'] = $p ? ($p->profit ?: 0) : 0;
        
        $data['tgl']        = $tgl;
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul']      = "Neraca";

        if ($this->input->get('print')) {
            $this->load->view('laporan/neraca_print', $data);
        } else {
            $data['js'] = 'laporan.js';
            $this->load->view('layouts/header', $data);
            $this->load->view('layouts/sidebar');
            $this->load->view('laporan/neraca', $data);
            $this->load->view('layouts/footer');
        }
    }

    /**
     * Get account balances for a given category.
     * Date conditions are applied on the JOIN (not WHERE) so accounts with
     * no matching transactions still appear with their saldo_awal.
     */
    private function get_laporan_data($category_id, $start = null, $end = null) {
        // Build the join condition with date range and branch isolation
        $join_cond = 'daftar_akun.id = jurnal.id_akun';
        $join_cond .= ' AND jurnal.id_cabang = ' . $this->db->escape($this->session->userdata('id_cabang'));
        if ($end)   $join_cond .= ' AND jurnal.tgl <= ' . $this->db->escape($end);
        if ($start) $join_cond .= ' AND jurnal.tgl >= ' . $this->db->escape($start);

        $this->db->select('daftar_akun.nomor_akun, daftar_akun.nama_akun, daftar_akun.posisi, daftar_akun.saldo_awal, IFNULL(SUM(jurnal.debit),0) as total_debit, IFNULL(SUM(jurnal.kredit),0) as total_kredit');
        $this->db->from('daftar_akun');
        $this->db->join('jurnal', $join_cond, 'left');
        $this->db->where('daftar_akun.id_kategori_akun', $category_id);
        $this->db->where('daftar_akun.id_cabang', $this->session->userdata('id_cabang'));
        $this->db->group_by('daftar_akun.id');
        $this->db->order_by('daftar_akun.nomor_akun', 'ASC');
        $res = $this->db->get()->result();
        
        $final = [];
        // Natural position of categories: Beban, HPP, Aset = Debit | Pendapatan, Kewajiban, Modal = Kredit
        // We need to determine if this category is naturally Debit or Kredit
        $is_debit_natural = false;
        $kat = $this->db->select('kategori_akun')->from('kategori_akun')->where('id', $category_id)->get()->row();
        if ($kat) {
            $nama = strtolower($kat->kategori_akun);
            if (strpos($nama, 'beban') !== false || strpos($nama, 'biaya') !== false || strpos($nama, 'aset') !== false || strpos($nama, 'aktiva') !== false || strpos($nama, 'harga pokok') !== false || strpos($nama, 'hpp') !== false) {
                $is_debit_natural = true;
            }
        }

        foreach ($res as $r) {
            // Net balance based on CATEGORY natural balance position, not account position
            // This ensures contra-accounts (like Sales Discount) show as negative values
            if ($is_debit_natural) {
                // Debit - Kredit
                $balance = $r->saldo_awal + ($r->total_debit - $r->total_kredit);
            } else {
                // Kredit - Debit
                $balance = $r->saldo_awal + ($r->total_kredit - $r->total_debit);
            }
            
            // Include account if it has a balance, saldo_awal, or any transactions
            if ($balance != 0 || $r->saldo_awal != 0 || $r->total_debit != 0 || $r->total_kredit != 0) {
                $final[] = [
                    'nomor'   => $r->nomor_akun,
                    'nama'    => $r->nama_akun,
                    'balance' => $balance
                ];
            }
        }
        return $final;
    }
}
