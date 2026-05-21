<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stok_opname_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('stok_opname.*');
			$this->db->from('stok_opname');
			$this->db->where('stok_opname.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('stok_opname.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('stok_opname.*');
			$this->db->from('stok_opname');
			$this->db->where('stok_opname.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('stok_opname.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}

	public function detail($id)
	{
		$this->db->select('stok_opname.*');
		$this->db->from('stok_opname');
		$this->db->where('stok_opname.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function insert($data)
	{
		$data['id_user'] = $this->session->userdata('user_id');
		if (empty($data['id'])) {
			$this->load->helper('sync');
			$data['id'] = generate_uuid();
		}
		if (!isset($data['id_cabang'])) {
			$data['id_cabang'] = $this->session->userdata('id_cabang');
		}
		$this->db->insert('stok_opname', $data);
        return $data['id'];
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('stok_opname');
	}

    public function get_no_faktur()
    {
        $y = date('y');
        $m = date('m');
        $id_cabang = $this->session->userdata('id_cabang');
        $q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM stok_opname WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'SO.'.$y.'.'.$m.'.'.$kd;
    }
}
