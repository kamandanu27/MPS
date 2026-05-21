<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Retur_beli_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('jurnal.*, supplier.nama_supplier');
			$this->db->from('jurnal');
			$this->db->join('supplier', 'jurnal.id_mitra = supplier.id', 'left');
			$this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('jurnal.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('jurnal.*, supplier.nama_supplier');
			$this->db->from('jurnal');
			$this->db->join('supplier', 'jurnal.id_mitra = supplier.id', 'left');
			$this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('jurnal.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}
	

	public function detail($id)
	{
		$this->db->select('jurnal.*, supplier.nama_supplier');
		$this->db->from('jurnal');
		$this->db->join('supplier', 'jurnal.id_mitra = supplier.id');
		$this->db->where('jurnal.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function sum($where)
	{
		$this->db->select('sum(kredit) as total');
		$this->db->from('jurnal');
		$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
		$this->db->where($where);
		$this->db->where('mode', 'Retur Beli');
		$query = $this->db->get();
		return $query;
	}

	public function akhir()
	{
		$this->db->select('*');
		$this->db->from('jurnal');
		$this->db->order_by('jurnal.id', 'Desc');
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
		if (!isset($data['id_cabang'])) {
			$data['id_cabang'] = $this->session->userdata('id_cabang');
		}
		$this->db->insert('jurnal', $data);
	}

	public function update($data, $id)
	{
		$this->db->where('id', $id);
		$this->db->update('jurnal', $data);
	}

	public function delete($id)
	{
		$this->db->where('id_retur_beli', $id);
		$this->db->delete('retur_beli_detail');

		$this->db->where('id', $id);
		$this->db->delete('jurnal');
	}

	public function delete_jurnal($no_faktur)
	{
		$this->db->where('no_faktur', $no_faktur);
		$this->db->delete('jurnal');
	}

	function get_no_faktur(){
		date_default_timezone_set('Asia/Jakarta');
		$y = date('y');
		$m = date('m');
		$id_cabang = $this->session->userdata('id_cabang');
		$q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) and jurnal.mode = 'Retur Beli' AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'RB.'.$y.'.'.$m.'.'.$kd;
    }

}
