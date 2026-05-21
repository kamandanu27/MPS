<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Daftar_akun_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		if($where == null){
			$this->db->select('daftar_akun.*, kategori_akun.kategori_akun');
			$this->db->from('daftar_akun');
			$this->db->join('kategori_akun', 'daftar_akun.id_kategori_akun = kategori_akun.id');
			$this->db->where('daftar_akun.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('daftar_akun.nomor_akun', 'Asc');
			$query = $this->db->get();
		}else{
			$this->db->select('daftar_akun.*, kategori_akun.kategori_akun');
			$this->db->from('daftar_akun');
			$this->db->join('kategori_akun', 'daftar_akun.id_kategori_akun = kategori_akun.id');
			$this->db->where('daftar_akun.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('daftar_akun.nomor_akun', 'Asc');
			$this->db->where($where);
			$query = $this->db->get();
		}
		return $query;
	}

	public function detail($id)
	{
		$this->db->select('daftar_akun.*, kategori_akun.kategori_akun');
		$this->db->from('daftar_akun');
		$this->db->join('kategori_akun', 'daftar_akun.id_kategori_akun = kategori_akun.id');
		$this->db->where('daftar_akun.id', $id);
		$this->db->where('daftar_akun.id_cabang', $this->session->userdata('id_cabang'));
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
		return $this->db->insert('daftar_akun', $data);
	}

	public function update($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('daftar_akun', $data);
	}

	public function delete($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('daftar_akun');
	}

    /**
     * Menghitung saldo akhir akun secara real-time
     * Rumus: Saldo Awal + Total Mutasi (disesuaikan posisi normal)
     */
    public function get_saldo($id_akun) {
        $akun = $this->db->get_where('daftar_akun', ['id' => $id_akun])->row();
        if (!$akun) return 0;
        
        $saldo_awal = (float)$akun->saldo_awal;
        
        // Ambil mutasi dari jurnal
        $this->db->select('SUM(debit) as total_debit, SUM(kredit) as total_kredit');
        $this->db->from('jurnal');
        $this->db->where('id_akun', $id_akun);
        $this->db->where('id_cabang', $this->session->userdata('id_cabang'));
        $res = $this->db->get()->row();
        
        $total_debit  = $res ? (float)$res->total_debit : 0;
        $total_kredit = $res ? (float)$res->total_kredit : 0;
        
        // Logika Akuntansi: 
        // Debit (+) untuk Aktiva/Beban, Kredit (-)
        // Kredit (+) untuk Hutang/Modal/Pendapatan, Debit (-)
        if (strtoupper($akun->posisi) == 'DEBIT') {
            return $saldo_awal + $total_debit - $total_kredit;
        } else {
            return $saldo_awal + $total_kredit - $total_debit;
        }
    }
    public function get_id_by_nomor($nomor_akun)
    {
        $q = $this->db->get_where('daftar_akun', ['nomor_akun' => $nomor_akun, 'id_cabang' => $this->session->userdata('id_cabang')])->row();
        if ($q) {
            return (isset($q->uuid) && !empty($q->uuid)) ? $q->uuid : $q->id;
        }
        return null;
    }

}
