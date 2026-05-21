<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekomendasi_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get recommendation data for all products
     * @param int|null $id_supplier Filter by last supplier
     */
    public function get_recommendations($id_supplier = null)
    {
        // 1. Get all products first
        $this->db->select('barang.*, kategori.nama_kategori, satuan.nama_satuan');
        $this->db->from('barang');
        $this->db->join('kategori', 'barang.id_kategori = kategori.id', 'left');
        $this->db->join('satuan', 'barang.id_satuan = satuan.id', 'left');
        $products = $this->db->get()->result_array();

        $results = [];
        $today = date('Y-m-d');
        $thirty_days_ago = date('Y-m-d', strtotime('-30 days'));

        foreach ($products as $p) {
            $id_barang = $p['id'];

            // 2. Calculate Current Stock
            $stok_row = $this->db->select('SUM(qty) as total_stok')
                                 ->from('stok_detail')
                                 ->where('id_barang', $id_barang)
                                 ->get()->row_array();
            $current_stock = (float) ($stok_row['total_stok'] ?? 0);

            // 3. Calculate ADS (Average Daily Sales) - 30 days
            $sales_row = $this->db->select('SUM(qty) as total_sales')
                                  ->from('penjualan_detail')
                                  ->join('jurnal', 'penjualan_detail.id_penjualan = jurnal.id')
                                  ->where('penjualan_detail.id_barang', $id_barang)
                                  ->where('jurnal.tgl >=', $thirty_days_ago)
                                  ->where('jurnal.mode', 'Penjualan')
                                  ->get()->row_array();
            $total_sales_30 = (float) ($sales_row['total_sales'] ?? 0);
            $ads = $total_sales_30 / 30;

            // 4. Get Last Supplier
            $supp_row = $this->db->select('jurnal.id_mitra, supplier.nama_supplier')
                                  ->from('pembelian_detail')
                                  ->join('jurnal', 'pembelian_detail.id_pembelian = jurnal.id')
                                  ->join('supplier', 'jurnal.id_mitra = supplier.id')
                                  ->where('pembelian_detail.id_barang', $id_barang)
                                  ->where('jurnal.mode', 'Pembelian')
                                  ->order_by('jurnal.tgl', 'DESC')
                                  ->order_by('jurnal.id', 'DESC')
                                  ->limit(1)
                                  ->get()->row_array();
            
            $last_supplier_id = $supp_row ? $supp_row['id_mitra'] : null;
            $last_supplier_name = $supp_row ? $supp_row['nama_supplier'] : '---';

            // Filter by supplier if requested
            if ($id_supplier !== null && $id_supplier != '' && $last_supplier_id != $id_supplier) {
                continue;
            }

            // 5. Calculations
            $days_left = ($ads > 0) ? ($current_stock / $ads) : 999;
            $saran_order = 0;
            if ($days_left < 30) {
                // Target stock for 30 days
                $saran_order = ceil(($ads * 30) - $current_stock);
                if ($saran_order < 0) $saran_order = 0;
            }

            // Urgency Status
            $status = 'Aman';
            $urgency_level = 3; // 1: Urgent, 2: Warning, 3: Normal
            
            if ($days_left < 3) {
                $status = 'Urgent';
                $urgency_level = 1;
            } elseif ($days_left < 7 || $current_stock <= $p['stok_limit']) {
                $status = 'Warning';
                $urgency_level = 2;
            }

            if ($saran_order > 0) {
                $results[] = [
                    'id' => $p['id'],
                    'nama_barang' => $p['nama_barang'],
                    'barcode' => $p['barcode'],
                    'kategori' => $p['nama_kategori'],
                    'satuan' => $p['nama_satuan'],
                    'harga_beli' => (float) $p['harga_beli'],
                    'stok' => $current_stock,
                    'stok_limit' => $p['stok_limit'],
                    'ads' => $ads,
                    'days_left' => $days_left,
                    'saran_order' => $saran_order,
                    'last_supplier_name' => $last_supplier_name,
                    'status' => $status,
                    'urgency_level' => $urgency_level
                ];
            }
        }

        // Sort by urgency level
        usort($results, function($a, $b) {
            return $a['urgency_level'] <=> $b['urgency_level'];
        });

        return $results;
    }
}
