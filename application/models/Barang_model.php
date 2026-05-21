<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function tabel($where = null)
	{
		$stok_query = $this->get_stok_query('barang.id');
		if($where == null){
			$this->db->select('barang.*, kategori.nama_kategori, satuan.nama_satuan, ' . $stok_query . ' as stok_real');
			$this->db->from('barang');
			$this->db->join('kategori', 'barang.id_kategori = kategori.id', 'left');
			$this->db->join('satuan', 'barang.id_satuan = satuan.id', 'left');
			$this->db->where('barang.is_deleted', 0);
			$this->db->where('barang.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->order_by('barang.nama_barang', 'Asc');
			$query = $this->db->get();
		}else{
			$this->db->select('barang.*, kategori.nama_kategori, satuan.nama_satuan, ' . $stok_query . ' as stok_real');
			$this->db->from('barang');
			$this->db->join('kategori', 'barang.id_kategori = kategori.id', 'left');
			$this->db->join('satuan', 'barang.id_satuan = satuan.id', 'left');
			$this->db->where('barang.is_deleted', 0);
			$this->db->where('barang.id_cabang', $this->session->userdata('id_cabang'));
			$this->db->where($where);
			$this->db->order_by('barang.nama_barang', 'Asc');
			$query = $this->db->get();
		}
		return $query;
	}
	

	public function detail($id)
	{
		$stok_query = $this->get_stok_query('barang.id');
		$this->db->select('barang.*, kategori.nama_kategori, satuan.nama_satuan, ' . $stok_query . ' as stok_real');
		$this->db->from('barang');
		$this->db->join('kategori', 'barang.id_kategori = kategori.id', 'left');
		$this->db->join('satuan', 'barang.id_satuan = satuan.id', 'left');
		$this->db->where('barang.is_deleted', 0);
		$this->db->where('barang.id', $id);
		$query = $this->db->get();
		return $query;
	}

	public function akhir()
	{
		$this->db->select('*');
		$this->db->from('barang');
		$this->db->where('is_deleted', 0);
		$this->db->order_by('barang.id', 'Desc');
		$this->db->limit(1);
		$query = $this->db->get();
		return $query;
	}

	public function limit()
	{
		$stok_query = $this->get_stok_query('barang.id');
		$this->db->select('barang.*, kategori.nama_kategori, satuan.nama_satuan, ' . $stok_query . ' as stokks');
		$this->db->from('barang');
		$this->db->join('kategori', 'barang.id_kategori = kategori.id', 'left');
		$this->db->join('satuan', 'barang.id_satuan = satuan.id', 'left');
		$this->db->where('barang.is_deleted', 0);
		$this->db->where('barang.id_cabang', $this->session->userdata('id_cabang'));
		$this->db->having('stokks < barang.stok_limit');
		$this->db->order_by('barang.nama_barang', 'Asc');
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
		$this->db->insert('barang', $data);
	}

	public function update($data, $id)
	{
		$data['sync_status'] = 'pending';
		$this->db->where('id', $id);
		$this->db->update('barang', $data);
	}

	public function delete($id)
	{
		$data_del = [
			'is_deleted' => 1,
			'deleted_at' => date('Y-m-d H:i:s'),
			'sync_status' => 'pending'
		];
		$this->db->where('id', $id);
		$this->db->update('barang', $data_del);
	}

	public function get_stok_query($id_barang_field = 'barang.id')
	{
		$id_cabang = $this->session->userdata('id_cabang');
		return "(
            COALESCE((SELECT SUM(COALESCE(pd.qty * pd.konversi, pd.qty)) FROM pembelian_detail pd JOIN jurnal j ON pd.id_pembelian = j.id WHERE pd.id_barang = $id_barang_field AND j.id_cabang = '$id_cabang'), 0) +
            COALESCE((SELECT SUM(rd.qty) FROM retur_jual_detail rd JOIN jurnal j ON rd.id_retur_jual = j.id WHERE rd.id_barang = $id_barang_field AND j.id_cabang = '$id_cabang'), 0) +
            COALESCE((SELECT SUM(CASE WHEN sd.selisih > 0 THEN sd.selisih ELSE 0 END) FROM stok_opname_detail sd JOIN stok_opname so ON sd.id_opname = so.id WHERE sd.id_barang = $id_barang_field AND so.id_cabang = '$id_cabang'), 0)
            -
            COALESCE((SELECT SUM(COALESCE(pd.qty * pd.konversi, pd.qty)) FROM penjualan_detail pd JOIN jurnal j ON pd.id_penjualan = j.id WHERE pd.id_barang = $id_barang_field AND j.id_cabang = '$id_cabang'), 0) -
            COALESCE((SELECT SUM(rd.qty) FROM retur_beli_detail rd JOIN jurnal j ON rd.id_retur_beli = j.id WHERE rd.id_barang = $id_barang_field AND j.id_cabang = '$id_cabang'), 0) -
            COALESCE((SELECT SUM(CASE WHEN sd.selisih < 0 THEN ABS(sd.selisih) ELSE 0 END) FROM stok_opname_detail sd JOIN stok_opname so ON sd.id_opname = so.id WHERE sd.id_barang = $id_barang_field AND so.id_cabang = '$id_cabang'), 0)
        )";
	}

}
