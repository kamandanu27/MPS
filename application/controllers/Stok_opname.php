<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stok_opname extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login(); 
        $this->load->model('Pengaturan_model');
        $this->load->model('Stok_opname_model');
        $this->load->model('Stok_opname_detail_model');
        $this->load->model('Barang_model');
        $this->load->model('Stok_detail_model');
        $this->load->model('Daftar_akun_model');
        $this->load->model('Audit_model');
        $this->load->helper('tgl_indo');
        $this->load->helper('rupiah');
        $this->load->helper('sync'); // For generate_uuid
    }

    public function index() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = "Stok Opname";
        $data['js'] = "stok_opname.js";
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('stok_opname/index', $data);
        $this->load->view('layouts/footer', $data);
    }

    public function add() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = "Input Stok Opname";
        $data['js'] = "stok_opname_add.js";
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('stok_opname/add', $data);
        $this->load->view('layouts/footer', $data);
    }

    public function ajax_list() {
        $tgl_awal   = $this->input->post('tgl_awal');
        $tgl_akhir  = $this->input->post('tgl_akhir');
        
        if (strpos($tgl_awal, '/') !== false) $tgl_awal = implode("-", array_reverse(explode("/", $tgl_awal)));
        if (strpos($tgl_akhir, '/') !== false) $tgl_akhir = implode("-", array_reverse(explode("/", $tgl_akhir)));

        $list = $this->Stok_opname_model->tabel("stok_opname.tgl between '$tgl_awal' and '$tgl_akhir'")->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = date_indo($k->tgl);
            $row[] = $k->no_faktur;
            $row[] = $k->keterangan;
            $row[] = '
                <div class="btn-group">
                    <button class="btn btn-primary btn-xs mr-1" title="Lihat Detail" onclick="showOpname(\'' . $k->id . '\')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            ';
            $data[] = $row;
        }

        echo json_encode([
            "data" => $data,
        ]);
    }

    public function ajax_barang() {
        $list = $this->Barang_model->tabel()->result();

        $data = [];
        foreach ($list as $k) {
            $stok = $k->stok_real ?? 0;
            
            $row = [];
            $row[] = $k->barcode;
            $row[] = $k->nama_barang;
            $row[] = $stok;
            $row[] = '<button type="button" class="btn btn-success btn-sm" onclick="pilihBarang(\'' . $k->id . '\', \'' . $k->barcode . '\', \'' . addslashes(htmlspecialchars($k->nama_barang)) . '\', ' . $stok . ', ' . ($k->hpp ?: 0) . ')">Pilih</button>';
            $data[] = $row;
        }

        if (ob_get_length()) ob_clean();
        echo json_encode([
            "draw" => intval($this->input->post('draw')),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        ]);
    }

    public function save() {
        $tgl = $this->input->post('tgl');
        if (strpos($tgl, '/') !== false) $tgl = implode("-", array_reverse(explode("/", $tgl)));
        
        // Decode items dari JSON string yang dikirim JS (JSON.stringify)
        $items_json = $this->input->post('items_json');
        $items = json_decode($items_json, true);
        
        if (empty($items) || !is_array($items)) {
            echo json_encode(['status' => false, 'message' => 'Data barang kosong atau tidak valid']);
            return;
        }
        
        $opname_data = [
            'no_faktur' => $this->Stok_opname_model->get_no_faktur(),
            'tgl'       => $tgl,
            'keterangan'=> $this->input->post('keterangan')
        ];
        
        $id_opname = $this->Stok_opname_model->insert($opname_data);
        
        $total_nominal = 0;
        foreach ($items as $item) {
            $id_barang = $item['id_barang'];
            
            // Fallback: Jika HPP tidak dikirim frontend, ambil langsung dari DB
            if (!isset($item['hpp']) || $item['hpp'] === null) {
                $barang = $this->Barang_model->detail($id_barang)->row_array();
                $item_hpp = $barang ? floatval($barang['hpp']) : 0;
            } else {
                $item_hpp = floatval($item['hpp']);
            }

            $selisih = (float)$item['stok_fisik'] - (float)$item['stok_sistem'];
            $total_nominal += ($selisih * $item_hpp);
            
            $detail = [
                'id_opname'   => $id_opname,
                'id_barang'   => $id_barang,
                'stok_sistem' => (float)$item['stok_sistem'],
                'stok_fisik'  => (float)$item['stok_fisik'],
                'selisih'     => $selisih,
                'harga_beli'  => $item_hpp,
                'hpp'         => $item_hpp
            ];
            $this->Stok_opname_detail_model->insert($detail);
            
            // Update stok_detail by appending a new adjustment record
            if ($selisih != 0) {
                $this->db->insert('stok_detail', [
                    'id'         => generate_uuid(),
                    'id_barang'  => $id_barang,
                    'id_cabang'  => $this->session->userdata('id_cabang'),
                    'no_batch'   => 'ADJ-' . $opname_data['no_faktur'],
                    'qty'        => $selisih,
                    'harga_beli' => $item_hpp,
                    'expired'    => null
                ]);
            }
        }

        // Journal Entry untuk selisih bernilai
        if ($total_nominal != 0) {
            $jurnal_base = [
                'no_faktur'     => $opname_data['no_faktur'],
                'tgl'           => $tgl,
                'id_mitra'      => 0,
                'id_user'       => $this->session->userdata('user_id'),
                'mode'          => 'Opname',
                'metode'        => '',
                'dibayar'       => 0,
                'kembali'       => 0,
                'diskon'        => 0,
                'hutang_total'  => 0,
                'hutang_dibayar'=> 0,
                'hutang_sisa'   => 0,
                'reff'          => ''
            ];
            
            if ($total_nominal > 0) {
                $this->db->insert('jurnal', array_merge($jurnal_base, [
                    'id' => generate_uuid(),
                    'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1004'), 'debit' => $total_nominal, 'kredit' => 0,
                    'memo' => 'Surplus SO: ' . $opname_data['no_faktur']
                ]));
                $this->db->insert('jurnal', array_merge($jurnal_base, [
                    'id' => generate_uuid(),
                    'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('4004'), 'debit' => 0, 'kredit' => $total_nominal,
                    'memo' => 'Surplus SO: ' . $opname_data['no_faktur']
                ]));
            } else {
                $abs = abs($total_nominal);
                $this->db->insert('jurnal', array_merge($jurnal_base, [
                    'id' => generate_uuid(),
                    'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('6004'), 'debit' => $abs, 'kredit' => 0,
                    'memo' => 'Selisih Kurang SO: ' . $opname_data['no_faktur']
                ]));
                $this->db->insert('jurnal', array_merge($jurnal_base, [
                    'id' => generate_uuid(),
                    'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1004'), 'debit' => 0, 'kredit' => $abs,
                    'memo' => 'Selisih Kurang SO: ' . $opname_data['no_faktur']
                ]));
            }
        }
        
        $this->Audit_model->log('Tambah Stok Opname', 'stok_opname', $id_opname, 'Menambah data stok opname (No Faktur: ' . $opname_data['no_faktur'] . ')');
        
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function show($id) {
        $opname = $this->Stok_opname_model->detail($id)->row_array();
        $details = $this->Stok_opname_detail_model->tabel(['id_opname' => $id])->result();
        
        $data = [
            'opname' => $opname,
            'details' => $details
        ];
        $this->load->view('stok_opname/show', $data);
    }

    public function print_sheet()
    {
        $kategori = $this->input->get('id_kategori');
        $pengaturan = $this->Pengaturan_model->get_data();
        
        $this->db->select('barang.*, satuan.nama_satuan, kategori.nama_kategori');
        $this->db->from('barang');
        $this->db->join('satuan', 'barang.id_satuan = satuan.id');
        $this->db->join('kategori', 'barang.id_kategori = kategori.id');
        if($kategori) $this->db->where('barang.id_kategori', $kategori);
        $this->db->order_by('barang.nama_barang', 'asc');
        $list_barang = $this->db->get()->result();

        $data = [
            'pengaturan' => $pengaturan,
            'list_barang' => $list_barang,
            'tgl' => date('d/m/Y'),
            'kategori_nama' => $kategori ? $this->db->get_where('kategori', ['id' => $kategori])->row()->nama_kategori : 'Semua Kategori'
        ];
        
        $this->load->view('stok_opname/print_sheet', $data);
    }

    public function get_kategori()
    {
        $this->load->model('Kategori_model');
        echo json_encode($this->Kategori_model->tabel()->result());
    }

    public function delete($id) {
        $cek = $this->Stok_opname_model->detail($id)->row_array();
        $this->Stok_opname_detail_model->delete_by_opname($id);
        $this->Stok_opname_model->delete($id);
        
        $this->Audit_model->log('Hapus Stok Opname', 'stok_opname', $id, 'Menghapus data stok opname (No Faktur: ' . ($cek['no_faktur'] ?? '-') . ')');
        
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }
}
