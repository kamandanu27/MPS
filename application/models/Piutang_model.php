<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Piutang_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_piutang($id = null, $only_active = false) {
        $this->db->select('jurnal.*, pelanggan.nama_pelanggan, pelanggan.no_telp');
        $this->db->from('jurnal');
        $this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id');
        $this->db->where('jurnal.mode', 'Penjualan');
        $this->db->where('jurnal.metode', 'Kredit');
        $this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
        
        if ($only_active) {
            $this->db->where('jurnal.hutang_sisa >', 0);
        }

        if ($id) {
            $this->db->where('jurnal.id', $id);
            return $this->db->get()->row();
        }
        return $this->db->get()->result();
    }

    public function get_all_overdue() {
        $this->db->select('jurnal.*, pelanggan.nama_pelanggan, pelanggan.no_telp,
            DATEDIFF(NOW(), jurnal.tgl_jatuh_tempo) as terlambat');
        $this->db->from('jurnal');
        $this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id');
        $this->db->where('jurnal.mode', 'Penjualan');
        $this->db->where('jurnal.metode', 'Kredit');
        $this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
        $this->db->where('jurnal.hutang_sisa >', 0);
        $this->db->where('jurnal.tgl_jatuh_tempo <', date('Y-m-d'));
        $this->db->order_by('jurnal.tgl_jatuh_tempo', 'ASC');
        return $this->db->get()->result();
    }

    public function update_reminder($id) {
        $this->db->where('id', $id);
        return $this->db->update('jurnal', ['last_reminder' => date('Y-m-d H:i:s')]);
    }

    public function get_history($id_penjualan) {
        return $this->db->get_where('piutang_bayar', ['id_penjualan' => $id_penjualan])->result();
    }

    /**
     * Cek piutang yang sudah melewati batas maksimal keterlambatan
     * Jatuh tempo = tgl_faktur + jatuh_tempo (hari)
     * Blokir = jatuh_tempo + maksimal_jatuh_tempo (hari)
     */
    public function get_piutang_jatuh_tempo($id_pelanggan, $jatuh_tempo = 30, $maksimal_jatuh_tempo = 60) {
        $this->db->select('jurnal.*, pelanggan.nama_pelanggan, sales.nama as nama_sales, sales.no_hp as hp_sales,
            jurnal.tgl as tgl_faktur,
            COALESCE(jurnal.tgl_jatuh_tempo, DATE_ADD(jurnal.tgl, INTERVAL '.$jatuh_tempo.' DAY)) as tgl_jatuh_tempo,
            DATEDIFF(NOW(), COALESCE(jurnal.tgl_jatuh_tempo, DATE_ADD(jurnal.tgl, INTERVAL '.$jatuh_tempo.' DAY))) as hari_terlambat');
        $this->db->from('jurnal');
        $this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id');
        $this->db->join('sales', 'pelanggan.id_sales = sales.id', 'left');
        $this->db->where('jurnal.id_mitra', $id_pelanggan);
        $this->db->where('jurnal.mode', 'Penjualan');
        $this->db->where('jurnal.metode', 'Kredit');
        $this->db->where('jurnal.hutang_sisa >', 0);
        // Tampilkan semua tagihan yang keterlambatannya lebih dari 0 hari (untuk peringatan dan pemblokiran)
        $this->db->where('DATEDIFF(NOW(), COALESCE(jurnal.tgl_jatuh_tempo, DATE_ADD(jurnal.tgl, INTERVAL '.$jatuh_tempo.' DAY))) >', 0);
        $this->db->order_by('jurnal.tgl', 'ASC');
        return $this->db->get()->result();
    }

    public function bayar($id_penjualan, $tgl, $bayar, $metode = 'Tunai') {
        $bayar = (float) $bayar;

        // Step 1: Update saldo piutang pada jurnal asli
        $this->db->query(
            "UPDATE jurnal SET 
                hutang_dibayar = hutang_dibayar + ?,
                hutang_sisa    = hutang_sisa - ?
             WHERE id = ?",
            [$bayar, $bayar, $id_penjualan]
        );

        // Step 2: Catat riwayat pembayaran
        $this->db->insert('piutang_bayar', [
            'id_penjualan' => $id_penjualan,
            'tgl'          => $tgl,
            'bayar'        => $bayar,
            'metode'       => $metode
        ]);

        return true;
    }

    // --- SERVER SIDE DATATABLES ---
    private $column_order = array(null, 'no_faktur', 'nama_pelanggan', 'tgl', 'tgl_jatuh_tempo', 'hutang_total', 'hutang_dibayar', 'hutang_sisa', null, null, null);
    private $column_search = array('jurnal.no_faktur', 'pelanggan.nama_pelanggan');
    private $order = array('jurnal.tgl' => 'desc');

    private function _get_datatables_query() {
        $this->db->select('jurnal.*, pelanggan.nama_pelanggan, pelanggan.no_telp');
        $this->db->from('jurnal');
        $this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id');
        $this->db->where('jurnal.mode', 'Penjualan');
        $this->db->where('jurnal.metode', 'Kredit');
        $this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));

        // Custom filter status
        $filterStatus = $this->input->post('status');
        if ($filterStatus) {
            if ($filterStatus == 'overdue') {
                $this->db->where('jurnal.hutang_sisa >', 0);
                $this->db->where('jurnal.tgl_jatuh_tempo <', date('Y-m-d'));
            } else if ($filterStatus == 'belum') {
                $this->db->where('jurnal.hutang_dibayar', 0);
                $this->db->where('jurnal.hutang_sisa >', 0);
            } else if ($filterStatus == 'sebagian') {
                $this->db->where('jurnal.hutang_dibayar >', 0);
                $this->db->where('jurnal.hutang_sisa >', 0);
            } else if ($filterStatus == 'lunas') {
                $this->db->where('jurnal.hutang_sisa', 0);
            }
        }

        // Custom filter pelanggan
        $filterPelanggan = $this->input->post('pelanggan');
        if ($filterPelanggan) {
            $this->db->where('jurnal.id_mitra', $filterPelanggan);
        }

        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_search) - 1 == $i) $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables() {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1) $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered() {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all() {
        $this->db->from('jurnal');
        $this->db->where('jurnal.mode', 'Penjualan');
        $this->db->where('jurnal.metode', 'Kredit');
        return $this->db->count_all_results();
    }
}
