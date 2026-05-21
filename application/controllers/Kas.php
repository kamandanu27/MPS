<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kas extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Daftar_akun_model');
        $this->load->model('Kategori_akun_model');
        $this->load->model('Jurnal_model');
        $this->load->model('Barang_model');
        $this->load->model('Supplier_model');
        $this->load->model('Audit_model');
        $this->load->helper('tgl_indo');
        $this->load->helper('rupiah');
        $this->load->helper('alert'); // helper notifikasi swal
    }

    public function pengeluaran()
    {
        cek_akses('pengeluaran', 'view');
        $this->index('Pengeluaran');
    }

    public function pemasukan()
    {
        cek_akses('pemasukan', 'view');
        $this->index('Pemasukan');
    }

    public function mutasi()
    {
        cek_akses('mutasi', 'view');
        $this->index('Transfer');
    }

    public function index($mode = 'Pengeluaran')
    {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = $this->Pengaturan_model->get_data()->nama_toko;
        $data['mode_aktif'] = $mode; // Pengeluaran, Pemasukan, or Transfer
        
        // Get UUIDs for categories
        $this->db->group_start();
        $this->db->like('kategori_akun', 'Beban');
        $this->db->or_like('kategori_akun', 'Biaya');
        $this->db->or_like('kategori_akun', 'Expense');
        $this->db->group_end();
        $list_kat_beban = $this->db->get('kategori_akun')->result();
        $ids_beban = array_column($list_kat_beban, 'id');
        if (empty($ids_beban)) $ids_beban = ['NON_EXISTENT'];

        $kat_pendapatan = $this->db->like('kategori_akun', 'Pendapatan')->get('kategori_akun')->row();
        $id_kat_pendapatan = $kat_pendapatan ? $kat_pendapatan->id : 'NON_EXISTENT';

        $kat_aktiva = $this->db->group_start()
            ->like('kategori_akun', 'Aktiva Lancar')
            ->or_like('kategori_akun', 'Kas')
            ->or_like('kategori_akun', 'Asset')
            ->group_end()
            ->get('kategori_akun')->row();
        $id_kat_aktiva = $kat_aktiva ? $kat_aktiva->id : 'NON_EXISTENT';

        $id_piutang = $this->Daftar_akun_model->get_id_by_nomor('1003');
        $id_persediaan = $this->Daftar_akun_model->get_id_by_nomor('1004');

        // Pass Kas and Bank UUIDs for JS auto-toggle
        $data['id_kas'] = $this->Daftar_akun_model->get_id_by_nomor('1001');
        $data['id_bank'] = $this->Daftar_akun_model->get_id_by_nomor('1002');

        // List Akun Beban
        $this->db->where_in('daftar_akun.id_kategori_akun', $ids_beban);
        $data['list_akun_beban'] = $this->Daftar_akun_model->tabel()->result();
        
        // Fallback: Jika kosong, ambil semua akun yang nomor akunya dimulai 5 atau 6 atau 7
        if (empty($data['list_akun_beban'])) {
            $data['list_akun_beban'] = $this->Daftar_akun_model->tabel("daftar_akun.nomor_akun LIKE '5%' OR daftar_akun.nomor_akun LIKE '6%' OR daftar_akun.nomor_akun LIKE '7%'")->result();
        }

        // List Akun Pendapatan
        $data['list_akun_pendapatan'] = $this->Daftar_akun_model->tabel("daftar_akun.id_kategori_akun = '$id_kat_pendapatan'")->result();
        if (empty($data['list_akun_pendapatan'])) {
            $data['list_akun_pendapatan'] = $this->Daftar_akun_model->tabel("daftar_akun.nomor_akun LIKE '4%'")->result();
        }

        // List Akun Kas dan Bank
        $data['list_kas_bank'] = $this->Daftar_akun_model->tabel("(daftar_akun.id_kategori_akun = '$id_kat_aktiva' OR daftar_akun.nama_akun LIKE '%Kas%' OR daftar_akun.nama_akun LIKE '%Bank%') AND daftar_akun.id NOT IN ('$id_piutang','$id_persediaan')")->result();
        
        $this->load->view('kas/index', $data);
    }

    public function ajax_list()
    {
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $mode = $this->input->post('mode'); // Pengeluaran, Pemasukan, or Transfer

        $perm_name = ($mode == 'Transfer') ? 'mutasi' : strtolower($mode);

        // Sanitasi mode untuk dipakai di query
        $mode_safe = $this->db->escape($mode);

        // Bangun WHERE klausa tanggal
        $where_tgl = '';
        if ($tgl_awal && $tgl_akhir) {
            $tgl_awal_db  = $this->db->escape(tgl_db($tgl_awal));
            $tgl_akhir_db = $this->db->escape(tgl_db($tgl_akhir));
            $where_tgl = "AND (j1.tgl BETWEEN $tgl_awal_db AND $tgl_akhir_db)";
        }

        // =========================================================
        // FIX: Gunakan escape untuk keamanan dan kecocokan data
        // =========================================================
        $id_cabang = $this->session->userdata('id_cabang');
        
        $sql = "
            SELECT
                j1.id, j1.no_faktur, j1.tgl, j1.memo, j1.debit, j1.kredit,
                da_utama.nama_akun AS nama_akun_utama,
                MAX(da_lawan.nama_akun) AS nama_akun_lawan
            FROM jurnal j1
            JOIN daftar_akun da_utama ON j1.id_akun = da_utama.id
            LEFT JOIN jurnal j2 ON j2.no_faktur = j1.no_faktur 
                AND j2.id != j1.id 
                AND (j2.mode = '' OR j2.mode IS NULL)
            LEFT JOIN daftar_akun da_lawan ON j2.id_akun = da_lawan.id
            WHERE j1.mode = " . $this->db->escape($mode) . "
            AND (j1.is_deleted = 0 OR j1.is_deleted IS NULL)
            AND (j1.id_cabang = " . $this->db->escape($id_cabang) . " OR j1.id_cabang IS NULL OR j1.id_cabang = '')
            $where_tgl
            GROUP BY j1.id, j1.no_faktur, j1.tgl, j1.memo, j1.debit, j1.kredit, da_utama.nama_akun
            ORDER BY j1.id DESC
        ";

        $list = $this->db->query($sql)->result();
        $data = [];
        $no   = 0;

        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars(date_indo($k->tgl));
            $row[] = htmlspecialchars($k->no_faktur);
            $row[] = htmlspecialchars($k->memo);

            // Tampilkan nama akun LAWAN agar informatif:
            // - Pengeluaran → nama Beban/Biaya
            // - Pemasukan   → nama Pendapatan
            // - Transfer    → nama Kas/Bank tujuan
            $nama_tampil = $k->nama_akun_lawan ?: $k->nama_akun_utama;
            $row[] = '<span class="badge badge-secondary">' . htmlspecialchars($k->nama_akun_utama) . '</span>'
                   . ' <i class="fas fa-arrow-right fa-xs text-muted mx-1"></i> '
                   . htmlspecialchars($nama_tampil);

            // Tampilkan jumlah
            if (strtolower(trim($mode)) == 'pemasukan') {
                $row[] = '<strong>Rp ' . htmlspecialchars(rupiah($k->debit)) . '</strong>';
            } else {
                $row[] = '<strong>Rp ' . htmlspecialchars(rupiah($k->kredit)) . '</strong>';
            }

            $btn_edit = has_akses($perm_name, 'edit')
                ? '<button class="btn btn-warning btn-sm btn-icon-xs" title="Edit" onclick="editkas(\'' . $k->id . '\', \'' . $mode . '\')"><i class="fas fa-edit fa-sm"></i></button>'
                : '';

            $btn_delete = has_akses($perm_name, 'delete')
                ? '<button class="btn btn-danger btn-sm btn-icon-xs" title="Hapus" onclick="deleteKas(\'' . $k->id . '\')"><i class="fas fa-trash-alt fa-sm"></i></button>'
                : '';

            $row[] = $btn_edit . ' ' . $btn_delete;

            $data[] = $row;
        }

        if (ob_get_length()) ob_clean();
        echo json_encode([
            'recordsTotal'    => count($data),
            'recordsFiltered' => count($data),
            'data'            => $data,
        ]);
    }

    public function total_kas()
    {
        $tgl_awal  = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $mode      = $this->input->post('mode');
        
        $id_cabang = $this->session->userdata('id_cabang');
        $where = "jurnal.mode = " . $this->db->escape($mode) . " 
                  AND (jurnal.is_deleted = 0 OR jurnal.is_deleted IS NULL) 
                  AND (jurnal.id_cabang = " . $this->db->escape($id_cabang) . " OR jurnal.id_cabang IS NULL OR jurnal.id_cabang = '')";

        if ($tgl_awal && $tgl_awal != 'null') {
            $where .= ' AND (jurnal.tgl >= ' . $this->db->escape(tgl_db($tgl_awal)) . ')';
        }
        if ($tgl_akhir && $tgl_akhir != 'null') {
            $where .= ' AND (jurnal.tgl <= ' . $this->db->escape(tgl_db($tgl_akhir)) . ')';
        }

        if (strtolower(trim($mode)) == 'pemasukan') {
            $this->db->select('SUM(debit) as total');
        } else {
            $this->db->select('SUM(kredit) as total');
        }
        
        $this->db->from('jurnal');
        $this->db->where($where);
        $res = $this->db->get()->row_array();
        
        $total = $res['total'] ?? 0;
        $label = ($mode == 'Pemasukan') ? 'Total Masuk' : (($mode == 'Transfer') ? 'Total Mutasi' : 'Total Keluar');
        
        echo '
            <h4>' . $label . '</h4>
            <input type="text" class="form-control text-right" value="Rp. ' . rupiah($total) . '" style="font-size: 25px; background-color:rgba(252, 249, 97, 1); color: black;" readonly>
        ';
    }

    public function ajax_edit($id)
    {
        $primary = $this->Jurnal_model->tabel('jurnal.id = ' . $id)->row_array();
        if (!$primary) {
            echo json_encode(['status' => false]);
            return;
        }

        // Cari pasangannya (jurnal balik) berdasarkan no_faktur
        $all = $this->Jurnal_model->tabel('jurnal.no_faktur = "' . $primary['no_faktur'] . '"')->result_array();
        
        // Kembalikan semua baris jurnal untuk faktur ini
        echo json_encode([
            'status'  => true,
            'primary' => $primary,
            'all'     => $all
        ]);
    }

    public function savepengeluaran()
    {
        // cek_shift_buka(); // Removed shift system
        $id_jurnal = $this->input->post('id_jurnal');
        $no_faktur = $this->input->post('no_faktur_label'); // No faktur lama jika edit

        if ($id_jurnal !== '') {
            cek_akses('pengeluaran', 'edit');
            // Edit Mode: Hapus dulu jurnal lama kmd insert baru agar rapi
            $data_lama = $this->Jurnal_model->tabel('jurnal.id = ' . $id_jurnal)->row_array();
            if ($data_lama) {
                $this->Jurnal_model->delete_jurnal($data_lama['no_faktur']);
                $no_faktur = $data_lama['no_faktur'];
            }
        }

        if (!$no_faktur) {
            cek_akses('pengeluaran', 'add');
            $no_faktur = $this->Jurnal_model->get_no_faktur_pengeluaran();
        }

        $jumlah = str_replace('.', '', $this->input->post('jumlah'));
        
        // Pengecekan Saldo Kas/Bank
        $id_akun_asal   = $this->input->post('asal');
        $saldo_saat_ini = $this->Daftar_akun_model->get_saldo($id_akun_asal);
        if ($saldo_saat_ini < (float)$jumlah) {
            $akun      = $this->Daftar_akun_model->detail($id_akun_asal)->row();
            $nama_akun = $akun ? $akun->nama_akun : 'Akun';
            echo json_encode([
                'status'  => false,
                'message' => 'Saldo ' . $nama_akun . ' tidak mencukupi. Saldo saat ini: Rp. ' . rupiah($saldo_saat_ini)
            ]);
            return;
        }
        
        // Debit (Beban/Biaya) — baris lawan, mode kosong agar tidak double tampil di list
        $data_debit = [
            'no_faktur' => $no_faktur,
            'tgl'       => tgl_db($this->input->post('tgl')),
            'debit'     => $jumlah,
            'id_akun'   => $this->input->post('jenis'),
            'metode'    => 'Tunai',
            'memo'      => $this->input->post('memo'),
            'mode'      => '',
            'reff'      => 'Pengeluaran Kas #' . $no_faktur,
        ];
        $this->Jurnal_model->insert($data_debit);

        // Kredit (Kas/Bank) — baris utama, mode='Pengeluaran' agar tampil di list
        $data_kredit = [
            'no_faktur' => $no_faktur,
            'tgl'       => tgl_db($this->input->post('tgl')),
            'kredit'    => $jumlah,
            'memo'      => $this->input->post('memo'),
            'id_akun'   => $this->input->post('asal'),
            'mode'      => 'Pengeluaran',
            'metode'    => 'Tunai',
            'reff'      => 'Pengeluaran Kas #' . $no_faktur,
        ];
        $this->Jurnal_model->insert($data_kredit);
        
        $action = ($id_jurnal !== '') ? 'Update' : 'Tambah';
        $this->Audit_model->log($action . ' Pengeluaran', 'jurnal', 0, $action . ' Pengeluaran ' . $no_faktur . ' senilai Rp. ' . rupiah($jumlah));
        
        echo json_encode(['status' => true]);
    }

    public function savepemasukan()
    {
        // cek_shift_buka(); // Removed shift system
        $id_jurnal_pm = $this->input->post('id_jurnal_pm');
        $no_faktur    = '';

        if ($id_jurnal_pm !== '') {
            cek_akses('pemasukan', 'edit');
            $data_lama = $this->Jurnal_model->tabel('jurnal.id = ' . $id_jurnal_pm)->row_array();
            if ($data_lama) {
                $this->Jurnal_model->delete_jurnal($data_lama['no_faktur']);
                $no_faktur = $data_lama['no_faktur'];
            }
        }

        if (!$no_faktur) {
            cek_akses('pemasukan', 'add');
            $no_faktur = $this->Jurnal_model->get_no_faktur_pemasukan();
        }

        $jumlah_pm = str_replace('.', '', $this->input->post('jumlah_pm'));
        
        // Debit (Kas/Bank) — baris utama, mode='Pemasukan'
        $data_debit = [
            'no_faktur' => $no_faktur,
            'tgl'       => tgl_db($this->input->post('tgl_pm')),
            'debit'     => $jumlah_pm,
            'id_akun'   => $this->input->post('tujuan_pm'),
            'mode'      => 'Pemasukan',
            'metode'    => 'Tunai',
            'memo'      => $this->input->post('memo_pm'),
            'reff'      => 'Pemasukan Kas #' . $no_faktur,
        ];
        $this->Jurnal_model->insert($data_debit);

        // Kredit (Pendapatan) — baris lawan, mode kosong
        $data_kredit = [
            'no_faktur' => $no_faktur,
            'tgl'       => tgl_db($this->input->post('tgl_pm')),
            'kredit'    => $jumlah_pm,
            'id_akun'   => $this->input->post('jenis_pm'),
            'mode'      => '',
            'metode'    => 'Tunai',
            'memo'      => $this->input->post('memo_pm'),
            'reff'      => 'Pemasukan Kas #' . $no_faktur,
        ];
        $this->Jurnal_model->insert($data_kredit);
        
        $action = ($id_jurnal_pm !== '') ? 'Update' : 'Tambah';
        $this->Audit_model->log($action . ' Pemasukan', 'jurnal', 0, $action . ' Pemasukan ' . $no_faktur . ' senilai Rp. ' . rupiah($jumlah_pm));
        
        echo json_encode(['status' => true]);
    }

    public function savetransfer()
    {
        // cek_shift_buka(); // Removed shift system
        $id_jurnal_tf = $this->input->post('id_jurnal_tf');
        $no_faktur    = '';

        if ($id_jurnal_tf !== '') {
            cek_akses('mutasi', 'edit');
            $data_lama = $this->Jurnal_model->tabel('jurnal.id = ' . $id_jurnal_tf)->row_array();
            if ($data_lama) {
                $this->Jurnal_model->delete_jurnal($data_lama['no_faktur']);
                $no_faktur = $data_lama['no_faktur'];
            }
        }

        if (!$no_faktur) {
            cek_akses('mutasi', 'add');
            $no_faktur = $this->Jurnal_model->get_no_faktur_transfer();
        }

        $jumlah_tf = str_replace('.', '', $this->input->post('jumlah_tf'));

        // Pengecekan Saldo Akun Asal
        $id_akun_asal   = $this->input->post('asal_tf');
        $saldo_saat_ini = $this->Daftar_akun_model->get_saldo($id_akun_asal);
        if ($saldo_saat_ini < (float)$jumlah_tf) {
            $akun      = $this->Daftar_akun_model->detail($id_akun_asal)->row();
            $nama_akun = $akun ? $akun->nama_akun : 'Akun';
            echo json_encode([
                'status'  => false,
                'message' => 'Saldo ' . $nama_akun . ' tidak mencukupi untuk melakukan mutasi. Saldo saat ini: Rp. ' . rupiah($saldo_saat_ini)
            ]);
            return;
        }

        // Debit (Tujuan: Kas/Bank) — baris lawan, mode kosong
        $data_debit = [
            'no_faktur' => $no_faktur,
            'tgl'       => tgl_db($this->input->post('tgl_tf')),
            'debit'     => $jumlah_tf,
            'id_akun'   => $this->input->post('tujuan_tf'),
            'metode'    => 'Tunai',
            'memo'      => $this->input->post('memo_tf'),
            'mode'      => '',
            'reff'      => 'Terima Mutasi #' . $no_faktur,
        ];
        $this->Jurnal_model->insert($data_debit);

        // Kredit (Asal: Kas/Bank) — baris utama, mode='Transfer'
        $data_kredit = [
            'no_faktur' => $no_faktur,
            'tgl'       => tgl_db($this->input->post('tgl_tf')),
            'kredit'    => $jumlah_tf,
            'memo'      => $this->input->post('memo_tf'),
            'id_akun'   => $this->input->post('asal_tf'),
            'mode'      => 'Transfer',
            'metode'    => 'Tunai',
            'reff'      => 'Mutasi Kas #' . $no_faktur,
        ];
        $this->Jurnal_model->insert($data_kredit);
        
        $action = ($id_jurnal_tf !== '') ? 'Update' : 'Tambah';
        $this->Audit_model->log($action . ' Mutasi', 'jurnal', 0, $action . ' Mutasi ' . $no_faktur . ' senilai Rp. ' . rupiah($jumlah_tf));
        
        echo json_encode(['status' => true]);
    }

    public function delete($id)
    {
        // cek_shift_buka(); // Removed shift system
        $data      = $this->Jurnal_model->tabel('jurnal.id = ' . $id)->row_array();
        $no_faktur = $data['no_faktur'];
        $this->Jurnal_model->delete_jurnal($no_faktur);
        $this->Audit_model->log('Hapus Transaksi Kas', 'jurnal', $id, 'Menghapus transaksi ' . $no_faktur);
        echo json_encode(['status' => true]);
    }

}
