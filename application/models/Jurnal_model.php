<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jurnal_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null, $order = 'Desc')
	{
		$this->db->select('jurnal.*, daftar_akun.nama_akun');
		$this->db->from('jurnal');
		$this->db->join('daftar_akun', 'jurnal.id_akun = daftar_akun.id');
		$this->db->where('(jurnal.is_deleted = 0 OR jurnal.is_deleted IS NULL)');
		$this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
		$this->db->order_by('jurnal.id', $order);
		if($where != null){
			$this->db->where($where);
		}
		$query = $this->db->get();
		return $query;
	}
	

	public function detail($id)
	{
		$this->db->select('jurnal.*, supplier.nama_supplier');
		$this->db->from('jurnal');
		$this->db->join('supplier', 'jurnal.id_mitra = supplier.id');
		$this->db->where('(jurnal.is_deleted = 0 OR jurnal.is_deleted IS NULL)');
		$this->db->where('jurnal.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function sum($where)
	{
		$this->db->select('sum(debit) as total');
		$this->db->from('jurnal');
		$this->db->where('(is_deleted = 0 OR is_deleted IS NULL)');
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
		$this->db->where('(is_deleted = 0 OR is_deleted IS NULL)');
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

		if (!isset($data['uuid'])) {
			$data['uuid'] = isset($data['id']) ? $data['id'] : generate_uuid();
			$data['sync_status'] = 'pending';
		}

		if (!isset($data['id_cabang'])) {
			$data['id_cabang'] = $this->session->userdata('id_cabang');
		}

		$this->db->insert('jurnal', $data);
	}

	public function update($data, $id)
	{
		$data['id_user'] = $this->session->userdata('user_id');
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

		$this->db->where('id_pembelian', $id);
		$this->db->update('pembelian_detail', $data_del);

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
		$q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) AND jurnal.mode = 'Pembelian' AND id_cabang = ?", [$id_cabang]);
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

	function get_no_faktur_pengeluaran(){
		date_default_timezone_set('Asia/Jakarta');
		$y = date('y');
		$m = date('m');
		$id_cabang = $this->session->userdata('id_cabang');
		$q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) AND jurnal.mode = 'Pengeluaran' AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'PN.'.$y.'.'.$m.'.'.$kd;
    }

	function get_no_faktur_transfer(){
		date_default_timezone_set('Asia/Jakarta');
		$y = date('y');
		$m = date('m');
		$id_cabang = $this->session->userdata('id_cabang');
		$q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) AND jurnal.mode = 'Transfer' AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'TF.'.$y.'.'.$m.'.'.$kd;
    }

	function get_no_faktur_piutang(){
		date_default_timezone_set('Asia/Jakarta');
		$y = date('y');
		$m = date('m');
		$id_cabang = $this->session->userdata('id_cabang');
		$q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) AND jurnal.mode = 'Penerimaan Piutang' AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'PP.'.$y.'.'.$m.'.'.$kd;
    }

    function get_no_faktur_hutang(){
        date_default_timezone_set('Asia/Jakarta');
        $y = date('y');
        $m = date('m');
        $id_cabang = $this->session->userdata('id_cabang');
        $q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) AND jurnal.mode = 'Pembayaran Hutang' AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'BH.'.$y.'.'.$m.'.'.$kd;
    }

    function get_no_faktur_pemasukan(){
		date_default_timezone_set('Asia/Jakarta');
		$y = date('y');
		$m = date('m');
		$id_cabang = $this->session->userdata('id_cabang');
		$q = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS kd_max FROM jurnal WHERE MONTH(tgl) = MONTH(CURDATE()) AND YEAR(tgl) = YEAR(CURDATE()) AND jurnal.mode = 'Pemasukan' AND id_cabang = ?", [$id_cabang]);
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }else{
            $kd = "0001";
        }
        return 'PM.'.$y.'.'.$m.'.'.$kd;
    }
}
