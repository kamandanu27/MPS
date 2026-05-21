<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('*');
			$this->db->from('users');
			$this->db->order_by('users.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('*');
			$this->db->from('users');
			$this->db->order_by('users.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}

	public function detail($id)
	{
		$this->db->select('*');
		$this->db->from('users');
		$this->db->where('id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function insert($data)
	{
		$this->db->insert('users', $data);
	}

	public function update($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('users', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('users');
	}

}
