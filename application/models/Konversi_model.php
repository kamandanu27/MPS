<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Konversi_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('produk_satuan.*, barang.nama_barang');
			$this->db->from('produk_satuan');
			$this->db->join('barang', 'produk_satuan.id_produk = barang.id');
			$this->db->order_by('produk_satuan.konversi', 'Asc');
			$query = $this->db->get();
		}else{
			$this->db->select('produk_satuan.*, barang.nama_barang');
			$this->db->from('produk_satuan');
			$this->db->join('barang', 'produk_satuan.id_produk = barang.id');
			$this->db->order_by('produk_satuan.konversi', 'Asc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}
	

	public function detail($id)
	{
		$this->db->select('produk_satuan.*, barang.nama_barang');
		$this->db->from('produk_satuan');
		$this->db->join('barang', 'produk_satuan.id_produk = barang.id');
		$this->db->where('produk_satuan.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function akhir($id)
	{
		$this->db->select('*');
		$this->db->from('produk_satuan');
		$this->db->order_by('produk_satuan.konversi', 'Desc');
		$this->db->where('produk_satuan.id_produk', $id);
		$this->db->limit(1);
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
		$this->db->insert('produk_satuan', $data);
	}

	public function update($data, $id)
	{
		$this->db->where('id', $id);
		$this->db->update('produk_satuan', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('produk_satuan');
	}

}
