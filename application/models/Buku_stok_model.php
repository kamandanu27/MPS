<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_stok_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }	

    public function get_riwayat($id_barang, $tgl_awal, $tgl_akhir) {
        $id_cabang = $this->session->userdata('id_cabang');
        $sql = "
            SELECT tgl, no_faktur, tipe, masuk, keluar, memo, mitra, username FROM (

                -- MASUK: Pembelian
                SELECT j.tgl, j.no_faktur, 'Pembelian' as tipe, 
                       COALESCE(pd.qty * pd.konversi, pd.qty) as masuk, 
                       0 as keluar, 
                       'Pembelian Barang' as memo,
                       s.nama_supplier as mitra,
                       u.username
                FROM pembelian_detail pd
                JOIN jurnal j ON pd.id_pembelian = j.id
                LEFT JOIN supplier s ON j.id_mitra = s.id
                LEFT JOIN users u ON j.id_user = u.id
                WHERE pd.id_barang = ? AND j.tgl BETWEEN ? AND ? AND j.id_cabang = ?
                
                UNION ALL
                
                -- KELUAR: Penjualan
                SELECT j.tgl, j.no_faktur, 'Penjualan' as tipe, 
                       0 as masuk, 
                       COALESCE(pd.qty * pd.konversi, pd.qty) as keluar, 
                       'Penjualan Barang' as memo,
                       p.nama_pelanggan as mitra,
                       u.username
                FROM penjualan_detail pd
                JOIN jurnal j ON pd.id_penjualan = j.id
                LEFT JOIN pelanggan p ON j.id_mitra = p.id
                LEFT JOIN users u ON j.id_user = u.id
                WHERE pd.id_barang = ? AND j.tgl BETWEEN ? AND ? AND j.id_cabang = ?
                
                UNION ALL
                
                -- MASUK: Retur Jual (barang dikembalikan konsumen => stok naik)
                SELECT j.tgl, j.no_faktur, 'Retur Jual' as tipe, 
                       COALESCE(rd.qty, 0) as masuk, 
                       0 as keluar, 
                       'Retur dari Konsumen' as memo,
                       p.nama_pelanggan as mitra,
                       u.username
                FROM retur_jual_detail rd
                JOIN jurnal j ON rd.id_retur_jual = j.id AND j.id > 0
                LEFT JOIN pelanggan p ON j.id_mitra = p.id
                LEFT JOIN users u ON j.id_user = u.id
                WHERE rd.id_barang = ? AND rd.id_retur_jual > 0 AND j.tgl BETWEEN ? AND ? AND j.id_cabang = ?
                
                UNION ALL
                
                -- KELUAR: Retur Beli (barang dikembalikan ke supplier => stok turun)
                SELECT j.tgl, j.no_faktur, 'Retur Beli' as tipe, 
                       0 as masuk, 
                       COALESCE(rd.qty, 0) as keluar, 
                       'Retur ke Supplier' as memo,
                       s.nama_supplier as mitra,
                       u.username
                FROM retur_beli_detail rd
                JOIN jurnal j ON rd.id_retur_beli = j.id AND j.id > 0
                LEFT JOIN supplier s ON j.id_mitra = s.id
                LEFT JOIN users u ON j.id_user = u.id
                WHERE rd.id_barang = ? AND rd.id_retur_beli > 0 AND j.tgl BETWEEN ? AND ? AND j.id_cabang = ?

                UNION ALL

                -- Stok Opname (selisih bisa + atau -)
                SELECT so.tgl, so.no_faktur, 'Opname' as tipe, 
                    CASE WHEN sd.selisih > 0 THEN sd.selisih ELSE 0 END as masuk,
                    CASE WHEN sd.selisih < 0 THEN ABS(sd.selisih) ELSE 0 END as keluar,
                    IFNULL(so.keterangan, 'Stok Opname') as memo,
                    '-' as mitra,
                    u.username
                FROM stok_opname_detail sd
                JOIN stok_opname so ON sd.id_opname = so.id
                LEFT JOIN users u ON so.id_user = u.id
                WHERE sd.id_barang = ? AND so.tgl BETWEEN ? AND ? AND so.id_cabang = ?

            ) as combined
            ORDER BY tgl ASC, no_faktur ASC
        ";
        
        return $this->db->query($sql, [
            $id_barang, $tgl_awal, $tgl_akhir, $id_cabang, // Pembelian
            $id_barang, $tgl_awal, $tgl_akhir, $id_cabang, // Penjualan
            $id_barang, $tgl_awal, $tgl_akhir, $id_cabang, // Retur Jual
            $id_barang, $tgl_awal, $tgl_akhir, $id_cabang, // Retur Beli
            $id_barang, $tgl_awal, $tgl_akhir, $id_cabang  // Opname
        ]);
    }

    public function get_stok_awal($id_barang, $tgl_awal) {
        $id_cabang = $this->session->userdata('id_cabang');
        $sql = "
            SELECT (
                COALESCE((
                    SELECT SUM(COALESCE(pd.qty * pd.konversi, pd.qty)) 
                    FROM pembelian_detail pd 
                    JOIN jurnal j ON pd.id_pembelian = j.id 
                    WHERE pd.id_barang = ? AND j.tgl < ? AND j.id_cabang = ?
                ), 0) +
                COALESCE((
                    SELECT SUM(rd.qty) 
                    FROM retur_jual_detail rd 
                    JOIN jurnal j ON rd.id_retur_jual = j.id AND j.id > 0
                    WHERE rd.id_barang = ? AND rd.id_retur_jual > 0 AND j.tgl < ? AND j.id_cabang = ?
                ), 0) +
                COALESCE((
                    SELECT SUM(CASE WHEN selisih > 0 THEN selisih ELSE 0 END) 
                    FROM stok_opname_detail sd 
                    JOIN stok_opname so ON sd.id_opname = so.id 
                    WHERE sd.id_barang = ? AND so.tgl < ? AND so.id_cabang = ?
                ), 0)
            ) - (
                COALESCE((
                    SELECT SUM(COALESCE(pd.qty * pd.konversi, pd.qty)) 
                    FROM penjualan_detail pd 
                    JOIN jurnal j ON pd.id_penjualan = j.id 
                    WHERE pd.id_barang = ? AND j.tgl < ? AND j.id_cabang = ?
                ), 0) +
                COALESCE((
                    SELECT SUM(rd.qty) 
                    FROM retur_beli_detail rd 
                    JOIN jurnal j ON rd.id_retur_beli = j.id AND j.id > 0
                    WHERE rd.id_barang = ? AND rd.id_retur_beli > 0 AND j.tgl < ? AND j.id_cabang = ?
                ), 0) +
                COALESCE((
                    SELECT SUM(CASE WHEN selisih < 0 THEN ABS(selisih) ELSE 0 END) 
                    FROM stok_opname_detail sd 
                    JOIN stok_opname so ON sd.id_opname = so.id 
                    WHERE sd.id_barang = ? AND so.tgl < ? AND so.id_cabang = ?
                ), 0)
            ) as stok_awal
        ";
        $result = $this->db->query($sql, [
            $id_barang, $tgl_awal, $id_cabang, // In Pembelian
            $id_barang, $tgl_awal, $id_cabang, // In Retur Jual
            $id_barang, $tgl_awal, $id_cabang, // In Opname surplus
            $id_barang, $tgl_awal, $id_cabang, // Out Penjualan
            $id_barang, $tgl_awal, $id_cabang, // Out Retur Beli
            $id_barang, $tgl_awal, $id_cabang  // Out Opname deficit
        ])->row();
        return $result ? (int)$result->stok_awal : 0;
    }
}

