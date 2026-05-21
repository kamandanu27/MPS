<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Retur_jual_detail_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('retur_jual_detail.*, barang.nama_barang');
			$this->db->from('retur_jual_detail');
			$this->db->join('barang', 'retur_jual_detail.id_barang = barang.id');
			$this->db->order_by('retur_jual_detail.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('retur_jual_detail.*, barang.nama_barang');
			$this->db->from('retur_jual_detail');
			$this->db->join('barang', 'retur_jual_detail.id_barang = barang.id');
			$this->db->order_by('retur_jual_detail.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}
	

	public function detail($id)
	{
		$this->db->select('retur_jual_detail.*, barang.nama_barang');
		$this->db->from('retur_jual_detail');
		$this->db->join('barang', 'retur_jual_detail.id_barang = barang.id');
		$this->db->where('retur_jual_detail.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function sum($where)
	{
		$this->db->select('SUM(retur_jual_detail.qty * retur_jual_detail.harga) as total');
		$this->db->from('retur_jual_detail');
		$this->db->join('barang', 'retur_jual_detail.id_barang = barang.id');
		$this->db->where($where);
		$query = $this->db->get();
		
		return $query;
	}

	public function sumhpp($where)
	{
		$this->db->select('SUM(retur_jual_detail.qty * barang.hpp) as total');
		$this->db->from('retur_jual_detail');
		$this->db->join('barang', 'retur_jual_detail.id_barang = barang.id');
		$this->db->where($where);
		$query = $this->db->get();
		return $query;
	}


	public function insert($data)
	{
		$this->db->insert('retur_jual_detail', $data);
	}

	public function update($data, $id)
	{
		$this->db->where('retur_jual_detail.id', $id);
		$this->db->update('retur_jual_detail', $data);
	}

	public function update_idretur_jual($data)
	{
		$this->db->where('id_retur_jual', '0');
		$this->db->update('retur_jual_detail', $data);
	}

	public function addqty($data)
	{
		$this->db->where('id_barang', $data['id_barang']);
		$this->db->where('id_retur_jual', $data['id_retur_jual']);
		$this->db->update('retur_jual_detail', $data);
	}

	public function delete_barang($id)
	{
		$this->db->where('id', $id);
		$this->db->where('id_retur_jual', '0');
		$this->db->delete('retur_jual_detail');
	}

}
