<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stok_opname_detail_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('stok_opname_detail.*, barang.nama_barang, barang.barcode');
			$this->db->from('stok_opname_detail');
			$this->db->join('barang', 'stok_opname_detail.id_barang = barang.id');
			$this->db->order_by('stok_opname_detail.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('stok_opname_detail.*, barang.nama_barang, barang.barcode');
			$this->db->from('stok_opname_detail');
			$this->db->join('barang', 'stok_opname_detail.id_barang = barang.id');
			$this->db->order_by('stok_opname_detail.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}

	public function detail($id)
	{
		$this->db->select('stok_opname_detail.*, barang.nama_barang, barang.barcode');
		$this->db->from('stok_opname_detail');
		$this->db->join('barang', 'stok_opname_detail.id_barang = barang.id');
		$this->db->where('stok_opname_detail.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function insert($data)
	{
		if (empty($data['id'])) {
			$this->load->helper('sync');
			$data['id'] = generate_uuid();
		}
		$this->db->insert('stok_opname_detail', $data);
	}

	public function update($data, $id)
	{
		$this->db->where('stok_opname_detail.id', $id);
		$this->db->update('stok_opname_detail', $data);
	}

	public function delete_by_opname($id_opname)
	{
		$this->db->where('id_opname', $id_opname);
		$this->db->delete('stok_opname_detail');
	}
}
