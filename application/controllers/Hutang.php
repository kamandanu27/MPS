<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hutang extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login();
        $this->load->model('Hutang_model');
        $this->load->model('Daftar_akun_model');
        $this->load->model('Pengaturan_model');
        $this->load->model('Audit_model');
        $this->load->helper('rupiah');
        $this->load->helper('tgl_indo');
    }

    public function index() {
        // Calculate Statistics for Widgets
        $all = $this->Hutang_model->get_hutang(null, 'semua');
        $stats = [
            'total_hutang' => 0,
            'total_lunas'  => 0,
            'total_sisa'   => 0,
            'count_active' => 0,
            'count_overdue'=> 0,
        ];

        foreach ($all as $h) {
            $stats['total_hutang'] += $h->hutang_total;
            $stats['total_sisa']   += $h->hutang_sisa;
            $stats['total_lunas']  += $h->hutang_dibayar;
            
            if ($h->hutang_sisa > 0) {
                $stats['count_active']++;
                if ($h->tgl_jatuh_tempo && $h->tgl_jatuh_tempo <= date('Y-m-d')) {
                    $stats['count_overdue']++;
                }
            }
        }

        $data = [
            'title'      => 'Pembayaran Hutang Supplier',
            'judul'      => 'Pembayaran Hutang Supplier',
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'stats'      => $stats
        ];
        $this->load->view('hutang/index', $data);
    }

    public function ajax_list() {
        $filter = $this->input->post('filter') ?: 'semua';
        $list = $this->Hutang_model->get_datatables($filter);
        $data = [];
        $no = $this->input->post('start');

        foreach ($list as $h) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = '<span class="font-weight-bold">'.$h->no_faktur.'</span>';
            $row[] = '<b>'.$h->nama_supplier.'</b>';
            $row[] = date_indo($h->tgl);
            
            // Jatuh Tempo with color
            $jt_text = $h->tgl_jatuh_tempo ? date_indo($h->tgl_jatuh_tempo) : '-';
            if ($h->hutang_sisa > 0 && $h->tgl_jatuh_tempo && $h->tgl_jatuh_tempo <= date('Y-m-d')) {
                $row[] = '<span class="text-danger font-weight-bold">'.$jt_text.' <i class="fas fa-exclamation-circle"></i></span>';
            } else {
                $row[] = $jt_text;
            }

            $row[] = '<span class="text-muted">Rp</span> <span class="float-right">'.number_format($h->hutang_total, 0, ',', '.').'</span>';
            $row[] = '<span class="text-success">Rp</span> <span class="float-right text-success">'.number_format($h->hutang_dibayar, 0, ',', '.').'</span>';
            
            $percent = ($h->hutang_total > 0) ? ($h->hutang_dibayar / $h->hutang_total) * 100 : 0;
            $progress = '<div class="progress mt-1" style="height: 6px;" title="Terbayar '.round($percent).'%">
                            <div class="progress-bar bg-success" role="progressbar" style="width: '.$percent.'%"></div>
                         </div>';

            $row[] = '<span class="text-danger font-weight-bold">Rp</span> <span class="float-right text-danger font-weight-bold">'.number_format($h->hutang_sisa, 0, ',', '.').'</span>' . $progress;

            $status = '';
            if ($h->hutang_sisa <= 0) {
                $status = '<span class="badge badge-success px-3 py-2">LUNAS</span>';
            } elseif ($h->hutang_dibayar > 0) {
                $status = '<span class="badge badge-warning px-3 py-2">SEBAGIAN</span>';
            } else {
                $status = '<span class="badge badge-danger px-3 py-2">BELUM BAYAR</span>';
            }
            $row[] = $status;

            $action = '<div class="btn-group">';
            if ($h->hutang_sisa > 0) {
                $action .= '<button type="button" class="btn btn-primary btn-sm" onclick="bayarHutang(\''.$h->id.'\', \''.$h->no_faktur.'\', \''.$h->nama_supplier.'\', '.$h->hutang_sisa.')"><i class="fas fa-money-bill-wave mr-1"></i> Bayar</button>';
            }
            $action .= '<button type="button" class="btn btn-info btn-sm" onclick="showHistory(\''.$h->id.'\', \''.$h->no_faktur.'\')"><i class="fas fa-history"></i></button>';
            $action .= '</div>';
            
            $row[] = $action;
            $data[] = $row;
        }

        $output = [
            "draw"            => $this->input->post('draw') ?: 0,
            "recordsTotal"    => $this->Hutang_model->count_all($filter),
            "recordsFiltered" => $this->Hutang_model->count_filtered($filter),
            "data"            => $data,
        ];
        echo json_encode($output);
    }

    public function proses_bayar() {

        $id_pembelian = $this->input->post('id_pembelian');
        $tgl   = tgl_db($this->input->post('tgl'));
        $bayar = str_replace(['.', ','], '', $this->input->post('bayar'));
        $metode = $this->input->post('metode') ?: 'Transfer';

        if (!$id_pembelian || !$tgl || !$bayar) {
            echo json_encode(['status' => false, 'message' => 'Silakan lengkapi semua kolom']);
            return;
        }

        $this->load->model('Jurnal_model');
        $pembelian = $this->Hutang_model->get_hutang($id_pembelian);
        if (!$pembelian) {
            echo json_encode(['status' => false, 'message' => 'Data hutang tidak ditemukan']);
            return;
        }

        $no_bukti = $this->Jurnal_model->get_no_faktur_hutang();
        $id_akun_kredit = ($metode == 'Transfer') ? $this->Daftar_akun_model->get_id_by_nomor('1002') : $this->Daftar_akun_model->get_id_by_nomor('1001');

        // Pengecekan Saldo
        $saldo_saat_ini = $this->Daftar_akun_model->get_saldo($id_akun_kredit);
        if ($saldo_saat_ini < (float)$bayar) {
            $akun = $this->Daftar_akun_model->detail($id_akun_kredit)->row();
            $nama_akun = $akun ? $akun->nama_akun : 'Akun';
            echo json_encode([
                'status' => false, 
                'message' => 'Saldo ' . $nama_akun . ' tidak mencukupi untuk melakukan pembayaran. Saldo saat ini: Rp. ' . rupiah($saldo_saat_ini)
            ]);
            return;
        }

        $this->db->trans_start();

        // 1. Update balance in model
        $this->Hutang_model->bayar($id_pembelian, $tgl, (float)$bayar, $metode, $no_bukti);

        // 2. Journal Entry - DEBIT Hutang Usaha (2001)
        $this->Jurnal_model->insert([
            'no_faktur'      => $no_bukti,
            'tgl'            => $tgl,
            'id_mitra'       => $pembelian->id_mitra,
            'debit'          => (float)$bayar,
            'kredit'         => 0,
            'id_akun'        => $this->Daftar_akun_model->get_id_by_nomor('2001'),
            'metode'         => $metode,
            'mode'           => 'Pembayaran Hutang',
            'memo'           => 'Pembayaran Hutang [Bukti #' . $no_bukti . '] untuk Pembelian #' . $pembelian->no_faktur . ' - ' . $pembelian->nama_supplier,
            'reff'           => 'AP Payment Pembelian #' . $pembelian->no_faktur . ' - ' . $pembelian->nama_supplier,
            'dibayar'        => 0,
            'kembali'        => 0,
            'hutang_total'   => 0,
            'hutang_dibayar' => 0,
            'hutang_sisa'    => 0,
            'diskon'         => 0
        ]);

        // 3. Journal Entry - KREDIT Kas/Bank (ID 2/3)
        $this->Jurnal_model->insert([
            'no_faktur'      => $no_bukti,
            'tgl'            => $tgl,
            'id_mitra'       => $pembelian->id_mitra,
            'debit'          => 0,
            'kredit'         => (float)$bayar,
            'id_akun'        => $id_akun_kredit,
            'metode'         => $metode,
            'mode'           => '',
            'memo'           => 'Pembayaran Hutang [Bukti #' . $no_bukti . '] untuk Pembelian #' . $pembelian->no_faktur . ' - ' . $pembelian->nama_supplier,
            'reff'           => 'AP Payment Pembelian #' . $pembelian->no_faktur . ' - ' . $pembelian->nama_supplier,
            'dibayar'        => 0,
            'kembali'        => 0,
            'hutang_total'   => 0,
            'hutang_dibayar' => 0,
            'hutang_sisa'    => 0,
            'diskon'         => 0
        ]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $db_error = $this->db->error();
            $error_msg = 'Gagal menyimpan transaksi: ' . ($db_error['message'] ?? 'Database error');
            echo json_encode(['status' => false, 'message' => $error_msg]);
            return;
        }

        $this->Audit_model->log('Pembayaran Hutang', 'jurnal', $id_pembelian, 'Membayar hutang senilai Rp. ' . rupiah($bayar) . ' kepada ' . $pembelian->nama_supplier . ' (Bukti #' . $no_bukti . ')');
        
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true, 'message' => 'Pembayaran sebesar Rp ' . rupiah($bayar) . ' berhasil dicatat']);
    }

    public function ajax_history($id_pembelian) {
         $history = $this->Hutang_model->get_history($id_pembelian);
         $data = [];
         foreach ($history as $h) {
             $data[] = [
                 'tgl' => date_indo($h->tgl),
                 'metode' => $h->metode,
                 'bayar' => number_format($h->bayar, 0, ',', '.')
             ];
         }
         echo json_encode(['status' => true, 'history' => $data]);
    }

    public function update_bayar() {

        $id_bayar = $this->input->post('id_bayar');
        $tgl   = tgl_db($this->input->post('tgl'));
        $bayar = $this->input->post('bayar');

        $this->Hutang_model->update_pembayaran($id_bayar, [
            'tgl'   => $tgl,
            'bayar' => $bayar
        ]);
        
        $this->Audit_model->log('Update Pembayaran Hutang', 'hutang_bayar', $id_bayar, 'Memperbarui pembayaran hutang menjadi senilai Rp. ' . rupiah($bayar));
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function hapus_bayar($id) {

        $this->Hutang_model->hapus_pembayaran($id);
        
        $this->Audit_model->log('Hapus Pembayaran Hutang', 'hutang_bayar', $id, 'Menghapus data pembayaran hutang');
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function get_bayar($id) {
        echo json_encode($this->Hutang_model->get_pembayaran($id));
    }
}
