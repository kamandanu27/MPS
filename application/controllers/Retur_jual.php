<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Retur_jual extends CI_Controller {

    public function __construct() {
        parent::__construct();

        cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Retur_jual_model');
        $this->load->model('Stok_detail_model');
        $this->load->model('Barang_model');
        $this->load->model('Pelanggan_model');
        $this->load->model('Retur_jual_detail_model');
        $this->load->model('Audit_model');
        $this->load->model('Daftar_akun_model');
        $this->load->helper('tgl_indo');
		$this->load->helper('rupiah');
        $this->load->helper('alert'); // helper notifikasi swal
    }

    public function index() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = "Retur Penjualan";
        $data['js'] = "retur_jual.js";
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('retur_jual/index', $data);
        $this->load->view('layouts/footer', $data);
    }

    public function add() {
        $pengaturan = $this->Pengaturan_model->get_data();
        $data = [
            'pengaturan' => $pengaturan,
            'judul' => "POS Retur Penjualan",
            'list_pelanggan'  => $this->Pelanggan_model->tabel()->result(),
            'js' => "retur_jual.js"
        ];
        // Load direct, view handles its own header/footer logic or layout
        $this->load->view('retur_jual/add', $data);
    }

    public function ajax_get_satuan_item($id)
    {
        $barang = $this->Barang_model->detail($id)->row();
        if(!$barang){
            echo json_encode([]);
            return;
        }

        $res = [];
        $res[] = [
            'nama' => $barang->nama_satuan,
            'konversi' => 1,
            'harga_jual' => $barang->harga_jual,
            'is_base' => true
        ];

        $alternatif = $this->db->get_where('produk_satuan', ['id_produk' => $id])->result();
        foreach ($alternatif as $alt) {
            $res[] = [
                'nama' => $alt->nama_satuan,
                'konversi' => $alt->konversi,
                'harga_jual' => $barang->harga_jual * $alt->konversi,
                'is_base' => false
            ];
        }
        echo json_encode($res);
    }

    public function ajax_list() {
        $tgl_awal   = $this->input->post('tgl_awal');
        $tgl_akhir  = $this->input->post('tgl_akhir');
        
        // Convert dd/mm/yyyy to yyyy-mm-dd
        if (strpos($tgl_awal, '/') !== false) $tgl_awal = implode("-", array_reverse(explode("/", $tgl_awal)));
        if (strpos($tgl_akhir, '/') !== false) $tgl_akhir = implode("-", array_reverse(explode("/", $tgl_akhir)));

        $metode     = $this->input->post('metode');

        if($metode == 'Semua' || empty($metode)){
            $q_metode = '';
        }else{
            $q_metode = ' and jurnal.metode = "'.$metode.'"';
        }

        $list = $this->Retur_jual_model->tabel('jurnal.tgl between "'.$tgl_awal.'" and "'.$tgl_akhir.'" and jurnal.mode = "Retur Jual" and jurnal.debit > 0 '.$q_metode.'')->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars(date_indo($k->tgl));
            $row[] = htmlspecialchars($k->no_faktur);
            $row[] = htmlspecialchars(rupiah($k->debit));
            $row[] = htmlspecialchars($k->metode);
            $row[] = htmlspecialchars($k->nama_pelanggan ?: 'Umum');
            $row[] = '
                <div class="btn-group">
                    <button class="btn btn-primary btn-xs mr-1" title="Lihat Detail" onclick="detailretur_jual(\'' . $k->id . '\')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                ';

            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Retur_jual_model->tabel('jurnal.mode = "Retur Jual"')->num_rows(),
            "recordsFiltered" => count($list),
            "data" => $data,
        ]);
    }

    public function ajax_categories()
    {
        $this->db->select('*');
        $this->db->from('kategori');
        $this->db->order_by('nama_kategori', 'ASC');
        $res = $this->db->get()->result();
        echo json_encode($res);
    }

    public function ajax_products_pos()
    {
        $id_cat = $this->input->get('cat');
        $stok_query = $this->Barang_model->get_stok_query('barang.id');
        $this->db->select('barang.*, kategori.id as id_kat, kategori.nama_kategori, satuan.nama_satuan, ' . $stok_query . ' as stok');
        $this->db->from('barang');
        $this->db->join('kategori', 'barang.id_kategori = kategori.id');
        $this->db->join('satuan', 'barang.id_satuan = satuan.id');
        if($id_cat && $id_cat != 'all') {
            $this->db->where('barang.id_kategori', $id_cat);
        }
        $this->db->order_by('barang.nama_barang', 'ASC');
        $list = $this->db->get()->result();
        echo json_encode($list);
    }

    public function ajax_barang() {
        $list = $this->Barang_model->tabel()->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $stok = $k->stok_real ?? 0;

            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars($k->barcode);
            $row[] = htmlspecialchars($k->nama_barang);
            $row[] = htmlspecialchars($k->nama_kategori);
            $row[] = htmlspecialchars($k->nama_satuan);
            $row[] = htmlspecialchars(rupiah($k->harga_jual));
            $row[] = htmlspecialchars($stok);
            $row[] = '
                <button type="button" class="btn btn-success btn-sm btn-icon-xs" title="Pilih" onclick="pilihBarangFromRow(\'' . $k->id . '\', \'' . htmlspecialchars($k->barcode) . '\', \'' . htmlspecialchars($k->nama_barang) . '\', \'' . htmlspecialchars($k->nama_kategori) . '\', \'' . htmlspecialchars($k->nama_satuan) . '\', ' . $k->harga_jual . ', ' . $stok . ')">
                    <i class="fas fa-check fa-sm"></i> Pilih
                </button>
                ';

            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Barang_model->tabel()->num_rows(),
            "recordsFiltered" => count($list),
            "data" => $data,
        ]);
    }

    public function ajax_detail() {
        $list = $this->Retur_jual_detail_model->tabel("retur_jual_detail.id_retur_jual = '0'")->result();
        echo json_encode(['data' => $list]);
    }

    public function ajax_edit($id) {
        echo json_encode($this->Retur_jual_model->detail($id)->row_array());
    }

    public function addcart() {
        // error_log(print_r($_POST, true));
        if (!$this->input->post('id_barang')) {
            echo json_encode(['status' => false, 'message' => 'Barang Wajib Dipilih']);
            return;
        }

        $id_barang = $this->input->post('id_barang');
        $cek = $this->Retur_jual_detail_model->tabel("retur_jual_detail.id_barang = '$id_barang' and retur_jual_detail.id_retur_jual = '0'")->row_array();

        $pattern = array(',','_','%','Rp','.');
        $harga_input = str_replace($pattern, '', $this->input->post('harga_jual'));

        if($cek == null){
            $data = [
                'id_retur_jual' => '0',
                'id_barang' => $id_barang,
                'satuan' => $this->input->post('satuan'),
                'konversi' => 1,
                'qty' => (int)$this->input->post('qty'),
                'harga' => $harga_input,
                'expired' => null,
                'no_batch' => ''
            ];
            $this->Retur_jual_detail_model->insert($data);

            echo json_encode(['status' => true]);
        }else{
            $qty_lama = $cek['qty'] ?? 0;
            $data = [
                'qty' => (int)$qty_lama + (int)$this->input->post('qty'),
                'harga' => $harga_input,
            ];
            $this->Retur_jual_detail_model->update($data, $cek['id']);
            echo json_encode(['status' => true]);
        }
    }

    public function update_cart_item() {
        $id = $this->input->post('id');
        $field = $this->input->post('field');
        $value = $this->input->post('value');

        if (!$id || !$field) {
            echo json_encode(['status' => false]);
            return;
        }

        $data = [
            $field => $value
        ];
        $this->db->where('id', $id);
        $this->db->update('retur_jual_detail', $data);
        echo json_encode(['status' => true]);
    }

    public function editcart() {
        if (!$this->input->post('id_modal')) {
            echo json_encode(['status' => false, 'message' => 'Barang Wajib Dipilih']);
            return;
        }

        $pattern = array(',','_','%','Rp','.');
        $harga_input = str_replace($pattern, '', $this->input->post('harga_jual_modal'));

        $data = [
            'id' => $this->input->post('id_modal'),
            'harga' => $harga_input,
            'qty' => $this->input->post('qty_modal')
        ];
        $this->Retur_jual_detail_model->update($data, $this->input->post('id_modal'));

        echo json_encode(['status' => true]);
    }

    public function show($id){
        $retur_jual = $this->Retur_jual_model->tabel('jurnal.id = "'.$id.'"')->row_array();
        if (!$retur_jual) {
            echo "Data tidak ditemukan";
            return;
        }

        echo '
            <div class="modal-header bg-gradient-danger text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-undo-alt mr-2"></i> Detail Retur Penjualan</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 pb-3 border-bottom">
                    <div class="col-md-6 border-right">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td width="35%" class="text-muted small text-uppercase font-weight-bold">No. Faktur</td><td width="65%">: <span class="text-danger font-weight-bold">'.$retur_jual['no_faktur'].'</span></td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Tanggal</td><td>: '.date_indo($retur_jual['tgl']).'</td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Metode</td><td>: <span class="badge badge-danger">'.$retur_jual['metode'].'</span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6 pl-md-4">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td width="35%" class="text-muted small text-uppercase font-weight-bold">Konsumen</td><td width="65%">: '.($retur_jual['nama_pelanggan'] ?: '-').'</td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Memo</td><td>: '.($retur_jual['memo'] ?: '-').'</td></tr>
                        </table>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tabelShowItems" class="table table-bordered table-striped mt-3" style="width:100%">
                        <thead class="bg-light small text-uppercase text-muted">
                            <tr>
                                <th class="py-2">Nama Barang</th>
                                <th class="py-2 text-right">Harga</th>
                                <th class="py-2 text-center" width="10%">Qty</th>
                                <th class="py-2" width="12%">Satuan</th>
                                <th class="py-2 text-right">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody>';
        $grand_total = 0;
        $list = $this->Retur_jual_detail_model->tabel('retur_jual_detail.id_retur_jual = "'.$id.'"')->result();
        foreach ($list as $k){
            $subtotal = $k->harga * $k->qty;
            echo '
                            <tr>
                                <td class="font-weight-bold">'.$k->nama_barang.'</td>
                                <td class="text-right">'.rupiah($k->harga).'</td>
                                <td class="text-center">'.$k->qty.'</td>
                                <td>'.$k->satuan.'</td>
                                <td class="text-right font-weight-bold">'.rupiah($subtotal).'</td>
                            </tr>';
            $grand_total += $subtotal;
        }
        echo '
                        </tbody>
                        <tfoot class="bg-light border-top-0">
                            <tr class="bg-danger text-white shadow-sm">
                                <th colspan="4" class="text-right text-uppercase font-weight-bold py-3" style="font-size: 1.1rem">Total Retur</th>
                                <th class="text-right font-weight-bold py-3" style="font-size: 1.1rem">'.rupiah($grand_total).'</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-4 p-3 bg-light rounded border border-dashed text-center">
                    <p class="mb-0 small text-muted font-italic">
                        <i class="fas fa-info-circle mr-1"></i> Data di atas adalah riwayat pengembalian barang dari pelanggan yang telah dikurangi dari stok sistem.
                    </p>
                </div>
            </div>
            <div class="modal-footer bg-white border-0">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
            <script>
                if ( ! $.fn.DataTable.isDataTable( "#tabelShowItems" ) ) {
                    $("#tabelShowItems").DataTable({
                        "paging": false, "lengthChange": false, "searching": false,
                        "ordering": false, "info": false, "responsive": true, "autoWidth": false
                    });
                }
            </script>
        ';
    }

    public function ajax_delete_barang($id) {
        $this->Retur_jual_detail_model->delete_barang($id);
        echo json_encode(['status' => true]);
    }

    public function ajax_delete_retur_jual($id) {
        $cek = $this->Retur_jual_model->tabel('jurnal.id = "'.$id.'"')->row_array();
        if($cek !== null){
            // To undo a return, we would technically reverse the GL entries and decrease stock again.
            // But usually deleting a transaction just removes it (not accounting standard compliant to delete journals).
            // For now, we follow Retur Beli logic.
            $this->Retur_jual_model->delete($id);
            $this->Retur_jual_model->delete_jurnal($cek['no_faktur']);
            
            $this->Audit_model->log('Hapus Retur Penjualan', 'jurnal', $id, 'Menghapus data retur penjualan (No Faktur: ' . $cek['no_faktur'] . ')');
            
            echo json_encode(['status' => true]);
        }else{
            echo json_encode(['status' => false]);
        }
    }

    public function total_retur_jual()
    {
        $tgl_awal   = $this->input->post('tgl_awal');
        $tgl_akhir  = $this->input->post('tgl_akhir');
        
        // Convert dd/mm/yyyy to yyyy-mm-dd
        if (strpos($tgl_awal, '/') !== false) $tgl_awal = implode("-", array_reverse(explode("/", $tgl_awal)));
        if (strpos($tgl_akhir, '/') !== false) $tgl_akhir = implode("-", array_reverse(explode("/", $tgl_akhir)));

        $metode     = $this->input->post('metode');

        if($metode == 'Semua' || empty($metode)){
            $q_metode = '';
        }else{
            $q_metode = ' and jurnal.metode = "'.$metode.'"';
        }

        $retur = $this->Retur_jual_model->sum('jurnal.tgl between "'.$tgl_awal.'" and "'.$tgl_akhir.'" and jurnal.mode = "Retur Jual" '.$q_metode.'')->row_array();
        $total = $retur['total'] ? rupiah($retur['total']) : 0;
        
        echo '
            <div class="info-box bg-gradient-danger shadow-sm">
                <span class="info-box-icon"><i class="fas fa-undo-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-uppercase font-weight-bold">Total Nilai Retur</span>
                    <span class="info-box-number" style="font-size: 2rem;">Rp. '.$total.'</span>
                </div>
            </div>
        ';
    }

    public function ajax_total_cart()
    {
        $retur = $this->Retur_jual_detail_model->sum("retur_jual_detail.id_retur_jual = '0'")->row_array();
        echo json_encode(['total' => $retur['total'] ?: 0, 'rupiah' => rupiah($retur['total'] ?: 0)]);
    }

    public function total_barang()
    {
        $retur = $this->Retur_jual_detail_model->sum("retur_jual_detail.id_retur_jual = '0'")->row_array();
        $total = $retur['total'] ?: 0;
        echo '
            <input type="text" class="form-control text-right font-weight-bold text-danger" id="grandtotal_rp" value="Rp. '.rupiah($total).'" style="font-size: 25px; background-color: #fff;" readonly>
            <input type="hidden" id="totalGrandKasir" name="totalGrandKasir" value="'.$total.'">
        ';
    }

    public function nofaktur(){
        $no_faktur = $this->Retur_jual_model->get_no_faktur();
        echo '<input title="Faktur" class="form-control" type="text" id="no_faktur" name="no_faktur" value="'.$no_faktur.'" readonly>';
    }

    public function save_retur() {
        // cek_shift_buka(); // Removed shift system
        $metode = $this->input->post('metode');
        $id_pelanggan = $this->input->post('id_pelanggan');
        $tgl = $this->input->post('tgl');
        
        // Format Tgl from dd/mm/yyyy
        if (strpos($tgl, '/') !== false) $tgl = implode("-", array_reverse(explode("/", $tgl)));
        $no_faktur = $this->input->post('no_faktur');

        if ($metode == 'Tempo' && empty($id_pelanggan)) {
            echo json_encode(['status' => false, 'message' => 'Konsumen wajib dipilih untuk Retur Tempo (Kredit)']);
            return;
        }

        $retur = $this->Retur_jual_detail_model->sum("retur_jual_detail.id_retur_jual = '0'")->row_array();
        $total_retur = $retur['total'] ?: 0;
        
        // Get Total HPP inside the cart
        $hpp_data = $this->Retur_jual_detail_model->sumhpp("retur_jual_detail.id_retur_jual = '0'")->row_array();
        $total_hpp = $hpp_data['total'] ?: 0;

        if ($total_retur == 0) {
            echo json_encode(['status' => false, 'message' => 'Keranjang kosong']);
            return;
        }

        // Load Account UUIDs (fallback to old integer IDs if not found to prevent crash)
        $id_retur_jual = $this->Daftar_akun_model->get_id_by_nomor('4002') ?: 10;
        $id_piutang = $this->Daftar_akun_model->get_id_by_nomor('1003') ?: 4;
        $id_kas = $this->Daftar_akun_model->get_id_by_nomor('1001') ?: 2;
        $id_persediaan = $this->Daftar_akun_model->get_id_by_nomor('1004') ?: 5;
        $id_hpp = $this->Daftar_akun_model->get_id_by_nomor('5004') ?: 20;

        if ($metode == 'Tempo') {
            // Debit: Retur Penjualan (Akun ID 10 -> 4002)
            $this->Retur_jual_model->insert([
                'no_faktur' => $no_faktur, 'tgl' => $tgl, 'id_mitra' => $id_pelanggan,
                'debit' => $total_retur, 'id_akun' => $id_retur_jual, 'mode' => 'Retur Jual', 'metode' => $metode,
                'reff' => 'Debit Retur Jual (Tempo) #'.$no_faktur
            ]);

            // Kredit: Piutang Usaha (Akun ID 4 -> 1003) -> Mengurangi Hutang Pelanggan
            $this->Retur_jual_model->insert([
                'no_faktur' => $no_faktur, 'tgl' => $tgl, 'id_mitra' => $id_pelanggan,
                'kredit' => $total_retur, 'hutang_total' => '-'.$total_retur, // Menurunkan saldo piutang
                'id_akun' => $id_piutang, 'mode' => 'Retur Jual', 'metode' => $metode,
                'reff' => 'Kredit Piutang Retur #'.$no_faktur
            ]);
        } else {
            // Retail (Tunai)
            // Debit: Retur Penjualan (Akun ID 10 -> 4002)
            $this->Retur_jual_model->insert([
                'no_faktur' => $no_faktur, 'tgl' => $tgl, 'id_mitra' => $id_pelanggan,
                'debit' => $total_retur, 'id_akun' => $id_retur_jual, 'mode' => 'Retur Jual', 'metode' => $metode,
                'reff' => 'Debit Retur Jual (Retail) #'.$no_faktur
            ]);

            // Kredit: Kas (Akun ID 2 -> 1001) -> Mengurangi Uang Kas
            $this->Retur_jual_model->insert([
                'no_faktur' => $no_faktur, 'tgl' => $tgl, 'id_mitra' => $id_pelanggan,
                'kredit' => $total_retur, 'id_akun' => $id_kas, 'mode' => 'Retur Jual', 'metode' => $metode,
                'reff' => 'Kredit Kas Retur #'.$no_faktur
            ]);
        }

        // COGS Reversal (HPP)
        // Debit: Persediaan Barang Dagang (Akun ID 5 -> 1004)
        $this->Retur_jual_model->insert([
            'no_faktur' => $no_faktur, 'tgl' => $tgl, 'id_mitra' => $id_pelanggan,
            'debit' => $total_hpp, 'id_akun' => $id_persediaan, 'mode' => 'HPP Retur', 'metode' => $metode,
            'reff' => 'Reversal Persediaan #'.$no_faktur
        ]);

        // Kredit: Harga Pokok Penjualan (Akun ID 20 -> 5004)
        $this->Retur_jual_model->insert([
            'no_faktur' => $no_faktur, 'tgl' => $tgl, 'id_mitra' => $id_pelanggan,
            'kredit' => $total_hpp, 'id_akun' => $id_hpp, 'mode' => 'HPP Retur', 'metode' => $metode,
            'reff' => 'Reversal HPP #'.$no_faktur
        ]);

        // Kembalikan Stok Barang Bertambah
        $list_barang = $this->Retur_jual_detail_model->tabel("retur_jual_detail.id_retur_jual = '0'")->result();
        foreach ($list_barang as $item) {
            $jumlah = $item->qty * $item->konversi;
            
            // Normally stock goes into stok_detail, let's find latest batch or generic batch
            $cek_stok = $this->Stok_detail_model->tabel("stok_detail.id_barang = '$item->id_barang'")->row_array();

            if ($cek_stok) {
                // Tambah stok ke batch terakhir yang valid / ada
                $data_stok = [
                    'id'  => $cek_stok['id'],
                    'qty' => $cek_stok['qty'] + $jumlah
                ];
                $this->Stok_detail_model->update($data_stok);
            } else {
                // Buat stok baru jika anehnya kosong
                $data_stok = [
                    'id_barang' => $item->id_barang,
                    'no_batch'  => 'RBATCH-'.$no_faktur,
                    'expired'   => null,
                    'qty'       => $jumlah
                ];
                $this->Stok_detail_model->insert($data_stok);
            }
        }

        // Update ID Jurnal di detail retur
        $jurnal_pencarian = $this->Retur_jual_model->tabel('jurnal.no_faktur = "'.$no_faktur.'" and jurnal.mode = "Retur Jual" and jurnal.debit > 0')->row_array();
        $data_update = [
            'id_retur_jual' => $jurnal_pencarian['id']
        ];
        $this->Retur_jual_detail_model->update_idretur_jual($data_update);
        
        $this->Audit_model->log('Tambah Retur Penjualan', 'jurnal', $jurnal_pencarian['id'], 'Menambah retur penjualan senilai Rp. ' . rupiah($total_retur) . ' (No Faktur: ' . $no_faktur . ')');

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }
}
