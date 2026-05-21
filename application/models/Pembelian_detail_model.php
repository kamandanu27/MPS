<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembelian_detail_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('pembelian_detail.*, barang.nama_barang');
			$this->db->from('pembelian_detail');
			$this->db->join('barang', 'pembelian_detail.id_barang = barang.id');
			$this->db->order_by('pembelian_detail.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('pembelian_detail.*, barang.nama_barang');
			$this->db->from('pembelian_detail');
			$this->db->join('barang', 'pembelian_detail.id_barang = barang.id');
			$this->db->order_by('pembelian_detail.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}
	

	public function detail($id)
	{
		$this->db->select('pembelian_detail.*, barang.nama_barang');
		$this->db->from('pembelian_detail');
		$this->db->join('barang', 'pembelian_detail.id_barang = barang.id');
		$this->db->where('pembelian_detail.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function sum($where)
	{
		$this->db->select('SUM(pembelian_detail.qty * pembelian_detail.harga) as total');
		$this->db->from('pembelian_detail');
		$this->db->join('barang', 'pembelian_detail.id_barang = barang.id');
		$this->db->where($where);
		$query = $this->db->get();
		
		return $query;
	}


	public function insert($data)
	{
		if (empty($data['id'])) {
			$this->load->helper('sync');
			$data['id'] = generate_uuid();
		}
		$this->db->insert('pembelian_detail', $data);
	}

	public function update($data, $id)
	{
		$this->db->where('pembelian_detail.id', $id);
		$this->db->update('pembelian_detail', $data);
	}

	public function update_idpembelian($data)
	{
		$this->db->where('id_pembelian', 0);
		$this->db->update('pembelian_detail', $data);
	}

	public function addqty($data)
	{
		$this->db->where('id_barang', $data['id_barang']);
		$this->db->where('id_pembelian', $data['id_pembelian']);
		$this->db->update('pembelian_detail', $data);
	}

	public function delete_barang($id)
	{
		$this->db->where('id', $id);
		$this->db->where('id_pembelian',0);
		$this->db->delete('pembelian_detail');
	}

}
