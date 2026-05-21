<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_piutang_model extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->load->database();
	}

	public function get_umur_piutang() {
		$sql = "
			SELECT 
				j.no_faktur, 
				j.tgl, 
				p.nama_pelanggan, 
				j.hutang_sisa as piutang,
				DATEDIFF(CURDATE(), j.tgl) as umur,
				CASE WHEN DATEDIFF(CURDATE(), j.tgl) BETWEEN 0 AND 30 THEN j.hutang_sisa ELSE 0 END as range_1,
				CASE WHEN DATEDIFF(CURDATE(), j.tgl) BETWEEN 31 AND 60 THEN j.hutang_sisa ELSE 0 END as range_2,
				CASE WHEN DATEDIFF(CURDATE(), j.tgl) BETWEEN 61 AND 90 THEN j.hutang_sisa ELSE 0 END as range_3,
				CASE WHEN DATEDIFF(CURDATE(), j.tgl) BETWEEN 91 AND 120 THEN j.hutang_sisa ELSE 0 END as range_4,
				CASE WHEN DATEDIFF(CURDATE(), j.tgl) > 120 THEN j.hutang_sisa ELSE 0 END as range_5
			FROM jurnal j
			JOIN pelanggan p ON j.id_mitra = p.id
			WHERE j.mode = 'Penjualan' 
			  AND j.hutang_sisa > 0
			  AND j.id_cabang = ?
			ORDER BY j.tgl ASC
		";
		return $this->db->query($sql, [$this->session->userdata('id_cabang')]);
	}
}
