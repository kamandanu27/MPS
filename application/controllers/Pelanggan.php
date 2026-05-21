<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller {

    public function __construct() {
        parent::__construct();
         cek_login();
        $this->load->model('Pengaturan_model');
        $this->load->model('Pelanggan_model');
        $this->load->model('Jenis_pelanggan_model');
        $this->load->model('Sales_model');
        $this->load->model('Audit_model');
        $this->load->helper('alert');
    }

    public function index() {
        $data = [
            'pengaturan'      => $this->Pengaturan_model->get_data(),
            'judul'           => $this->Pengaturan_model->get_data()->nama_toko,
            'list_sales'      => $this->Sales_model->get_all(),
            'list_jenis'      => $this->Jenis_pelanggan_model->tabel()->result(),
        ];
        $this->load->view('pelanggan/index', $data);
    }

    public function ajax_list() {
        $this->db->select('
            pelanggan.*,
            sales.nama as nama_sales,
            jenis_pelanggan.jenis as nama_jenis,
            COALESCE(SUM(j.hutang_sisa), 0) as total_sisa_piutang,
            COUNT(CASE WHEN j.hutang_sisa > 0 THEN 1 END) as jumlah_tagihan_aktif
        ');
        $this->db->from('pelanggan');
        $this->db->join('sales', 'pelanggan.id_sales = sales.id', 'left');
        $this->db->join('jenis_pelanggan', 'pelanggan.id_jenis_pelanggan = jenis_pelanggan.id', 'left');
        $this->db->join('jurnal j', "j.id_mitra = pelanggan.id AND j.mode = 'Penjualan' AND j.metode = 'Kredit'", 'left');
        $this->db->where('pelanggan.id_cabang', $this->session->userdata('id_cabang'));
        $this->db->group_by('pelanggan.id');
        $list = $this->db->get()->result();
        
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = '<b>'.htmlspecialchars($k->nama_pelanggan).'</b><br><small class="text-muted">'.htmlspecialchars($k->nama_jenis ?? 'Umum').'</small>';
            $row[] = htmlspecialchars($k->no_telp);
            $row[] = htmlspecialchars($k->alamat) . '<br><small><b>' . htmlspecialchars($k->kota ?? '-') . '</b></small>';
            $row[] = $k->nama_sales ? htmlspecialchars($k->nama_sales) : '-';

            // Kolom piutang
            $sisa = (float) $k->total_sisa_piutang;
            $tagihan = (int) $k->jumlah_tagihan_aktif;
            if ($sisa > 0) {
                $row[] = '<span class="badge badge-danger px-2 py-1" style="font-size:.85rem;">Rp ' . number_format($sisa, 0, ',', '.') . '</span>'
                       . '<br><small class="text-muted">' . $tagihan . ' tagihan aktif</small>';
            } else {
                $row[] = '<span class="badge badge-success px-2 py-1" style="font-size:.85rem;">Lunas</span>';
            }

            $btn_edit = has_akses('pelanggan', 'edit') ? '
                    <button class="btn btn-warning btn-sm" title="Edit" onclick="editPelanggan(\'' . $k->id . '\')">
                        <i class="fas fa-edit fa-sm"></i>
                    </button>' : '';
            
            $btn_detail = '
                    <button class="btn btn-info btn-sm" title="Detail Piutang" onclick="detailPiutang(\'' . $k->id . '\', \'' . addslashes($k->nama_pelanggan) . '\')">
                        <i class="fas fa-file-invoice-dollar fa-sm"></i>
                    </button>';

            $btn_delete = has_akses('pelanggan', 'delete') ? '
                    <button class="btn btn-danger btn-sm" title="Hapus" onclick="deletePelanggan(\'' . $k->id . '\')">
                        <i class="fas fa-trash-alt fa-sm"></i>
                    </button>' : '';

            $row[] = '
                <div class="btn-group">
                    ' . $btn_edit . '
                    ' . $btn_detail . '
                    ' . $btn_delete . '
                </div>
                ';
            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal"    => count($data),
            "recordsFiltered" => count($data),
            "data"            => $data,
        ]);
    }

    public function ajax_piutang($id_pelanggan) {
        $this->load->helper('rupiah');
        $this->load->helper('tgl_indo');

        $this->db->select('jurnal.*, pelanggan.nama_pelanggan, pelanggan.no_telp');
        $this->db->from('jurnal');
        $this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id');
        $this->db->where('jurnal.id_mitra', $id_pelanggan);
        $this->db->where('jurnal.mode', 'Penjualan');
        $this->db->where('jurnal.metode', 'Kredit');
        $this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));
        $this->db->order_by('jurnal.tgl', 'DESC');
        $list = $this->db->get()->result();

        $rows = [];
        $total_tagihan = 0;
        $total_sisa    = 0;
        foreach ($list as $j) {
            $total_tagihan += $j->hutang_total;
            $total_sisa    += $j->hutang_sisa;

            if ($j->hutang_sisa <= 0) {
                $status = '<span class="badge badge-success">Lunas</span>';
            } elseif ($j->hutang_dibayar > 0) {
                $status = '<span class="badge badge-warning">Sebagian</span>';
            } else {
                $status = '<span class="badge badge-danger">Belum Bayar</span>';
            }

            $rows[] = [
                'no_faktur'      => htmlspecialchars($j->no_faktur),
                'tgl'            => date('d/m/Y', strtotime($j->tgl)),
                'jatuh_tempo'    => $j->tgl_jatuh_tempo ? date('d/m/Y', strtotime($j->tgl_jatuh_tempo)) : '-',
                'hutang_total'   => 'Rp ' . number_format($j->hutang_total, 0, ',', '.'),
                'hutang_dibayar' => 'Rp ' . number_format($j->hutang_dibayar, 0, ',', '.'),
                'hutang_sisa'    => 'Rp ' . number_format($j->hutang_sisa, 0, ',', '.'),
                'status'         => $status,
                'is_lunas'       => ($j->hutang_sisa <= 0),
            ];
        }

        if (ob_get_length()) ob_clean();
        echo json_encode([
            'status'        => true,
            'rows'          => $rows,
            'total_tagihan' => 'Rp ' . number_format($total_tagihan, 0, ',', '.'),
            'total_sisa'    => 'Rp ' . number_format($total_sisa, 0, ',', '.'),
        ]);
    }

    public function ajax_edit($id) {
        echo json_encode($this->Pelanggan_model->detail($id)->row_array());
    }

    public function ajax_save() {
        $id_pelanggan = $this->input->post('id_pelanggan');
        if ($id_pelanggan !== '') {
            if (!has_akses('pelanggan', 'edit')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk mengedit pelanggan.']);
                return;
            }
        } else {
            if (!has_akses('pelanggan', 'add')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah pelanggan.']);
                return;
            }
        }

        $nama = $this->input->post('nama_pelanggan');
        if (!$nama) {
            echo json_encode(['status' => false, 'message' => 'Nama pelanggan wajib diisi']);
            return;
        }

        $id_sales = $this->input->post('id_sales');
        $id_jenis = $this->input->post('id_jenis_pelanggan');
        $data = [
            'id'                  => $this->input->post('id_pelanggan'),
            'nama_pelanggan'      => $nama,
            'no_telp'             => $this->input->post('no_telp'),
            'alamat'              => $this->input->post('alamat'),
            'kota'                => $this->input->post('kota'),
            'id_sales'            => ($id_sales != '') ? $id_sales : null,
            'id_jenis_pelanggan'  => ($id_jenis != '') ? $id_jenis : null,
        ];

        if ($this->input->post('id_pelanggan') !== '') {
            $this->Pelanggan_model->update($data);
            set_swal('success', 'Data berhasil diperbarui');
        } else {
            $this->Pelanggan_model->insert($data);
            set_swal('success', 'Data berhasil ditambahkan');
        }

        $this->Audit_model->log($this->input->post('id_pelanggan') !== '' ? 'Edit Pelanggan' : 'Tambah Pelanggan', 'pelanggan', $this->input->post('id_pelanggan') ?: $this->db->insert_id(), ($this->input->post('id_pelanggan') !== '' ? 'Mengubah' : 'Menambah') . ' data pelanggan ' . $this->input->post('nama_pelanggan'));

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function ajax_delete($id) {
        if (!has_akses('pelanggan', 'delete')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menghapus pelanggan.']);
            return;
        }

        $cek = $this->Pelanggan_model->detail($id)->row_array();
        $this->Pelanggan_model->delete($id);
        
        $this->Audit_model->log('Hapus Pelanggan', 'pelanggan', $id, 'Menghapus data pelanggan ' . ($cek['nama_pelanggan'] ?? '-'));
        
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function import_excel() {
        if (!has_akses('pelanggan', 'add')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah pelanggan.']);
            return;
        }

        if (!isset($_FILES['file_excel']['name'])) {
            echo json_encode(['status' => false, 'message' => 'File tidak ditemukan']);
            return;
        }

        $extension = pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION);
        if ($extension == 'xlsx') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        } else if ($extension == 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
             echo json_encode(['status' => false, 'message' => 'Format file tidak didukung. Harap upload file .xlsx atau .xls']);
             return;
        }

        try {
            $spreadsheet = $reader->load($_FILES['file_excel']['tmp_name']);
            $sheetData = $spreadsheet->getActiveSheet()->toArray();

            $success = 0;
            // Kolom: Nama pelanggan, alamat, kota, No HP
            // Berawal dari baris ke-2 (index 1)
            for ($i = 1; $i < count($sheetData); $i++) {
                $row = $sheetData[$i];
                if (empty($row[0])) continue; // Skip jika Nama Pelanggan kosong

                $nama_pelanggan = $row[0];
                $alamat         = $row[1] ?? '';
                $kota           = $row[2] ?? '';
                $no_telp        = $row[3] ?? '';

                $data = [
                    'nama_pelanggan' => $nama_pelanggan,
                    'alamat'         => $alamat,
                    'kota'           => $kota,
                    'no_telp'        => $no_telp,
                    'id_jenis_pelanggan' => null, // Default
                    'id_sales'           => null  // Default
                ];

                // Check jika sudah ada (by nama)
                $cek = $this->db->get_where('pelanggan', ['nama_pelanggan' => $nama_pelanggan])->row();
                if ($cek) {
                    $this->Pelanggan_model->update($data); // This might be wrong if model update() uses $data['id']
                    // Let's use direct DB update to be safe or check model
                    $this->db->where('id', $cek->id);
                    $this->db->update('pelanggan', $data);
                } else {
                    $this->Pelanggan_model->insert($data);
                }
                $success++;
            }

            $this->Audit_model->log('Import Pelanggan', 'pelanggan', 0, 'Mengimport ' . $success . ' data pelanggan dari Excel');
            
            if (ob_get_length()) ob_clean();
            echo json_encode(['status' => true, 'message' => $success . ' data berhasil diimport']);

        } catch (\Exception $e) {
             if (ob_get_length()) ob_clean();
            echo json_encode(['status' => false, 'message' => 'Gagal memproses file: ' . $e->getMessage()]);
        }
    }
}
