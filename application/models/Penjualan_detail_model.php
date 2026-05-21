<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjualan_detail_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('penjualan_detail.*, barang.nama_barang, barang.kode_barang, barang.harga_jual as harga_jual_master');
			$this->db->from('penjualan_detail');
			$this->db->join('barang', 'penjualan_detail.id_barang = barang.id', 'left');
			$this->db->order_by('penjualan_detail.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('penjualan_detail.*, barang.nama_barang, barang.kode_barang, barang.harga_jual as harga_jual_master');
			$this->db->from('penjualan_detail');
			$this->db->join('barang', 'penjualan_detail.id_barang = barang.id');
			$this->db->order_by('penjualan_detail.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}
	

	public function detail($id)
	{
		$this->db->select('penjualan_detail.*, barang.nama_barang');
		$this->db->from('penjualan_detail');
		$this->db->join('barang', 'penjualan_detail.id_barang = barang.id', 'left');
		$this->db->where('penjualan_detail.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function sum($where)
	{
		$this->db->select('SUM(penjualan_detail.qty * penjualan_detail.harga) as total');
		$this->db->from('penjualan_detail');
		$this->db->join('barang', 'penjualan_detail.id_barang = barang.id');
		$this->db->where($where);
		$query = $this->db->get();
		
		return $query;
	}

	public function sumhpp($where)
	{
		$this->db->select('SUM(penjualan_detail.qty * penjualan_detail.hpp) as total');
		$this->db->from('penjualan_detail');
		$this->db->join('barang', 'penjualan_detail.id_barang = barang.id');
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
        if (!isset($data['id_cabang'])) {
            $data['id_cabang'] = $this->session->userdata('id_cabang');
        }
        $this->db->insert('penjualan_detail', $data);
    }

	public function update($data, $id)
	{
		$this->db->where('penjualan_detail.id', $id);
		$this->db->update('penjualan_detail', $data);
	}

	public function update_idpenjualan($data, $current_id = '0')
	{
		$this->db->where('id_penjualan', $current_id);
		$this->db->update('penjualan_detail', $data);
	}

	public function addqty($data)
	{
		$this->db->where('id_barang', $data['id_barang']);
		$this->db->where('id_penjualan', $data['id_penjualan']);
		$this->db->where('satuan', $data['satuan']);
		$this->db->update('penjualan_detail', $data);
	}

	public function delete_barang($id, $cart_id = '0')
	{
		$this->db->where('id', $id);
		$this->db->where('id_penjualan', $cart_id);
		$this->db->delete('penjualan_detail');
	}

}
