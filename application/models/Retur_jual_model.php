<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Retur_jual_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('jurnal.*, pelanggan.nama_pelanggan, sales.nama as nama_sales');
			$this->db->from('jurnal');
			$this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id', 'left');
			$this->db->join('sales', 'pelanggan.id_sales = sales.id', 'left');
			$this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('jurnal.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('jurnal.*, pelanggan.nama_pelanggan, sales.nama as nama_sales');
			$this->db->from('jurnal');
			$this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id', 'left');
			$this->db->join('sales', 'pelanggan.id_sales = sales.id', 'left');
			$this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('jurnal.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}
	

	public function detail($id)
	{
		$this->db->select('jurnal.*, pelanggan.nama_pelanggan, sales.nama as nama_sales');
		$this->db->from('jurnal');
		$this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id', 'left');
		$this->db->join('sales', 'pelanggan.id_sales = sales.id', 'left');
		$this->db->where('jurnal.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function sum($where)
	{
		$this->db->select('sum(debit) as total');
		$this->db->from('jurnal');
		$this->db->where($where);
		$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
		$this->db->where('mode', 'Retur Jual');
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
		$data['id_user'] = $this->session->userdata('user_id');
		
		if (empty($data['id'])) {
			$this->load->helper('sync');
			$data['id'] = generate_uuid();
		}
		if (!isset($data['id_cabang'])) {
			$data['id_cabang'] = $this->session->userdata('id_cabang');
		}

		if (!isset($data['uuid'])) {
			$data['uuid'] = isset($data['id']) ? $data['id'] : generate_uuid();
			$data['sync_status'] = 'pending';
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
		$this->db->where('id_retur_jual', $id);
		$this->db->delete('retur_jual_detail');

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
		$q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) and jurnal.mode = 'Retur Jual' AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'RJ.'.$y.'.'.$m.'.'.$kd;
    }

}
