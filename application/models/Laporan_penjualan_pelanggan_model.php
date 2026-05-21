<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_penjualan_pelanggan_model extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->load->database();
	}

	public function get_penjualan_per_pelanggan($tgl_awal, $tgl_akhir, $months) {
        $selects = [];
        foreach ($months as $m) {
            $alias = $m['alias'];
            $month = $m['month'];
            $year = $m['year'];
            $selects[] = "SUM(CASE WHEN MONTH(j.tgl) = $month AND YEAR(j.tgl) = $year THEN j.debit ELSE 0 END) as `$alias`";
        }
        
        $select_str = implode(", ", $selects);
        $month_count = count($months);
        if($month_count == 0) $month_count = 1;

		$sql = "
			SELECT 
				p.nama_pelanggan, 
				$select_str,
                SUM(j.debit) as jumlah,
                (SUM(j.debit) / $month_count) as rata_rata
			FROM jurnal j
			JOIN pelanggan p ON j.id_mitra = p.id
			WHERE j.mode = 'Penjualan' 
			  AND j.tgl BETWEEN ? AND ?
			  AND j.id_cabang = ?
			GROUP BY j.id_mitra
			ORDER BY p.nama_pelanggan ASC
		";
		return $this->db->query($sql, [$tgl_awal, $tgl_akhir, $this->session->userdata('id_cabang')]);
	}
}
