<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('*');
			$this->db->from('kategori');
			$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('kategori.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('*');
			$this->db->from('kategori');
			$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('kategori.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}

	public function detail($id)
	{
		$this->db->select('*');
		$this->db->from('kategori');
		$this->db->where('id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function insert($data)
	{
		if (!isset($data['id_cabang'])) {
			$data['id_cabang'] = $this->session->userdata('id_cabang');
		}
		$this->db->insert('kategori', $data);
	}

	public function update($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('kategori', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('kategori');
	}

}
