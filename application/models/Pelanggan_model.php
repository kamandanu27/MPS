<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		$this->db->select('pelanggan.*, sales.nama as nama_sales');
		$this->db->from('pelanggan');
		$this->db->join('sales', 'pelanggan.id_sales = sales.id', 'left');
		$this->db->where('pelanggan.is_deleted', 0);
		$this->db->where('pelanggan.id_cabang', $this->session->userdata('id_cabang'));
		$this->db->order_by('pelanggan.id', 'Desc');
		if ($where != null) {
			$this->db->where($where);
		}
		return $this->db->get();
	}

	public function detail($id)
	{
		$this->db->select('pelanggan.*, sales.nama as nama_sales');
		$this->db->from('pelanggan');
		$this->db->join('sales', 'pelanggan.id_sales = sales.id', 'left');
		$this->db->where('pelanggan.is_deleted', 0);
		$this->db->where('pelanggan.id', $id);
		return $this->db->get();
	}

	public function insert($data)
	{
		if (!isset($data['uuid'])) {
			$this->load->helper('sync');
			$data['uuid'] = generate_uuid();
			$data['sync_status'] = 'pending';
		}
		if (!isset($data['id_cabang'])) {
			$data['id_cabang'] = $this->session->userdata('id_cabang');
		}
		$this->db->insert('pelanggan', $data);
	}

	public function update($data)
	{
		$data['sync_status'] = 'pending';
		$this->db->where('id', $data['id']);
		$this->db->update('pelanggan', $data);
	}

	public function delete($id)
	{
		$data_del = [
			'is_deleted' => 1,
			'deleted_at' => date('Y-m-d H:i:s'),
			'sync_status' => 'pending'
		];
		$this->db->where('id', $id);
		$this->db->update('pelanggan', $data_del);
	}

}
