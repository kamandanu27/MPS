<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembelian_model extends CI_Model {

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
		$this->db->select('sum(debit) as total');
		$this->db->from('jurnal');
		$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
		$this->db->where($where);
		$this->db->where('mode', 'Pembelian');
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
		if (empty($data['id'])) {
			$this->load->helper('sync');
			$data['id'] = generate_uuid();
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
		$this->db->where('id_pembelian', $id);
		$this->db->delete('pembelian_detail');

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
		$q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) and jurnal.mode = 'Pembelian'");
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'FB.'.$y.'.'.$m.'.'.$kd;
    }

}
