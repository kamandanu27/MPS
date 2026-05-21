<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Retur_beli_detail_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('retur_beli_detail.*, barang.nama_barang');
			$this->db->from('retur_beli_detail');
			$this->db->join('barang', 'retur_beli_detail.id_barang = barang.id', 'left');
			$this->db->order_by('retur_beli_detail.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('retur_beli_detail.*, barang.nama_barang');
			$this->db->from('retur_beli_detail');
			$this->db->join('barang', 'retur_beli_detail.id_barang = barang.id');
			$this->db->order_by('retur_beli_detail.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}
	

	public function detail($id)
	{
		$this->db->select('retur_beli_detail.*, barang.nama_barang');
		$this->db->from('retur_beli_detail');
		$this->db->join('barang', 'retur_beli_detail.id_barang = barang.id', 'left');
		$this->db->where('retur_beli_detail.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function sum($where)
	{
		$this->db->select('SUM(retur_beli_detail.qty * retur_beli_detail.harga) as total');
		$this->db->from('retur_beli_detail');
		$this->db->join('barang', 'retur_beli_detail.id_barang = barang.id');
		$this->db->where($where);
		$query = $this->db->get();
		
		return $query;
	}


	public function insert($data)
	{
		$this->load->helper('sync');
		if (!isset($data['id'])) {
			$data['id'] = generate_uuid();
		}
		if (!isset($data['uuid'])) {
			$data['uuid'] = $data['id'];
		}
		if (!isset($data['sync_status'])) {
			$data['sync_status'] = 'pending';
		}
		$this->db->insert('retur_beli_detail', $data);
	}

	public function update($data, $id)
	{
		$this->db->where('retur_beli_detail.id', $id);
		$this->db->update('retur_beli_detail', $data);
	}

	public function update_idretur_beli($data)
	{
		$this->db->where('id_retur_beli', '0');
		$this->db->update('retur_beli_detail', $data);
	}

	public function addqty($data)
	{
		$this->db->where('id_barang', $data['id_barang']);
		$this->db->where('id_retur_beli', $data['id_retur_beli']);
		$this->db->update('retur_beli_detail', $data);
	}

	public function delete_barang($id)
	{
		$this->db->where('id', $id);
		$this->db->where('id_retur_beli', '0');
		$this->db->delete('retur_beli_detail');
	}

}
