<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Barang_model');
        $this->load->model('Satuan_model');
        $this->load->model('Kategori_model');
        $this->load->model('Stok_detail_model');
        $this->load->model('Stok_opname_model');
        $this->load->model('Stok_opname_detail_model');
        $this->load->model('Daftar_akun_model');
        $this->load->model('Konversi_model');
        $this->load->model('Audit_model');
        $this->load->helper('tgl_indo');
        $this->load->helper('rupiah');
        $this->load->helper('alert'); // helper notifikasi swal
    }

    public function index()
    {
        $data = array(
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => $this->Pengaturan_model->get_data()->nama_toko,
            'list_kategori' => $this->Kategori_model->tabel()->result(),
            'list_satuan' => $this->Satuan_model->tabel()->result(),
        );
        $this->load->view('barang/index', $data);
    }


    public function konversi($id)
    {
        $data = array(
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'list_satuan' => $this->Satuan_model->tabel()->result(),
            'data_barang' => $this->Barang_model->detail($id)->row_array(),
        );
        $this->load->view('konversi/index', $data);
    }


    public function ajax_list()
    {
        $list = $this->Barang_model->tabel()->result();
        $data = [];
        $no = 0;

        // Data statistik untuk header (optional but nice)
        $total_items = count($list);
        $low_stock_count = 0;

        foreach ($list as $k) {
            $stok = $k->stok_real ?? 0;

            if ($stok <= $k->stok_limit) {
                $low_stock_count++;
            }

            // Cek Multi Satuan
            $count_satuan = $this->db->where('id_produk', $k->id)->count_all_results('produk_satuan');
            $badge_satuan = $count_satuan > 0
                ? ' <span class="badge badge-info shadow-sm" style="font-size:10px" title="Multi Satuan">+' . $count_satuan . ' Satuan</span>'
                : '';

            $no++;
            $row = [];
            $row[] = '<div class="text-center">' . $no . '</div>';
            $row[] = '<span class="badge badge-light border" style="font-size:11px">' . htmlspecialchars($k->barcode) . '</span>';
            $row[] = '<strong>' . htmlspecialchars($k->nama_barang) . '</strong>' . $badge_satuan;
            $row[] = '<span class="text-muted small">' . htmlspecialchars($k->nama_kategori) . '</span>';
            $row[] = htmlspecialchars($k->nama_satuan);

            if ($this->session->userdata('role') !== 'kasir') {
                $row[] = '<div class="text-right">Rp ' . rupiah($k->harga_beli) . '</div>';
            }

            $row[] = '<div class="text-right font-weight-bold">Rp ' . rupiah($k->harga_jual) . '</div>';

            // Stock styling
            $stock_class = 'badge-success';
            if ($stok <= 0)
                $stock_class = 'badge-danger';
            elseif ($stok <= $k->stok_limit)
                $stock_class = 'badge-warning';

            $row[] = '<div class="text-center"><span class="badge ' . $stock_class . ' px-2 py-1" style="min-width:40px">' . $stok . '</span></div>';
            $row[] = '<div class="text-center"><span class="badge badge-light border px-2">' . $k->stok_limit . '</span></div>';

            // Custom Action Buttons for POS Professional
            $btn_konversi = '
                <a href="' . base_url('barang/konversi/' . $k->id) . '" class="btn btn-outline-info btn-sm btn-icon-xs mr-1" title="Setting Multi Satuan">
                    <i class="fas fa-layer-group fa-sm"></i>
                </a>';

            $btn_edit = has_akses('barang', 'edit') ? '
                <button class="btn btn-primary btn-sm btn-icon-xs mr-1" title="Edit Master" onclick="editBarang(\'' . $k->id . '\')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>' : '';

            $btn_delete = has_akses('barang', 'delete') ? '
                <button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deleteBarang(\'' . $k->id . '\')">
                    <i class="fas fa-trash-alt fa-sm"></i>
                </button>' : '';

            $row[] = '<div class="text-center">' . $btn_konversi . $btn_edit . $btn_delete . '</div>';

            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Barang_model->tabel()->num_rows(),
            "recordsFiltered" => $this->Barang_model->tabel()->num_rows(),
            "data" => $data,
            "stats" => [
                "total" => $total_items,
                "low" => $low_stock_count
            ]
        ]);
    }

    public function expired_list()
    {
        $list = $this->Stok_detail_model->list_expired()->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {

            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars($k->barcode);
            $row[] = htmlspecialchars($k->nama_barang);
            $row[] = htmlspecialchars($k->nama_kategori);
            $row[] = htmlspecialchars($k->nama_satuan);
            if ($this->session->userdata('role') !== 'kasir') {
                $row[] = htmlspecialchars(rupiah($k->harga_beli));
            }
            $row[] = htmlspecialchars(rupiah($k->harga_jual));
            $row[] = htmlspecialchars($k->qty);
            $row[] = htmlspecialchars($k->terjual);
            $row[] = htmlspecialchars($k->stok_limit);
            $row[] = htmlspecialchars(shortdate_indo($k->expired));
            $btn_edit = has_akses('barang', 'edit') ? '
                <button class="btn btn-warning btn-sm btn-icon-xs" title="Edit" onclick="editBarang(\'' . $k->id . '\')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>' : '';

            $btn_delete = has_akses('barang', 'delete') ? '
                <button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deleteBarang(\'' . $k->id . '\')">
                    <i class="fas fa-trash-alt fa-sm"></i>
                </button>' : '';

            $row[] = $btn_edit . ' ' . $btn_delete;
            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Stok_detail_model->list_expired()->num_rows(),
            "recordsFiltered" => $this->Stok_detail_model->list_expired()->num_rows(),
            "data" => $data,
        ]);
    }

    public function limit_list()
    {
        $list = $this->Barang_model->limit()->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            // $data_expired = $this->Stok_detail_model->expired('stok_detail.id_barang = ' . $k->id . ' and stok_detail.qty > 0')->row_array();
            // if ($data_expired == null) {
            //     $tgl_expired = '-';
            // } else {
            //     $tgl_expired = shortdate_indo($data_expired['expired']);
            // }


            $stok = $k->stokks;


            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars($k->barcode);
            $row[] = htmlspecialchars($k->kode_barang);
            $row[] = htmlspecialchars($k->nama_barang);
            $row[] = htmlspecialchars($k->nama_kategori);
            $row[] = htmlspecialchars($k->nama_satuan);
            if ($this->session->userdata('role') !== 'kasir') {
                $row[] = htmlspecialchars(rupiah($k->harga_beli));
                $row[] = htmlspecialchars(rupiah($k->hpp));
            }
            $row[] = htmlspecialchars(rupiah($k->harga_jual));
            $row[] = htmlspecialchars($stok);
            $row[] = htmlspecialchars($k->terjual);
            $row[] = htmlspecialchars($k->stok_limit);
            // $row[] = htmlspecialchars($tgl_expired);
            $btn_edit = has_akses('barang', 'edit') ? '
                <button class="btn btn-warning btn-sm btn-icon-xs" title="Edit" onclick="editBarang(\'' . $k->id . '\')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>' : '';

            $btn_delete = has_akses('barang', 'delete') ? '
                <button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deleteBarang(\'' . $k->id . '\')">
                    <i class="fas fa-trash-alt fa-sm"></i>
                </button>' : '';

            $row[] = $btn_edit . ' ' . $btn_delete;


            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Barang_model->tabel()->num_rows(),
            "recordsFiltered" => $this->Barang_model->tabel()->num_rows(),
            "data" => $data,
        ]);
    }

    public function ajax_edit($id)
    {
        echo json_encode($this->Barang_model->detail($id)->row_array());
    }

    public function ajax_save()
    {
        $id = $this->input->post('id');
        if ($id !== '') {
            if (!has_akses('barang', 'edit')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk mengedit barang.']);
                return;
            }
        } else {
            if (!has_akses('barang', 'add')) {
                echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah barang.']);
                return;
            }
        }

        $nama = $this->input->post('nama_barang');
        $id_satuan = $this->input->post('id_satuan');
        if (!$nama) {
            echo json_encode(['status' => false, 'message' => 'Nama Barang wajib diisi']);
            return;
        }
        if (!$id_satuan) {
            echo json_encode(['status' => false, 'message' => 'Satuan Barang wajib diisi']);
            return;
        }

        $barcode = trim($this->input->post('barcode'));
        $kode_barang = trim($this->input->post('kode_barang'));
        $id_cabang = $this->session->userdata('id_cabang');

        if ($barcode !== '') {
            $this->db->where('barcode', $barcode);
            $this->db->where('id_cabang', $id_cabang);
            if ($id !== '')
                $this->db->where('id !=', $id);
            if ($this->db->get('barang')->num_rows() > 0) {
                echo json_encode(['status' => false, 'message' => 'Barcode sudah terdaftar pada barang lain!']);
                return;
            }
        }

        if ($kode_barang !== '') {
            $this->db->where('kode_barang', $kode_barang);
            $this->db->where('id_cabang', $id_cabang);
            if ($id !== '')
                $this->db->where('id !=', $id);
            if ($this->db->get('barang')->num_rows() > 0) {
                echo json_encode(['status' => false, 'message' => 'Kode Barang sudah terdaftar pada barang lain!']);
                return;
            }
        }

        $pattern = array(',', '_', '%');
        $replace = array('', '', '');

        $data = [
            'barcode' => $barcode,
            'kode_barang' => $kode_barang,
            'nama_barang' => $nama,
            'id_satuan' => $id_satuan,
            'id_kategori' => $this->input->post('id_kategori'),
            'harga_beli' => str_replace($pattern, $replace, $this->input->post('harga_beli')),
            'hpp' => str_replace($pattern, $replace, $this->input->post('hpp') ?: $this->input->post('harga_beli')),
            'harga_jual' => str_replace($pattern, $replace, $this->input->post('harga_jual')),
            'stok_limit' => $this->input->post('stok_limit'),
        ];

        $id_audit = $id;

        if ($id !== '') {
            $this->Barang_model->update($data, $id);

            $stok_detail = [
                'id_barang' => $id,
                'harga_beli' => str_replace($pattern, $replace, $this->input->post('harga_beli'))
            ];
            $this->Stok_detail_model->update_barang($stok_detail);

            set_swal('success', 'Data berhasil diperbarui');
        } else {
            $this->load->helper('sync');
            $new_id = generate_uuid();
            $data['id'] = $new_id;
            $data['uuid'] = $new_id;

            $this->Barang_model->insert($data);

            $stok_detail = [
                'id_barang' => $new_id,
                'no_batch' => '',
                'expired' => '0000-00-00',
                'qty' => 0,
                'harga_beli' => str_replace($pattern, $replace, $this->input->post('harga_beli'))
            ];
            $this->Stok_detail_model->insert($stok_detail);

            $id_audit = $new_id;
            set_swal('success', 'Data berhasil ditambahkan');
        }

        $this->Audit_model->log($id !== '' ? 'Edit Barang' : 'Tambah Barang', 'barang', $id_audit, ($id !== '' ? 'Mengubah' : 'Menambah') . ' data barang ' . $nama);

        if (ob_get_length())
            ob_clean();
        echo json_encode(['status' => true]);
    }

    public function ajax_delete($id)
    {
        if (!has_akses('barang', 'delete')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menghapus barang.']);
            return;
        }

        $cek = $this->Barang_model->detail($id)->row_array();
        $this->Stok_detail_model->delete_barang($id);

        // Kosongkan barcode dan kode_barang menjadi NULL agar bisa dipakai lagi
        // (MySQL mengizinkan multiple NULL pada kolom dengan UNIQUE constraint)
        $this->db->where('id', $id);
        $this->db->update('barang', [
            'barcode' => NULL,
            'kode_barang' => NULL
        ]);

        $this->Barang_model->delete($id);

        $this->Audit_model->log('Hapus Barang', 'barang', $id, 'Menghapus data barang ' . ($cek['nama_barang'] ?? '-'));

        if (ob_get_length())
            ob_clean();
        echo json_encode(['status' => true]);
    }
    public function download_template_barang()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'Barcode');
        $sheet->setCellValue('B1', 'Kode Barang');
        $sheet->setCellValue('C1', 'Nama Barang');
        $sheet->setCellValue('D1', 'Kategori');
        $sheet->setCellValue('E1', 'Satuan');
        $sheet->setCellValue('F1', 'Harga Beli');
        $sheet->setCellValue('G1', 'HPP');
        $sheet->setCellValue('H1', 'Harga Jual');
        $sheet->setCellValue('I1', 'Stok');

        // Example Data
        $sheet->setCellValue('A2', '8991234567890');
        $sheet->setCellValue('B2', 'BRG001');
        $sheet->setCellValue('C2', 'Produk Contoh A');
        $sheet->setCellValue('D2', 'Makanan');
        $sheet->setCellValue('E2', 'Pcs');
        $sheet->setCellValue('F2', '5000');
        $sheet->setCellValue('G2', '5000');
        $sheet->setCellValue('H2', '7500');
        $sheet->setCellValue('I2', '100');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="template_import_barang.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function download_template_konversi()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'Barcode Barang');
        $sheet->setCellValue('B1', 'Nama Satuan Alternatif');
        $sheet->setCellValue('C1', 'Isi Konversi');
        $sheet->setCellValue('D1', 'Harga Jual Satuan Ini');

        // Example Data
        $sheet->setCellValue('A2', '8991234567890');
        $sheet->setCellValue('B2', 'Box');
        $sheet->setCellValue('C2', '12');
        $sheet->setCellValue('D2', '85000');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="template_import_konversi.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function import_excel()
    {
        // Suppress warnings to avoid breaking JSON response
        error_reporting(0);
        // Prevent timeout for large files (14000+ rows)
        @set_time_limit(0);
        @ini_set('max_execution_time', 0);
        @ini_set('memory_limit', '512M');
        // Clear any previous output that might corrupt JSON
        if (ob_get_length())
            ob_clean();

        if (!has_akses('barang', 'add')) {
            echo json_encode(['status' => false, 'message' => 'Akses ditolak.']);
            return;
        }

        if (empty($_FILES['file_excel']['name'])) {
            echo json_encode(['status' => false, 'message' => 'File tidak ditemukan. Pastikan file dipilih.']);
            return;
        }

        if ($_FILES['file_excel']['error'] !== UPLOAD_ERR_OK) {
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE => 'File terlalu besar (melebihi upload_max_filesize di php.ini).',
                UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (melebihi MAX_FILE_SIZE di form).',
                UPLOAD_ERR_PARTIAL => 'File hanya terupload sebagian.',
                UPLOAD_ERR_NO_FILE => 'Tidak ada file yang diupload.',
                UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary tidak ditemukan di server.',
                UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk.',
                UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh ekstensi PHP.',
            ];
            $msg = $upload_errors[$_FILES['file_excel']['error']] ?? 'Error upload tidak diketahui (kode: ' . $_FILES['file_excel']['error'] . ')';
            echo json_encode(['status' => false, 'message' => $msg]);
            return;
        }

        $extension = strtolower(pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION));
        if ($extension === 'xlsx') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        } elseif ($extension === 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            echo json_encode(['status' => false, 'message' => 'Format file tidak didukung. Gunakan .xlsx atau .xls saja.']);
            return;
        }

        $this->load->helper('sync');
        $this->db->db_debug = FALSE;

        try {
            $reader->setReadDataOnly(TRUE);
            $spreadsheet = $reader->load($_FILES['file_excel']['tmp_name']);
            $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);

            if (empty($rows) || count($rows) < 2) {
                echo json_encode(['status' => false, 'message' => 'File Excel kosong atau hanya berisi header.']);
                return;
            }

            $id_cabang = $this->session->userdata('id_cabang');
            $success = 0;
            $skipped = 0;
            $errors = [];
            $opname_items = [];

            // Pre-load kategori dan satuan ke memory untuk mengurangi query DB
            $cache_kategori = [];
            $cache_satuan = [];
            $rows_kat = $this->db->get_where('kategori', ['id_cabang' => $id_cabang])->result();
            foreach ($rows_kat as $k)
                $cache_kategori[strtolower(trim($k->nama_kategori))] = $k->id;
            $rows_sat = $this->db->get_where('satuan', ['id_cabang' => $id_cabang])->result();
            foreach ($rows_sat as $s)
                $cache_satuan[strtolower(trim($s->nama_satuan))] = $s->id;

            // Loop mulai dari baris ke-2 (index 1), baris ke-1 adalah header
            for ($i = 1; $i < count($rows); $i++) {
                $row = $rows[$i];

                $nama_barang = trim($row[2] ?? '');
                if ($nama_barang === '') {
                    $skipped++;
                    continue;
                }

                // Bersihkan data dari format angka Indonesia (titik ribuan, koma desimal)
                $barcode = trim((string) ($row[0] ?? ''));
                $kode_barang = trim((string) ($row[1] ?? ''));
                $kategori_nm = trim((string) ($row[3] ?? 'Umum'));
                $satuan_nm = trim((string) ($row[4] ?? 'Pcs'));
                $harga_beli = (float) str_replace(['.', ','], ['', '.'], $row[5] ?? 0);
                $hpp_val = (float) str_replace(['.', ','], ['', '.'], $row[6] ?? 0);
                $harga_jual = (float) str_replace(['.', ','], ['', '.'], $row[7] ?? 0);
                $stok_excel = (float) str_replace(['.', ','], ['', '.'], $row[8] ?? 0);

                if ($kategori_nm === '')
                    $kategori_nm = 'Umum';
                if ($satuan_nm === '')
                    $satuan_nm = 'Pcs';

                // Cari atau buat Kategori (dari cache)
                $kat_key = strtolower($kategori_nm);
                if (!isset($cache_kategori[$kat_key])) {
                    $this->db->insert('kategori', ['nama_kategori' => $kategori_nm, 'id_cabang' => $id_cabang]);
                    $new_kat_id = $this->db->insert_id();
                    if (!$new_kat_id) {
                        $cek_kat = $this->db->get_where('kategori', ['nama_kategori' => $kategori_nm, 'id_cabang' => $id_cabang])->row();
                        $new_kat_id = $cek_kat ? $cek_kat->id : null;
                    }
                    if ($new_kat_id)
                        $cache_kategori[$kat_key] = $new_kat_id;
                }
                $id_kategori = $cache_kategori[$kat_key] ?? null;
                if (!$id_kategori) {
                    $errors[] = "Baris " . ($i + 1) . ": Gagal mendapatkan kategori '$kategori_nm'.";
                    continue;
                }

                // Cari atau buat Satuan (dari cache)
                $sat_key = strtolower($satuan_nm);
                if (!isset($cache_satuan[$sat_key])) {
                    $this->db->insert('satuan', ['nama_satuan' => $satuan_nm, 'id_cabang' => $id_cabang]);
                    $new_sat_id = $this->db->insert_id();
                    if (!$new_sat_id) {
                        $cek_sat = $this->db->get_where('satuan', ['nama_satuan' => $satuan_nm, 'id_cabang' => $id_cabang])->row();
                        $new_sat_id = $cek_sat ? $cek_sat->id : null;
                    }
                    if ($new_sat_id)
                        $cache_satuan[$sat_key] = $new_sat_id;
                }
                $id_satuan = $cache_satuan[$sat_key] ?? null;
                if (!$id_satuan) {
                    $errors[] = "Baris " . ($i + 1) . ": Gagal mendapatkan satuan '$satuan_nm'.";
                    continue;
                }

                $data_barang = [
                    'nama_barang' => $nama_barang,
                    'barcode' => $barcode,
                    'kode_barang' => $kode_barang,
                    'id_kategori' => $id_kategori,
                    'id_satuan' => $id_satuan,
                    'harga_beli' => $harga_beli,
                    'hpp' => $hpp_val ?: $harga_beli,
                    'harga_jual' => $harga_jual,
                    'stok_limit' => 5,
                ];

                // Cek apakah sudah ada (upsert)
                $existing = null;
                if ($barcode !== '') {
                    $existing = $this->db->get_where('barang', ['barcode' => $barcode, 'is_deleted' => 0, 'id_cabang' => $id_cabang])->row();
                }
                if (!$existing && $kode_barang !== '') {
                    $existing = $this->db->get_where('barang', ['kode_barang' => $kode_barang, 'is_deleted' => 0, 'id_cabang' => $id_cabang])->row();
                }

                if ($existing) {
                    // Update barang yang sudah ada
                    $this->db->where('id', $existing->id)->update('barang', array_merge($data_barang, ['sync_status' => 'pending']));
                    $stok_sistem = (float) ($this->db->select('SUM(qty) as stok_real')->get_where('stok_detail', ['id_barang' => $existing->id])->row()->stok_real ?? 0);
                    $id_barang = $existing->id;
                } else {
                    // Insert barang baru dengan UUID
                    $new_id = generate_uuid();
                    $data_barang['id'] = $new_id;
                    $data_barang['uuid'] = $new_id;
                    $data_barang['id_cabang'] = $id_cabang;
                    $data_barang['sync_status'] = 'pending';
                    $this->db->insert('barang', $data_barang);

                    $db_err = $this->db->error();
                    if (!empty($db_err['message'])) {
                        $errors[] = "Baris " . ($i + 1) . " ($nama_barang): " . $db_err['message'];
                        continue;
                    }
                    $stok_sistem = 0;
                    $id_barang = $new_id;
                }

                // Selalu catat ke stok_detail jika stok di Excel > 0
                if ($stok_excel > 0) {
                    // Insert langsung ke stok_detail via model (tanpa perlu opname untuk barang baru)
                    $this->Stok_detail_model->insert([
                        'id_barang' => $id_barang,
                        'no_batch' => 'IMPORT-ADJ',
                        'qty' => $stok_excel,
                        'harga_beli' => $hpp_val ?: $harga_beli,
                        'expired' => null
                    ]);

                    // Catat ke opname jika ada perubahan dari stok sistem
                    if ($stok_excel != $stok_sistem) {
                        $opname_items[] = [
                            'id_barang' => $id_barang,
                            'stok_sistem' => $stok_sistem,
                            'stok_fisik' => $stok_excel,
                            'selisih' => $stok_excel - $stok_sistem,
                            'hpp' => $hpp_val ?: $harga_beli
                        ];
                    }
                }


                $success++;
            }

            // Process stock opname jika ada perbedaan stok
            if (!empty($opname_items)) {
                $no_faktur = $this->Stok_opname_model->get_no_faktur();

                // Insert header opname via model (auto handle id, id_user, id_cabang)
                $id_opname = $this->Stok_opname_model->insert([
                    'no_faktur' => $no_faktur,
                    'tgl' => date('Y-m-d'),
                    'keterangan' => 'Import Stock Adjustment',
                    'sync_status' => 'pending'
                ]);

                foreach ($opname_items as $item) {
                    $selisih = (float) $item['selisih'];
                    $hpp = (float) $item['hpp'];

                    // Insert detail opname via model (auto handle id, uuid)
                    $this->Stok_opname_detail_model->insert([
                        'id_opname' => $id_opname,
                        'id_barang' => $item['id_barang'],
                        'stok_sistem' => $item['stok_sistem'],
                        'stok_fisik' => $item['stok_fisik'],
                        'selisih' => $selisih,
                        'harga_beli' => $hpp,
                        'hpp' => $hpp
                    ]);
                }
            }


            $msg = $success . ' data barang berhasil diimport.';
            if ($skipped > 0)
                $msg .= ' ' . $skipped . ' baris dilewati (nama kosong).';
            if (!empty($errors))
                $msg .= ' Gagal: ' . implode(' | ', array_slice($errors, 0, 3));

            $this->Audit_model->log('Import Barang', 'barang', 0, 'Import ' . $success . ' barang.');
            echo json_encode(['status' => true, 'message' => $msg]);

        } catch (\Throwable $e) {
            $msg = $e->getMessage();
            // Cek DB error juga
            $db_err = $this->db->error();
            if (!empty($db_err['message']))
                $msg .= ' | DB: ' . $db_err['message'];
            echo json_encode(['status' => false, 'message' => 'Error: ' . $msg]);
        }
    }

    private function get_or_create_kategori($name, $id_cabang)
    {
        $cek = $this->db->get_where('kategori', ['nama_kategori' => $name, 'id_cabang' => $id_cabang])->row();
        if ($cek)
            return $cek->id;

        // Coba insert dulu dengan ID integer (auto increment)
        $this->db->insert('kategori', ['nama_kategori' => $name, 'id_cabang' => $id_cabang]);
        $insert_id = $this->db->insert_id();
        if ($insert_id)
            return $insert_id;

        // Jika gagal (mungkin kolom ID bertipe UUID), cek kembali
        $cek = $this->db->get_where('kategori', ['nama_kategori' => $name, 'id_cabang' => $id_cabang])->row();
        return $cek ? $cek->id : null;
    }

    private function get_or_create_satuan($name, $id_cabang)
    {
        $cek = $this->db->get_where('satuan', ['nama_satuan' => $name, 'id_cabang' => $id_cabang])->row();
        if ($cek)
            return $cek->id;

        $this->db->insert('satuan', ['nama_satuan' => $name, 'id_cabang' => $id_cabang]);
        $insert_id = $this->db->insert_id();
        if ($insert_id)
            return $insert_id;

        $cek = $this->db->get_where('satuan', ['nama_satuan' => $name, 'id_cabang' => $id_cabang])->row();
        return $cek ? $cek->id : null;
    }



    public function import_konversi_excel()
    {
        if (!has_akses('barang', 'add')) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk menambah data.']);
            return;
        }

        if (!isset($_FILES['file_excel']['name'])) {
            echo json_encode(['status' => false, 'message' => 'File tidak ditemukan']);
            return;
        }

        $extension = pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION);
        if ($extension == 'xlsx') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        }

        try {
            $spreadsheet = $reader->load($_FILES['file_excel']['tmp_name']);
            $sheetData = $spreadsheet->getActiveSheet()->toArray();

            $success = 0;
            $failed = 0;

            // Start from second row (index 1)
            for ($i = 1; $i < count($sheetData); $i++) {
                $row = $sheetData[$i];
                if (empty($row[0]) || empty($row[1]))
                    continue; // Skip if Barcode or Nama Satuan is empty

                $barcode = $row[0];
                $nama_satuan = $row[1];
                $isi_konversi = floatval($row[2] ?? 1);
                $harga_jual = str_replace(['.', ','], '', $row[3] ?? 0);

                // Find the main product
                $barang = $this->db->get_where('barang', ['barcode' => $barcode, 'is_deleted' => 0])->row();
                if (!$barang) {
                    $failed++;
                    continue;
                }

                $data_konversi = [
                    'id_produk' => $barang->id,
                    'nama_satuan' => $nama_satuan,
                    'konversi' => $isi_konversi,
                    'harga_jual' => $harga_jual,
                ];

                // Check if this conversion already exists for this product
                $exist = $this->db->get_where('produk_satuan', [
                    'id_produk' => $barang->id,
                    'nama_satuan' => $nama_satuan
                ])->row();

                if ($exist) {
                    $this->Konversi_model->update($data_konversi, $exist->id);
                } else {
                    $this->Konversi_model->insert($data_konversi);
                }
                $success++;
            }

            $this->Audit_model->log('Import Konversi', 'produk_satuan', 0, 'Mengimport ' . $success . ' data konversi barang dari Excel');
            echo json_encode(['status' => true, 'message' => $success . ' data konversi berhasil diimport' . ($failed > 0 ? '. ' . $failed . ' barcode tidak ditemukan.' : '')]);

        } catch (\Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Gagal memproses file: ' . $e->getMessage()]);
        }
    }

    private function get_kategori_id($name)
    {
        $id_cabang = $this->session->userdata('id_cabang');
        $name = trim($name ?: '-');
        if ($name == '')
            $name = '-';

        $cek = $this->db->get_where('kategori', ['nama_kategori' => $name, 'id_cabang' => $id_cabang])->row();
        if ($cek)
            return $cek->id;

        $this->load->helper('sync');
        $uuid = generate_uuid();
        $data = ['id' => $uuid, 'nama_kategori' => $name, 'id_cabang' => $id_cabang];

        // Try insert with UUID
        $this->db->insert('kategori', $data);
        if ($this->db->affected_rows() > 0)
            return $uuid;

        // If failed (maybe PK is INT), try without ID
        unset($data['id']);
        if ($this->db->insert('kategori', $data)) {
            return $this->db->insert_id();
        }

        // Final fallback: fetch again in case of race condition or other success
        $cek = $this->db->get_where('kategori', ['nama_kategori' => $name, 'id_cabang' => $id_cabang])->row();
        return $cek ? $cek->id : 0;
    }

    private function get_satuan_id($name)
    {
        $id_cabang = $this->session->userdata('id_cabang');
        $name = trim($name ?: '-');
        if ($name == '')
            $name = '-';

        $cek = $this->db->get_where('satuan', ['nama_satuan' => $name, 'id_cabang' => $id_cabang])->row();
        if ($cek)
            return $cek->id;

        $this->load->helper('sync');
        $uuid = generate_uuid();
        $data = ['id' => $uuid, 'nama_satuan' => $name, 'id_cabang' => $id_cabang];

        // Try insert with UUID
        $this->db->insert('satuan', $data);
        if ($this->db->affected_rows() > 0)
            return $uuid;

        // If failed (maybe PK is INT), try without ID
        unset($data['id']);
        if ($this->db->insert('satuan', $data)) {
            return $this->db->insert_id();
        }

        // Final fallback
        $cek = $this->db->get_where('satuan', ['nama_satuan' => $name, 'id_cabang' => $id_cabang])->row();
        return $cek ? $cek->id : 0;
    }
}
