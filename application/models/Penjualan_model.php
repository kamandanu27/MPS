<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjualan_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('jurnal.*, pelanggan.nama_pelanggan');
			$this->db->from('jurnal');
			$this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id', 'left');
			$this->db->where('jurnal.is_deleted', 0);
			$this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('jurnal.id', 'Desc');
			$query = $this->db->get();
		}else{
			$this->db->select('jurnal.*, pelanggan.nama_pelanggan');
			$this->db->from('jurnal');
			$this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id', 'left');
			$this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('jurnal.id', 'Desc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}
	

	public function detail($id)
	{
		$this->db->select('jurnal.*, pelanggan.nama_pelanggan');
		$this->db->from('jurnal');
		$this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id', 'left');
		$this->db->where('jurnal.is_deleted', 0);
		$this->db->where('jurnal.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function sum($where)
	{
		$this->db->select('sum(debit) as total');
		$this->db->from('jurnal');
		$this->db->where('is_deleted', 0);
		$this->db->where('id_cabang', $this->session->userdata('id_cabang'));
		$this->db->where($where);
		$this->db->where('mode', 'penjualan');
		$query = $this->db->get();
		return $query;
	}

	public function akhir()
	{
		$this->db->select('*');
		$this->db->from('jurnal');
		$this->db->where('is_deleted', 0);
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
		if (!isset($data['id_user'])) {
			$data['id_user'] = $this->session->userdata('user_id');
		}
		// Auto-tag id_cabang from session
		if (!isset($data['id_cabang'])) {
			$data['id_cabang'] = $this->session->userdata('id_cabang');
		}
		$this->db->insert('jurnal', $data);
	}

	public function update($data, $id)
	{
		$data['sync_status'] = 'pending';
		$this->db->where('id', $id);
		$this->db->update('jurnal', $data);
	}

	public function delete($id)
	{
		$data_del = [
			'is_deleted' => 1,
			'deleted_at' => date('Y-m-d H:i:s'),
			'sync_status' => 'pending'
		];
		$this->db->where('id_penjualan', $id);
		$this->db->update('penjualan_detail', $data_del);

		$this->db->where('id', $id);
		$this->db->update('jurnal', $data_del);
	}

	public function delete_jurnal($no_faktur)
	{
		$data_del = [
			'is_deleted' => 1,
			'deleted_at' => date('Y-m-d H:i:s'),
			'sync_status' => 'pending'
		];
		$this->db->where('no_faktur', $no_faktur);
		$this->db->update('jurnal', $data_del);
	}

	function get_no_faktur(){
		date_default_timezone_set('Asia/Jakarta');
		$y = date('y');
		$m = date('m');
		$id_cabang = $this->session->userdata('id_cabang');
		$q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) and jurnal.mode = 'Penjualan' AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'FJ.'.$y.'.'.$m.'.'.$kd;
    }

}
