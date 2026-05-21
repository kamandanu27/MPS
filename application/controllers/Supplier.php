<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier extends CI_Controller {

    public function __construct() {
        parent::__construct();
         cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Supplier_model');
        $this->load->model('Audit_model');
        $this->load->helper('alert'); // helper notifikasi swal
    }

    public function index() {
       $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul'      => 'Supplier',
            'js'         => 'supplier.js'
        ];
        $this->load->view('supplier/index', $data);
    }

    public function ajax_list() {
        $this->db->select('
            supplier.*,
            COALESCE(SUM(j.hutang_sisa), 0) as total_sisa_hutang,
            COUNT(CASE WHEN j.hutang_sisa > 0 THEN 1 END) as jumlah_tagihan_aktif
        ');
        $this->db->from('supplier');
        $this->db->join('jurnal j', "j.id_mitra = supplier.id AND j.mode = 'Pembelian' AND j.metode = 'Kredit'", 'left');
        $this->db->where('supplier.id_cabang', $this->session->userdata('id_cabang'));
        $this->db->group_by('supplier.id');
        $list = $this->db->get()->result();

        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = '<b>' . htmlspecialchars($k->nama_supplier) . '</b>';
            $row[] = htmlspecialchars($k->alamat);
            $row[] = htmlspecialchars($k->no_telp);

            // Kolom Hutang
            $sisa = (float) $k->total_sisa_hutang;
            $tagihan = (int) $k->jumlah_tagihan_aktif;
            if ($sisa > 0) {
                $row[] = '<span class="badge badge-danger px-2 py-1" style="font-size:.85rem;">Rp ' . number_format($sisa, 0, ',', '.') . '</span>'
                       . '<br><small class="text-muted">' . $tagihan . ' tagihan aktif</small>';
            } else {
                $row[] = '<span class="badge badge-success px-2 py-1" style="font-size:.85rem;">Lunas</span>';
            }

            $btn_edit = has_akses('supplier', 'edit') ? '
                    <button class="btn btn-warning btn-sm" title="Edit" onclick="editSupplier(\'' . $k->id . '\')">
                        <i class="fas fa-edit fa-sm"></i>
                    </button>' : '';

            $btn_detail = '
                    <button class="btn btn-info btn-sm btn-detail-hutang" 
                        data-id="' . $k->id . '" 
                        data-nama="' . htmlspecialchars($k->nama_supplier) . '"
                        title="Riwayat Pembayaran">
                        <i class="fas fa-file-invoice-dollar fa-sm"></i>
                    </button>';

            $btn_delete = has_akses('supplier', 'delete') ? '
                    <button class="btn btn-danger btn-sm" title="Hapus" onclick="deleteSupplier(\'' . $k->id . '\')">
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
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data,
        ]);
    }

    public function ajax_hutang($id_supplier) {
        $this->load->helper('rupiah');

        $this->db->select('jurnal.*, supplier.nama_supplier');
        $this->db->from('jurnal');
        $this->db->join('supplier', 'jurnal.id_mitra = supplier.id');
        $this->db->where('jurnal.id_mitra', $id_supplier);
        $this->db->where('jurnal.mode', 'Pembelian');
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
        echo json_encode($this->Supplier_model->detail($id)->row_array());
    }

    public function ajax_save() {
        $id_supplier = $this->input->post('id_supplier');
        if ($id_supplier !== '') {
            if (!has_akses('supplier', 'edit')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk mengedit supplier.']);
                return;
            }
        } else {
            if (!has_akses('supplier', 'add')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah supplier.']);
                return;
            }
        }

        $nama = $this->input->post('nama_supplier');
        if (!$nama) {
            echo json_encode(['status' => false, 'message' => 'Nama supplier wajib diisi']);
            return;
        }

        $data = [
            'id' => $this->input->post('id_supplier'),
            'nama_supplier' => $nama,
            'no_telp' => $this->input->post('no_telp'),
            'alamat' => $this->input->post('alamat'),
        ];

        if ($this->input->post('id_supplier') !== '') {
            $this->Supplier_model->update($data);
            set_swal('success', 'Data berhasil diperbarui');
        } else {
            $this->Supplier_model->insert($data);
            set_swal('success', 'Data berhasil ditambahkan');
        }
        
        $this->Audit_model->log($this->input->post('id_supplier') !== '' ? 'Edit Supplier' : 'Tambah Supplier', 'supplier', $this->input->post('id_supplier') ?: $this->db->insert_id(), ($this->input->post('id_supplier') !== '' ? 'Mengubah' : 'Menambah') . ' data supplier ' . $this->input->post('nama_supplier'));

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function ajax_delete($id) {
        if (!has_akses('supplier', 'delete')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menghapus supplier.']);
            return;
        }

        $cek = $this->Supplier_model->detail($id)->row_array();
        $this->Supplier_model->delete($id);
        
        $this->Audit_model->log('Hapus Supplier', 'supplier', $id, 'Menghapus data supplier ' . ($cek['nama_supplier'] ?? '-'));
        
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function import_excel() {
        if (!has_akses('supplier', 'add')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah supplier.']);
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
            // Kolom: Nama Supplier, Alamat, No Telp
            // Berawal dari baris ke-2 (index 1)
            for ($i = 1; $i < count($sheetData); $i++) {
                $row = $sheetData[$i];
                if (empty($row[0])) continue; // Skip jika Nama Supplier kosong

                $nama_supplier = $row[0];
                $alamat        = $row[1] ?? '';
                $no_telp       = $row[2] ?? '';

                $data = [
                    'nama_supplier' => $nama_supplier,
                    'alamat'        => $alamat,
                    'no_telp'       => $no_telp,
                ];

                // Check jika sudah ada (by nama)
                $cek = $this->db->get_where('supplier', ['nama_supplier' => $nama_supplier])->row();
                if ($cek) {
                    $this->db->where('id', $cek->id);
                    $this->db->update('supplier', $data);
                } else {
                    $this->Supplier_model->insert($data);
                }
                $success++;
            }

            $this->Audit_model->log('Import Supplier', 'supplier', 0, 'Mengimport ' . $success . ' data supplier dari Excel');
            
            if (ob_get_length()) ob_clean();
            echo json_encode(['status' => true, 'message' => $success . ' data berhasil diimport']);

        } catch (\Exception $e) {
             if (ob_get_length()) ob_clean();
            echo json_encode(['status' => false, 'message' => 'Gagal memproses file: ' . $e->getMessage()]);
        }
    }
}
