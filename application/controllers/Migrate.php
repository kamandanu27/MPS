<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate extends CI_Controller {

    public function index() {
        echo "Usage: migrate/barang_refs";
    }

    public function barang_refs() {
        $this->db->trans_start();

        // Check if barang has id_old
        if (!$this->db->field_exists('id_old', 'barang')) {
            echo "Error: Column 'id_old' does not exist in table 'barang'. Cannot map old IDs to UUIDs.";
            return;
        }

        $tables = [
            'stok_detail' => 'id_barang',
            'penjualan_detail' => 'id_barang',
            'pembelian_detail' => 'id_barang',
            'retur_beli_detail' => 'id_barang',
            'stok_opname_detail' => 'id_barang',
            'produk_satuan' => 'id_produk'
        ];

        foreach ($tables as $table => $column) {
            echo "Processing $table.$column...<br>";
            
            // Ensure column can hold UUID
            $this->db->query("ALTER TABLE `$table` MODIFY `$column` CHAR(36)");
            
            // Update values by joining with barang
            $this->db->query("UPDATE `$table` t JOIN barang b ON t.`$column` = b.id_old SET t.`$column` = b.id");
            
            echo "Done $table.<br>";
        }

        $this->db->trans_complete();
        echo "Migration finished.";
    }
}
