<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hutang_model extends CI_Model {

    private $column_order = array(null, 'no_faktur', 'nama_supplier', 'tgl', 'tgl_jatuh_tempo', 'hutang_total', 'hutang_dibayar', 'hutang_sisa', null, null);
    private $column_search = array('jurnal.no_faktur', 'supplier.nama_supplier');
    private $order = array('jurnal.tgl' => 'desc');

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    private function _get_datatables_query($filter = 'semua') {
        $this->db->select('jurnal.*, supplier.nama_supplier');
        $this->db->from('jurnal');
        $this->db->join('supplier', 'jurnal.id_mitra = supplier.id');
        $this->db->where('jurnal.mode', 'Pembelian');
        $this->db->where('jurnal.metode', 'Kredit');
        $this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
        $this->db->where('(jurnal.is_deleted = 0 OR jurnal.is_deleted IS NULL)');

        if ($filter == 'belum_lunas') {
            $this->db->where('jurnal.hutang_sisa >', 0);
        } elseif ($filter == 'lunas') {
            $this->db->where('jurnal.hutang_sisa <=', 0);
        } elseif ($filter == 'jatuh_tempo') {
            $this->db->where('jurnal.hutang_sisa >', 0);
            $this->db->where('jurnal.tgl_jatuh_tempo <=', date('Y-m-d'));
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
                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $col_name = $this->column_order[$_POST['order']['0']['column']];
            if ($col_name) {
                $this->db->order_by($col_name, $_POST['order']['0']['dir']);
            }
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables($filter = 'semua') {
        $this->_get_datatables_query($filter);
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered($filter = 'semua') {
        $this->_get_datatables_query($filter);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all($filter = 'semua') {
        $this->db->from('jurnal');
        $this->db->where('mode', 'Pembelian');
        $this->db->where('metode', 'Kredit');
        $this->db->where('id_cabang', $this->session->userdata('id_cabang'));
        $this->db->where('(is_deleted = 0 OR is_deleted IS NULL)');
        if ($filter == 'belum_lunas') {
            $this->db->where('hutang_sisa >', 0);
        } elseif ($filter == 'lunas') {
            $this->db->where('hutang_sisa <=', 0);
        } elseif ($filter == 'jatuh_tempo') {
            $this->db->where('hutang_sisa >', 0);
            $this->db->where('tgl_jatuh_tempo <=', date('Y-m-d'));
        }
        return $this->db->count_all_results();
    }

    public function get_hutang($id = null, $filter = 'semua') {
        $this->db->select('jurnal.*, supplier.nama_supplier');
        $this->db->from('jurnal');
        $this->db->join('supplier', 'jurnal.id_mitra = supplier.id');
        $this->db->where('jurnal.mode', 'Pembelian');
        $this->db->where('jurnal.metode', 'Kredit');
        $this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));

        if ($filter == 'belum_lunas') {
            $this->db->where('jurnal.hutang_sisa >', 0);
        } elseif ($filter == 'lunas') {
            $this->db->where('jurnal.hutang_sisa <=', 0);
        } elseif ($filter == 'jatuh_tempo') {
            $this->db->where('jurnal.hutang_sisa >', 0);
            $this->db->group_start();
            $this->db->where('jurnal.tgl_jatuh_tempo <=', date('Y-m-d'));
            $this->db->or_where('jurnal.tgl_jatuh_tempo', NULL);
            $this->db->group_end();
        }

        if ($id) {
            $this->db->where('jurnal.id', $id);
            return $this->db->get()->row();
        }
        return $this->db->get()->result();
    }

    public function get_history($id_pembelian) {
        return $this->db->get_where('hutang_bayar', [
            'id_pembelian' => $id_pembelian,
            'id_cabang'    => $this->session->userdata('id_cabang')
        ])->result();
    }

    public function get_pembayaran($id_bayar) {
        return $this->db->get_where('hutang_bayar', [
            'id'        => $id_bayar,
            'id_cabang' => $this->session->userdata('id_cabang')
        ])->row();
    }

    private function get_no_faktur_bayar() {
        $y = date('y');
        $m = date('m');
        $id_cabang = $this->session->userdata('id_cabang');
        $q = $this->db->query("SELECT MAX(RIGHT(no_faktur, 4)) AS kd_max FROM hutang_bayar WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if ($q->num_rows() > 0) {
            $k = $q->row_array();
            $tmp = ((int)$k['kd_max']) + 1;
            $kd = sprintf("%04s", $tmp);
        } else {
            $kd = "0001";
        }
        return 'HB.' . $y . '.' . $m . '.' . $kd;
    }

    public function bayar($id_pembelian, $tgl, $bayar, $metode = 'Tunai', $no_bukti = '') {
        $bayar = (float)$bayar;

        // Step 1: Update original purchase record balance
        $this->db->query(
            "UPDATE jurnal SET 
                hutang_dibayar = hutang_dibayar + ?,
                hutang_sisa    = hutang_sisa - ?
             WHERE id = ? AND id_cabang = ?",
            [$bayar, $bayar, $id_pembelian, $this->session->userdata('id_cabang')]
        );

        // Step 2: Insert payment history
        $this->db->insert('hutang_bayar', [
            'id_pembelian' => $id_pembelian,
            'id_cabang'    => $this->session->userdata('id_cabang'),
            'tgl'          => $tgl,
            'bayar'        => $bayar,
            'metode'       => $metode,
            'no_faktur'    => $no_bukti
        ]);

        return true;
    }

    public function hapus_pembayaran($id_bayar) {
        $data_bayar = $this->get_pembayaran($id_bayar);
        
        // Update sisa hutang di jurnal pembelian
        $this->db->set('hutang_dibayar', 'hutang_dibayar - ' . (float)$data_bayar->bayar, FALSE);
        $this->db->set('hutang_sisa', 'hutang_total - hutang_dibayar', FALSE);
        $this->db->where('id', $data_bayar->id_pembelian);
        $this->db->update('jurnal');

        // Hapus jurnal entries terkait pembayaran ini
        $this->db->where('no_faktur', $data_bayar->no_faktur);
        $this->db->delete('jurnal');

        // Hapus record pembayaran
        $this->db->delete('hutang_bayar', ['id' => $id_bayar]);
    }

    public function update_pembayaran($id_bayar, $data_baru) {
        $old = $this->get_pembayaran($id_bayar);
        $diff = $data_baru['bayar'] - $old->bayar;

        // Update sisa hutang di jurnal pembelian
        $this->db->set('hutang_dibayar', 'hutang_dibayar + ' . (float)$diff, FALSE);
        $this->db->set('hutang_sisa', 'hutang_total - hutang_dibayar', FALSE);
        $this->db->where('id', $old->id_pembelian);
        $this->db->update('jurnal');

        // Update nominal di jurnal terkait
        $this->db->where('no_faktur', $old->no_faktur);
        $this->db->where('debit >', 0);
        $this->db->update('jurnal', ['debit' => $data_baru['bayar'], 'tgl' => $data_baru['tgl']]);

        $this->db->where('no_faktur', $old->no_faktur);
        $this->db->where('kredit >', 0);
        $this->db->update('jurnal', ['kredit' => $data_baru['bayar'], 'tgl' => $data_baru['tgl']]);

        // Update record pembayaran
        $this->db->where('id', $id_bayar);
        $this->db->update('hutang_bayar', $data_baru);
    }
}
