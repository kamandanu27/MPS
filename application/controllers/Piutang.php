<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Piutang extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        cek_login();
        $this->load->model('Piutang_model');
        $this->load->model('Pengaturan_model');
        $this->load->model('Jurnal_model');
        $this->load->model('Audit_model');
        $this->load->model('Daftar_akun_model');
        $this->load->helper('rupiah');
        $this->load->helper('tgl_indo');
    }

    public function index()
    {
        // Calculate summary widgets
        $this->db->select('SUM(hutang_total) as total_piutang, SUM(hutang_dibayar) as total_dibayar, SUM(hutang_sisa) as total_sisa, COUNT(id) as count_invoice');
        $this->db->where('mode', 'Penjualan');
        $this->db->where('metode', 'Kredit');
        $this->db->where('hutang_sisa >', 0);
        $summary = $this->db->get('jurnal')->row();

        $this->db->where('mode', 'Penjualan');
        $this->db->where('metode', 'Kredit');
        $this->db->where('hutang_sisa >', 0);
        $this->db->where('tgl_jatuh_tempo <', date('Y-m-d'));
        $total_overdue = $this->db->count_all_results('jurnal');

        // Get customers for filter
        $this->db->select('pelanggan.id, pelanggan.nama_pelanggan');
        $this->db->from('pelanggan');
        $this->db->join('jurnal', 'pelanggan.id = jurnal.id_mitra');
        $this->db->where('jurnal.mode', 'Penjualan');
        $this->db->where('jurnal.metode', 'Kredit');
        $this->db->group_by('pelanggan.id');
        $this->db->order_by('pelanggan.nama_pelanggan', 'ASC');
        $customers = $this->db->get()->result();

        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = $this->Pengaturan_model->get_data()->nama_toko;
        $data['title'] = 'Data Piutang';
        $data['customers'] = $customers;
        $data['total_piutang'] = $summary->total_piutang ?? 0;
        $data['total_dibayar'] = $summary->total_dibayar ?? 0;
        $data['total_sisa'] = $summary->total_sisa ?? 0;
        $data['total_overdue'] = $total_overdue;
        $data['count_invoice'] = $summary->count_invoice ?? 0;
        $data['js'] = 'piutang.js';

        $this->load->view('piutang/index', $data);
    }

    public function ajax_list()
    {
        $list = $this->Piutang_model->get_datatables();
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $p) {
            $no++;
            $row = array();
            $row[] = '<span class="text-muted">' . $no . '</span>';
            $row[] = '<div class="font-weight-bold text-primary">' . htmlspecialchars($p->no_faktur) . '</div>';
            $row[] = '<div><div class="font-weight-bold">' . htmlspecialchars($p->nama_pelanggan) . '</div><small class="text-muted">' . htmlspecialchars($p->no_telp ?? '-') . '</small></div>';
            $row[] = date_indo($p->tgl);

            // Jatuh Tempo column
            $jt_html = '-';
            if ($p->tgl_jatuh_tempo) {
                $is_overdue = $p->tgl_jatuh_tempo < date('Y-m-d') && $p->hutang_sisa > 0;
                $jt_html = '<div>' . date_indo($p->tgl_jatuh_tempo) . '</div>';
                if ($p->hutang_sisa > 0) {
                    if ($is_overdue) {
                        $days = (int) floor((time() - strtotime($p->tgl_jatuh_tempo)) / 86400);
                        $jt_html .= '<span class="badge-overdue"><i class="fas fa-exclamation-triangle mr-1"></i>' . $days . ' hari lewat</span>';
                    } else {
                        $jt_html .= '<span class="badge-ok"><i class="fas fa-check mr-1"></i>Tepat waktu</span>';
                    }
                }
            }
            $row[] = $jt_html;

            $row[] = '<div class="text-right font-weight-bold">' . rupiah($p->hutang_total) . '</div>';
            $row[] = '<div class="text-right text-success">' . rupiah($p->hutang_dibayar) . '</div>';
            $row[] = '<div class="text-right font-weight-bold text-danger">' . rupiah($p->hutang_sisa) . '</div>';

            // Progress column
            $persen = $p->hutang_total > 0 ? round(($p->hutang_dibayar / $p->hutang_total) * 100, 1) : 0;
            $row[] = '<div class="progress-piutang" style="min-width:100px;"><div class="progress-bar" style="width:' . $persen . '%"></div></div><small class="text-muted">' . $persen . '%</small>';

            // Status column
            if ($p->hutang_sisa == 0) {
                $status = '<span class="badge-status-lunas">Lunas</span>';
            } else if ($p->hutang_dibayar == 0) {
                $status = '<span class="badge-status-belum">Belum Bayar</span>';
            } else {
                $status = '<span class="badge-status-sebagian">Bayar Sebagian</span>';
            }
            $row[] = $status;

            // Action column
            $row[] = '<div class="text-center">
                        <button class="btn btn-sm ' . ($p->hutang_sisa == 0 ? 'btn-info' : 'btn-primary') . ' px-3" style="border-radius:8px; font-size:.8rem;" onclick="showDetailPiutang(\'' . $p->id . '\')">
                            <i class="fas ' . ($p->hutang_sisa == 0 ? 'fa-eye' : 'fa-money-bill-wave') . ' mr-1"></i> ' . ($p->hutang_sisa == 0 ? 'Detail' : 'Bayar') . '
                        </button>
                      </div>';

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Piutang_model->count_all(),
            "recordsFiltered" => $this->Piutang_model->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function get_detail($id)
    {
        $piutang = $this->Piutang_model->get_piutang($id);
        $history = $this->Piutang_model->get_history($id);

        if (!$piutang) {
            echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan']);
            return;
        }

        $history_rows = [];
        foreach ($history as $h) {
            $history_rows[] = [
                'tgl' => date_indo($h->tgl),
                'bayar' => rupiah($h->bayar),
                'metode' => $h->metode,
            ];
        }

        echo json_encode([
            'status' => true,
            'id' => $piutang->id,
            'no_faktur' => $piutang->no_faktur,
            'tgl' => date_indo($piutang->tgl),
            'nama_pelanggan' => $piutang->nama_pelanggan,
            'no_telp' => $piutang->no_telp,
            'hutang_total' => rupiah($piutang->hutang_total),
            'hutang_dibayar' => rupiah($piutang->hutang_dibayar),
            'hutang_sisa' => rupiah($piutang->hutang_sisa),
            'hutang_sisa_raw' => $piutang->hutang_sisa,
            'tgl_jatuh_tempo' => $piutang->tgl_jatuh_tempo ? date_indo($piutang->tgl_jatuh_tempo) : '-',
            'persen_bayar' => $piutang->hutang_total > 0 ? round(($piutang->hutang_dibayar / $piutang->hutang_total) * 100, 1) : 0,
            'history' => $history_rows,
        ]);
    }

    public function proses_bayar()
    {
        // cek_shift_buka(); // Removed shift system
        $id_penjualan = $this->input->post('id_penjualan');
        $tgl = tgl_db($this->input->post('tgl'));
        $bayar = str_replace(['.', ','], '', $this->input->post('bayar'));

        if (!$id_penjualan || !$tgl || !$bayar) {
            echo json_encode(['status' => false, 'message' => 'Semua kolom wajib diisi']);
            return;
        }

        $bayar = (float) $bayar;
        if ($bayar <= 0) {
            echo json_encode(['status' => false, 'message' => 'Jumlah bayar harus lebih dari 0']);
            return;
        }

        $piutang = $this->Piutang_model->get_piutang($id_penjualan);
        if (!$piutang) {
            echo json_encode(['status' => false, 'message' => 'Data piutang tidak ditemukan']);
            return;
        }

        if ($bayar > $piutang->hutang_sisa) {
            echo json_encode(['status' => false, 'message' => 'Jumlah bayar melebihi sisa piutang Rp ' . rupiah($piutang->hutang_sisa)]);
            return;
        }

        $metode_raw = $this->input->post('metode');
        $metode = ($metode_raw && in_array($metode_raw, ['Tunai', 'Transfer'])) ? $metode_raw : 'Tunai';
        $id_kas = $this->Daftar_akun_model->get_id_by_nomor('1001');
        $id_bank = $this->Daftar_akun_model->get_id_by_nomor('1002');
        $id_piutang = $this->Daftar_akun_model->get_id_by_nomor('1003');

        $id_akun_debet = ($metode == 'Transfer') ? $id_bank : $id_kas;
        $no_bukti = $this->Jurnal_model->get_no_faktur_piutang();

        // Mulai Transaksi Database
        $this->db->trans_start();

        // 1. Update Saldo & Catat History (Model)
        $this->Piutang_model->bayar($id_penjualan, $tgl, $bayar, $metode);

        // 2. Insert Jurnal - DEBIT (Kas/Bank)
        $this->Jurnal_model->insert([
            'no_faktur'      => $no_bukti,
            'tgl'            => $tgl,
            'id_mitra'       => $piutang->id_mitra,
            'debit'          => $bayar,
            'kredit'         => 0,
            'id_akun'        => $id_akun_debet,
            'metode'         => $metode,
            'mode'           => 'Penerimaan Piutang',
            'memo'           => 'Penerimaan Piutang [Bukti #' . $no_bukti . '] untuk Faktur #' . $piutang->no_faktur . ' - ' . $piutang->nama_pelanggan,
            'reff'           => 'AR Receipt Faktur #' . $piutang->no_faktur . ' - ' . $piutang->nama_pelanggan,
            'dibayar'        => 0,
            'kembali'        => 0,
            'hutang_total'   => 0,
            'hutang_dibayar' => 0,
            'hutang_sisa'    => 0,
            'diskon'         => 0
        ]);

        // 3. Insert Jurnal - KREDIT (Piutang Usaha)
        $this->Jurnal_model->insert([
            'no_faktur'      => $no_bukti,
            'tgl'            => $tgl,
            'id_mitra'       => $piutang->id_mitra,
            'debit'          => 0,
            'kredit'         => $bayar,
            'id_akun'        => $id_piutang,
            'metode'         => $metode,
            'mode'           => '',
            'memo'           => 'Penerimaan Piutang [Bukti #' . $no_bukti . '] untuk Faktur #' . $piutang->no_faktur . ' - ' . $piutang->nama_pelanggan,
            'reff'           => 'AR Receipt Faktur #' . $piutang->no_faktur . ' - ' . $piutang->nama_pelanggan,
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
            $error_msg = 'Gagal menyimpan transaksi: ' . ($db_error['message'] ?? 'Unknown database error');
            log_message('error', $error_msg);
            
            if (ob_get_length()) ob_clean();
            echo json_encode(['status' => false, 'message' => $error_msg]);
            return;
        }

        $this->Audit_model->log(
            'Pembayaran Piutang',
            'jurnal',
            $id_penjualan,
            'Menerima pembayaran piutang (' . $metode . ') senilai Rp. ' . rupiah($bayar) . ' dari ' . $piutang->nama_pelanggan . ' (Bukti #' . $no_bukti . ' / Faktur #' . $piutang->no_faktur . ')'
        );

        if (ob_get_length())
            ob_clean();
        echo json_encode(['status' => true, 'message' => 'Pembayaran sebesar Rp ' . rupiah($bayar) . ' berhasil dicatat']);
    }
}
