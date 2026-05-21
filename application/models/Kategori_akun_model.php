<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_akun_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		$this->db->select('*');
		$this->db->from('kategori_akun');
		$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
		$this->db->order_by("CASE 
			WHEN kategori_akun LIKE '%Aktiva%' OR kategori_akun LIKE '%Aset%' THEN 1
			WHEN kategori_akun LIKE '%Kewajiban%' OR kategori_akun LIKE '%Hutang%' THEN 2
			WHEN kategori_akun LIKE '%Modal%' OR kategori_akun LIKE '%Ekuitas%' THEN 3
			WHEN kategori_akun LIKE '%Pendapatan%' THEN 4
			WHEN kategori_akun LIKE '%Harga Pokok%' OR kategori_akun LIKE '%HPP%' THEN 5
			WHEN kategori_akun LIKE '%Beban%' OR kategori_akun LIKE '%Biaya%' THEN 6
			ELSE 7 
		END", "ASC");
		if($where != null){
			$this->db->where($where);
		}
		$query = $this->db->get();
		return $query;
	}

	public function detail($id)
	{
		$this->db->select('*');
		$this->db->from('kategori_akun');
		$this->db->where('id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function insert($data)
	{
		if (!isset($data['id_cabang'])) {
			$data['id_cabang'] = $this->session->userdata('id_cabang');
		}
		$this->db->insert('kategori_akun', $data);
	}

	public function update($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('kategori_akun', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('kategori_akun');
	}

}
