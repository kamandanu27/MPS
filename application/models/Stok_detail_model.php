<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stok_detail_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		$this->db->select('*');
		$this->db->from('stok_detail');
		$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
		$this->db->order_by('stok_detail.id', 'Asc');
		if($where != null){
			$this->db->where($where);
		}
		$query = $this->db->get();
		return $query;
	}

	public function expired($where = null)
	{
		$this->db->select('*');
		$this->db->from('stok_detail');
		$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
		$this->db->order_by('stok_detail.expired', 'Asc');
		if($where != null){
			$this->db->where($where);
		}
		$query = $this->db->get();
		return $query;
	}

	public function list_expired()
	{
		$date = date('Y-m-d');
		$this->db->select('stok_detail.*, barang.barcode, barang.nama_barang, kategori.nama_kategori,satuan.nama_satuan, barang.harga_beli, barang.harga_jual, barang.stok_limit, barang.terjual');
		$this->db->from('stok_detail');
		$this->db->join('barang', 'stok_detail.id_barang = barang.id');
		$this->db->join('kategori', 'barang.id_kategori = kategori.id');
		$this->db->join('satuan', 'barang.id_satuan = satuan.id');
		$this->db->where('stok_detail.id_cabang', $this->session->userdata('id_cabang'));
		$this->db->where('stok_detail.qty > 0');
		$this->db->where('stok_detail.expired <= "'.$date.'"');
		$this->db->order_by('barang.nama_barang', 'Asc');
		$query = $this->db->get();
		
		return $query;
	}

	public function sum_qty($where)
	{
		$this->db->select_sum('qty');
		$this->db->from('stok_detail');
		$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
		$this->db->where($where);
		$query = $this->db->get();
		return $query;
	}

	public function detail($id)
	{
		$this->db->select('*');
		$this->db->from('stok_detail');
		$this->db->where('id', $id);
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
		if (!isset($data['id_cabang'])) {
			$data['id_cabang'] = $this->session->userdata('id_cabang');
		}
		$this->db->insert('stok_detail', $data);
	}

	public function update($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('stok_detail', $data);
	}

	public function update_barang($data)
	{
		$this->db->where('id_barang', $data['id_barang']);
		$this->db->update('stok_detail', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('stok_detail');
	}

	public function delete_barang($id)
	{
		$this->db->where('id_barang', $id);
		$this->db->delete('stok_detail');
	}

}
