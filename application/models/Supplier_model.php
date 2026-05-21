<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('*');
			$this->db->from('supplier');
			$this->db->where('is_deleted', 0);
			$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('supplier.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('*');
			$this->db->from('supplier');
			$this->db->where('is_deleted', 0);
			$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('supplier.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}

	public function detail($id)
	{
		$this->db->select('*');
		$this->db->from('supplier');
		$this->db->where('is_deleted', 0);
		$this->db->where('id', $id);
		$query = $this->db->get();
		return $query;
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
		$this->db->insert('supplier', $data);
	}

	public function update($data)
	{
		$data['sync_status'] = 'pending';
		$this->db->where('id', $data['id']);
		$this->db->update('supplier', $data);
	}

	public function delete($id)
	{
		$data_del = [
			'is_deleted' => 1,
			'deleted_at' => date('Y-m-d H:i:s'),
			'sync_status' => 'pending'
		];
		$this->db->where('id', $id);
		$this->db->update('supplier', $data_del);
	}

}
