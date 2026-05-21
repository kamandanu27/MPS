<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Retur_beli extends CI_Controller {

    public function __construct() {
        parent::__construct();

        cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Retur_beli_model');
        $this->load->model('Stok_detail_model');
        $this->load->model('Barang_model');
        $this->load->model('Supplier_model');
        $this->load->model('Retur_beli_detail_model');
        $this->load->model('Daftar_akun_model');
        $this->load->model('Audit_model');
        $this->load->helper('tgl_indo');
		$this->load->helper('rupiah');
        $this->load->helper('alert'); // helper notifikasi swal
        $this->load->helper('sync');  // For generate_uuid
    }

    public function index() {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = $this->Pengaturan_model->get_data()->nama_toko;
        $this->load->view('retur_beli/index', $data);
    }

    public function add() {
        // cek_shift_buka(); // Removed shift system
        $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => $this->Pengaturan_model->get_data()->nama_toko,
            'list_supplier'  => $this->Supplier_model->tabel()->result()
        ];
        $this->load->view('retur_beli/add',$data);
    }

    public function ajax_select2_barang()
    {
        $search = $this->input->get('q');
        $this->db->select('barang.id, barang.barcode, barang.nama_barang, barang.harga_beli, satuan.nama_satuan');
        $this->db->from('barang');
        $this->db->join('satuan', 'barang.id_satuan = satuan.id');
        if($search){
            $this->db->group_start();
            $this->db->like('barang.nama_barang', $search);
            $this->db->or_like('barang.barcode', $search);
            $this->db->group_end();
        }
        $this->db->limit(20);
        $list = $this->db->get()->result();

        $data = [];
        foreach ($list as $row) {
            $data[] = [
                'id' => $row->id,
                'text' => '[' . $row->barcode . '] ' . $row->nama_barang,
                'harga_beli' => $row->harga_beli,
                'satuan_dasar' => $row->nama_satuan
            ];
        }
        echo json_encode($data);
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
            'harga_beli' => $barang->harga_beli,
            'is_base' => true
        ];

        $alternatif = $this->db->get_where('produk_satuan', ['id_produk' => $id])->result();
        foreach ($alternatif as $alt) {
            $res[] = [
                'nama' => $alt->nama_satuan,
                'konversi' => $alt->konversi,
                'harga_beli' => $barang->harga_beli * $alt->konversi,
                'is_base' => false
            ];
        }
        echo json_encode($res);
    }

    public function bayarkasir_batch()
    {
        // cek_shift_buka(); // Removed shift system
        $items = json_decode($this->input->post('items'), true);
        if (empty($items)) {
            echo json_encode(['status' => false, 'message' => 'Detail barang tidak boleh kosong']);
            return;
        }

        if (!$this->input->post('id_supplier')) {
            echo json_encode(['status' => false, 'message' => 'Supplier wajib dipilih']);
            return;
        }

        $id_supplier   = $this->input->post('id_supplier');
        $supplier      = $this->Supplier_model->detail($id_supplier)->row();
        $nama_supplier = $supplier ? $supplier->nama_supplier : '';
        $no_faktur     = $this->input->post('no_faktur');
        $tgl           = tgl_db($this->input->post('tgl'));
        $metode        = $this->input->post('metode');
        $memo          = $this->input->post('memo');

        $total = 0;
        foreach ($items as $item) {
            $total += (float)$item['harga'] * (float)$item['qty'];
        }

        // 1. Cek Ketersediaan Stok sebelum proses retur
        foreach ($items as $item) {
            $id_barang = $item['id_barang'];
            $qty_retur_dasar = (float)$item['qty'] * (float)($item['konversi'] ?? 1);
            
            $stok_res = $this->Stok_detail_model->sum_qty("stok_detail.id_barang = '$id_barang'")->row_array();
            $stok_sekarang = (float)($stok_res['qty'] ?? 0);
            
            if ($stok_sekarang < $qty_retur_dasar) {
                $barang = $this->Barang_model->detail($id_barang)->row();
                $nama_barang = $barang ? $barang->nama_barang : 'Barang ID: ' . $id_barang;
                echo json_encode([
                    'status' => false, 
                    'message' => 'Stok tidak mencukupi untuk retur barang: ' . $nama_barang . '. Stok saat ini: ' . $stok_sekarang . ', Qty retur: ' . $qty_retur_dasar
                ]);
                return;
            }
        }

        // 2. Insert Jurnal (Retur Beli)
        // Debit: Kas (1001) atau Hutang (2001)
        // Kredit: Persediaan (1004)
        $id_akun_debit  = ($metode == 'Kredit') ? $this->Daftar_akun_model->get_id_by_nomor('2001') : $this->Daftar_akun_model->get_id_by_nomor('1001');
        $id_akun_kredit = $this->Daftar_akun_model->get_id_by_nomor('1004');

        $id_retur_beli = generate_uuid();

        // Entry Debit (Kas/Hutang)
        $data_jurnal_debit = [
            'id'        => $id_retur_beli,
            'no_faktur' => $no_faktur,
            'tgl'       => $tgl,
            'id_mitra'  => $id_supplier,
            'id_user'   => $this->session->userdata('user_id'),
            'debit'     => $total,
            'id_akun'   => $id_akun_debit,
            'metode'    => $metode,
            'reff'      => ($metode == 'Kredit' ? 'Kredit' : 'Terima Tunai') . ' Retur Beli #'.$no_faktur,
            'memo'      => $memo,
        ];
        $this->db->insert('jurnal', $data_jurnal_debit);

        // Entry Kredit (Persediaan)
        $data_jurnal_kredit = [
            'id'            => generate_uuid(),
            'no_faktur'     => $no_faktur,
            'tgl'           => $tgl,
            'id_mitra'      => $id_supplier,
            'id_user'       => $this->session->userdata('user_id'),
            'kredit'        => $total,
            'hutang_total'  => '-'.$total,
            'id_akun'       => $id_akun_kredit,
            'metode'        => $metode,
            'mode'          => 'Retur Beli',
            'reff'          => 'Retur Beli #'.$no_faktur,
            'memo'          => $memo,
        ];
        $this->db->insert('jurnal', $data_jurnal_kredit);

        // 2. Loop Items -> Insert Details & Update Stock
        foreach ($items as $item) {
            $id_barang = $item['id_barang'];
            $qty       = (float)$item['qty'];
            $konversi  = (float)($item['konversi'] ?? 1);
            $harga     = (float)$item['harga'];
            
            $qty_dasar = $qty * $konversi;

            // Insert Detail
            $data_detail = [
                'id_retur_beli' => $id_retur_beli,
                'id_barang'    => $id_barang,
                'satuan'       => $item['nama_satuan'],
                'konversi'     => $konversi,
                'qty'          => $qty,
                'harga'        => $harga,
                'no_batch'     => 'RT-'.date('ymd'),
                'expired'      => date('Y-12-31'),
            ];
            // ID will be generated by model insert automatically or DB hack
            $this->Retur_beli_detail_model->insert($data_detail);

            // Update Stok (tabel stok_detail) - MENGURANGI STOK
            // Cari stok yang ada untuk barang tersebut. Idealnya kita retur berdasarkan batch tertentu, 
            // tapi untuk kemiripan dengan pembelian, kita kurangi dari batch mana saja yang tersedia (FIFO/LIFO logic usually, but here we just subtract).
            // Di sini kita coba cari batch terakhir.
            $this->db->order_by('id', 'DESC');
            $cek_stok = $this->db->get_where('stok_detail', ['id_barang' => $id_barang])->row();

            if ($cek_stok) {
                $this->db->where('id', $cek_stok->id);
                $this->db->update('stok_detail', [
                    'qty' => $cek_stok->qty - $qty_dasar
                ]);
            } else {
                // Jika tidak ada data stok sama sekali (jarang terjadi), catat stok minus
                $this->db->insert('stok_detail', [
                    'id_barang'  => $id_barang,
                    'id_cabang'  => $this->session->userdata('id_cabang'),
                    'no_batch'   => 'RETUR',
                    'qty'        => -$qty_dasar,
                    'harga_beli' => $harga / $konversi,
                    'expired'    => date('Y-12-31')
                ]);
            }
        }

        $this->Audit_model->log('Tambah Retur Beli Batch', 'jurnal', $id_retur_beli, 'Retur beli senilai Rp. ' . rupiah($total) . ' (Faktur: ' . $no_faktur . ')');

        echo json_encode(['status' => true, 'message' => 'Transaksi retur pembelian berhasil disimpan']);
    }

    public function ajax_list() {
        $tgl_awal   = tgl_db($this->input->post('tgl_awal'));
        $tgl_akhir  = tgl_db($this->input->post('tgl_akhir'));
        $metode     = $this->input->post('metode');

        if($metode == 'Semua'){
            $q_metode = '';
        }else{
            $q_metode = ' and jurnal.metode = "'.$metode.'"';
        }

        $list = $this->Retur_beli_model->tabel('jurnal.tgl between "'.$tgl_awal.'" and "'.$tgl_akhir.'" and jurnal.mode = "Retur Beli" and jurnal.kredit > 0 '.$q_metode.'')->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars(date_indo($k->tgl));
            $row[] = htmlspecialchars($k->no_faktur);
            $row[] = htmlspecialchars(rupiah($k->kredit));
            $row[] = htmlspecialchars($k->metode);
            $row[] = htmlspecialchars($k->nama_supplier);
            $row[] = '
                <div class="btn-group">
                    <button class="btn btn-primary btn-xs mr-1" title="Lihat Detail" onclick="detailretur_beli(\'' . $k->id . '\')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                ';


            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Retur_beli_model->tabel()->num_rows(),
            "recordsFiltered" => $this->Retur_beli_model->tabel()->num_rows(),
            "data" => $data,
        ]);
    }

    public function total_retur_beli()
    {
        $tgl_awal  = tgl_db($this->input->post('tgl_awal'));
        $tgl_akhir = tgl_db($this->input->post('tgl_akhir'));
        $metode    = $this->input->post('metode');

        if($metode == 'Semua'){
            $q_metode = '';
        }else{
            $q_metode = ' and jurnal.metode = "'.$metode.'"';
        }

        $retur_beli 	= $this->Retur_beli_model->sum('jurnal.tgl between "'.$tgl_awal.'" and "'.$tgl_akhir.'" and jurnal.mode = "Retur Beli" '.$q_metode.'')->row_array();
        if($retur_beli['total'] == null){
            $total = 0;
        }else{
            $total = rupiah($retur_beli['total']);
        }
        echo '
            <h4>Total Retur Beli</h4>
            <input type="text" class="form-control text-right" id="grandtotal_rp" name="grandtotal_rp" value="Rp. '.$total.'" style="font-size: 25px; background-color:rgba(252, 249, 97, 1); color: black;" required="required" autocomplete="off" readonly>
        ';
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
            $row[] = htmlspecialchars(rupiah($k->harga_beli));
            $row[] = htmlspecialchars($stok);
            $row[] = '
                <button type="button" class="btn btn-success btn-sm btn-icon-xs" title="Pilih" onclick="pilihBarangFromRow(\'' . $k->id . '\', \'' . htmlspecialchars($k->barcode) . '\', \'' . htmlspecialchars($k->nama_barang) . '\', \'' . htmlspecialchars($k->nama_kategori) . '\', \'' . htmlspecialchars($k->nama_satuan) . '\', ' . $k->harga_beli . ', ' . $stok . ')">
                    <i class="fas fa-check fa-sm"></i>
                </button>
                ';


            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Barang_model->tabel()->num_rows(),
            "recordsFiltered" => $this->Barang_model->tabel()->num_rows(),
            "data" => $data,
        ]);
    }

    public function ajax_detail() {
        $list = $this->Retur_beli_detail_model->tabel("retur_beli_detail.id_retur_beli = '0'")->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {

            $no++;
            $row = [];
            $row[] = htmlspecialchars($k->nama_barang);
            $row[] = htmlspecialchars(rupiah($k->harga));
            $row[] = htmlspecialchars($k->qty);
            $row[] = htmlspecialchars($k->satuan);
            $row[] = htmlspecialchars(rupiah($k->harga * $k->qty ));
            $row[] = '
                <button type="button" class="btn btn-warning btn-sm btn-icon-xs" title="Pilih" onclick="editBarangFromRow(\'' . $k->id . '\', \'' . htmlspecialchars($k->nama_barang) . '\', \'' . htmlspecialchars($k->satuan) . '\', ' . $k->harga . ', ' . $k->qty . ')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>

                <button type="button" class="btn btn-danger btn-sm btn-icon-xs" title="Pilih" onclick="hapusBarangFromRow(\'' . $k->id . '\')">
                    <i class="fas fa-trash fa-sm"></i>
                </button>
                ';


            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Barang_model->tabel()->num_rows(),
            "recordsFiltered" => $this->Barang_model->tabel()->num_rows(),
            "data" => $data,
        ]);
    }

    public function ajax_edit($id) {
        echo json_encode($this->Retur_beli_model->detail($id)->row_array());
    }

    public function addcart() {
        if (!$this->input->post('id_barang')) {
            echo json_encode(['status' => false, 'message' => 'Barang Wajib Dipilih']);
            return;
        }

        $cek = $this->Retur_beli_detail_model->tabel("retur_beli_detail.id_barang = '" . $this->input->post('id_barang') . "' and retur_beli_detail.id_retur_beli = '0' ")->row_array();

        $pattern = array(',','_','%');
        $replace = array('','','');
        $harga_3 = str_replace($pattern, $replace,$this->input->post('harga_beli'));
        $harga_2 = str_replace($pattern, $replace,$harga_3);
        $harga_1 = str_replace($pattern, $replace,$harga_2);

        if($cek == null){
            $data = [
                'id_barang' => $this->input->post('id_barang'),
                'satuan' => $this->input->post('satuan'),
                'konversi' => 1,
                'qty' => $this->input->post('qty'),
                'harga' => $harga_1,
                'expired' => $this->input->post('expired'),
                'no_batch' => $this->input->post('no_batch')
            ];
            $this->Retur_beli_detail_model->insert($data);

            $data_barang = [
                'id' => $this->input->post('id_barang'),
                'harga_beli' => $harga_1
            ];
            $this->Barang_model->update($data_barang, $this->input->post('id_barang'));

            set_swal('success', 'Data berhasil ditambahkan');
            echo json_encode(['status' => true]);
        }else{
            $data = [
                'id_barang' => $this->input->post('id_barang'),
                'id_retur_beli' => '0',
                'qty' => $cek['qty'] + $this->input->post('qty'),
                'harga' => $harga_1,
            ];
            $this->Retur_beli_detail_model->addqty($data);

            $data_barang = [
                'id' => $this->input->post('id_barang'),
                'harga_beli' => $harga_1
            ];
            $this->Barang_model->update($data_barang, $this->input->post('id_barang'));
            set_swal('success', 'Qty berhasil ditambahkan');
            echo json_encode(['status' => true]);
        }
           

        
    }

    public function editcart() {
        if (!$this->input->post('id_modal')) {
            echo json_encode(['status' => false, 'message' => 'Barang Wajib Dipilih']);
            return;
        }

        $pattern = array(',','_','%');
        $replace = array('','','');
        $harga_3 = str_replace($pattern, $replace,$this->input->post('harga_beli_modal'));
        $harga_2 = str_replace($pattern, $replace,$harga_3);
        $harga_1 = str_replace($pattern, $replace,$harga_2);

        $data = [
            'id' => $this->input->post('id_modal'),
            'harga' => $harga_1,
            'qty' => $this->input->post('qty_modal')
        ];
        $this->Retur_beli_detail_model->update($data, $this->input->post('id_modal'));

        $cek = $this->Retur_beli_detail_model->tabel("retur_beli_detail.id = '" . $this->input->post('id_modal') . "'")->row_array();

        $data_barang = [
            'id' => $cek['id_barang'],
            'harga_beli' => $harga_1
        ];
        $this->Barang_model->update($data_barang, $cek['id_barang']);

        set_swal('success', 'Data berhasil ditambahkan');
        echo json_encode(['status' => true]);
        
    }

    public function show($id){
        $retur_beli = $this->Retur_beli_model->tabel("jurnal.id = '$id'")->row_array();
        if (!$retur_beli) {
            echo "Data tidak ditemukan";
            return;
        }

        echo '
            <div class="modal-header bg-gradient-warning text-dark">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-reply mr-2"></i> Detail Retur Pembelian</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 pb-3 border-bottom">
                    <div class="col-md-6 border-right">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td width="35%" class="text-muted small text-uppercase font-weight-bold">No. Faktur</td><td width="65%">: <span class="text-warning font-weight-bold">'.$retur_beli['no_faktur'].'</span></td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Tanggal</td><td>: '.date_indo($retur_beli['tgl']).'</td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Metode</td><td>: <span class="badge badge-warning text-dark">'.$retur_beli['metode'].'</span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6 pl-md-4">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td width="35%" class="text-muted small text-uppercase font-weight-bold">Supplier</td><td width="65%">: '.($retur_beli['nama_supplier'] ?: '-').'</td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Memo</td><td>: '.($retur_beli['memo'] ?: '-').'</td></tr>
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
        $list = $this->Retur_beli_detail_model->tabel("retur_beli_detail.id_retur_beli = '$id'")->result();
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
                            <tr class="bg-warning text-dark shadow-sm">
                                <th colspan="4" class="text-right text-uppercase font-weight-bold py-3" style="font-size: 1.1rem">Total Retur</th>
                                <th class="text-right font-weight-bold py-3" style="font-size: 1.1rem">'.rupiah($grand_total).'</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-4 p-3 bg-light rounded border border-dashed text-center">
                    <p class="mb-0 small text-muted font-italic">
                        <i class="fas fa-info-circle mr-1"></i> Data di atas adalah riwayat pengembalian barang ke supplier yang telah mengurangi stok sistem.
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
        $this->Retur_beli_detail_model->delete_barang($id);
        echo json_encode(['status' => true]);
    }

    public function ajax_delete_retur_beli($id) {
        $cek = $this->Retur_beli_model->tabel("jurnal.id = '$id'")->row_array();
        if($cek !== null){
            $this->Retur_beli_model->delete($id);
            $this->Retur_beli_model->delete_jurnal($cek['no_faktur']);
            
            $this->Audit_model->log('Hapus Retur Beli', 'jurnal', $id, 'Menghapus data retur beli (No Faktur: ' . $cek['no_faktur'] . ')');
            
            echo json_encode(['status' => true]);
        }else{
            echo json_encode(['status' => false]);
        }
    }



    public function total_barang()
    {
        $retur_beli 	= $this->Retur_beli_detail_model->sum("retur_beli_detail.id_retur_beli = '0'")->row_array();
        if($retur_beli['total'] == null){
            $total = 0;
        }else{
            $total = rupiah($retur_beli['total']);
        }
        echo '
            <input type="text" class="form-control text-right" id="grandtotal_rp" name="grandtotal_rp" value="Rp. '.$total.'" style="font-size: 25px; background-color:rgba(252, 249, 97, 1); color: black;" required="required" autocomplete="off" readonly>
             <input type="hidden" id="totalGrandKasir" name="totalGrandKasir" value="'.$total.'">
        ';
    }

    public function nofaktur(){
        $no_faktur = $this->Retur_beli_model->get_no_faktur();
        echo '
            <input title="Faktur" class="form-control datepicker-here" type="text" id="no_faktur" name="no_faktur" value="'.$no_faktur.'" readonly>
        ';
    }

    public function bayarkasir() {
        // cek_shift_buka(); // Removed shift system
        if (!$this->input->post('id_supplier')) {
            echo json_encode(['status' => false, 'message' => 'Suplier Wajib Dipilih']);
            return;
        }

        $retur_beli 	= $this->Retur_beli_detail_model->sum("retur_beli_detail.id_retur_beli = '0'")->row_array();
        if($retur_beli['total'] == null){
            $total = 0;
        }else{
            $total = $retur_beli['total'];
        }

        if($this->input->post('metode') == 'Kredit'){

            //Debit Hutang Usaha id_akun 6 / 2001
            $data = [
                'no_faktur' => $this->input->post('no_faktur'),
                'tgl'       => $this->input->post('tgl'),
                'id_mitra'  => $this->input->post('id_supplier'),
                'debit'     => $total,
                'id_akun'   => $this->Daftar_akun_model->get_id_by_nomor('2001'),
                'reff'      => 'Kredit Retur Beli #'.$this->input->post('no_faktur'),
            ];
            $this->Retur_beli_model->insert($data);


            //kredit persediaan barang id_akun 5 / 1004
            $data = [
                'no_faktur'     => $this->input->post('no_faktur'),
                'tgl'           => $this->input->post('tgl'),
                'id_mitra'      => $this->input->post('id_supplier'),
                'kredit'        => $total,
                'hutang_total'  => '-'.$total,
                'id_akun'       => $this->Daftar_akun_model->get_id_by_nomor('1004'),
                'metode'        => $this->input->post('metode'),
                'mode'          => 'Retur Beli',
                'reff'          => 'Retur Beli #'.$this->input->post('no_faktur'),
            ];
            $this->Retur_beli_model->insert($data);

            

        }else{
            //debit Kas Tunai id_akun 2 / 1001
            $data = [
                'no_faktur' => $this->input->post('no_faktur'),
                'tgl'       => $this->input->post('tgl'),
                'id_mitra'  => $this->input->post('id_supplier'),
                'debit'     => $total,
                'id_akun'   => $this->Daftar_akun_model->get_id_by_nomor('1001'),
                'reff'      => 'Terima Tunai Retur Beli #'.$this->input->post('no_faktur'),
            ];
            $this->Retur_beli_model->insert($data);


            //kredit persediaan barang id_akun 5 / 1004
            $data = [
                'no_faktur'     => $this->input->post('no_faktur'),
                'tgl'           => $this->input->post('tgl'),
                'id_mitra'      => $this->input->post('id_supplier'),
                'kredit'        => $total,
                'hutang_total'  => '-'.$total,
                'id_akun'       => 5,
                'metode'        => $this->input->post('metode'),
                'mode'          => 'Retur Beli',
                'reff'          => 'Retur Beli #'.$this->input->post('no_faktur'),
            ];
            $this->Retur_beli_model->insert($data);

            
        }

        //update stok
        $list = $this->Retur_beli_detail_model->tabel("retur_beli_detail.id_retur_beli = '0'")->result();
        foreach ($list as $l) {
            $jumlah = $l->qty * $l->konversi;
            $set_hpp = $l->harga / $l->konversi;

            $cek_stok_detail = $this->Stok_detail_model->tabel("stok_detail.id_barang = '".$l->id_barang."' and stok_detail.no_batch = '".$l->no_batch."' and stok_detail.expired = '".$l->expired."' ")->row_array();

            //jika tidak ada di detail stok maka akan insert
            if($cek_stok_detail == null){
                 $data = [
                    'id_barang'     => $l->id_barang,
                    'no_batch'      => $l->no_batch,
                    'expired'       => $l->expired,
                    'qty'           => $jumlah
                ];
                $this->Stok_detail_model->insert($data);
            }else{ //jika ada di detail stok maka akan update
                $data = [
                    'id'            => $cek_stok_detail['id'],
                    'qty'           => $cek_stok_detail['qty'] - $jumlah
                ];
                $this->Stok_detail_model->update($data);
            }
           
        }

        //ubah id pembelian detail beli
        $retur_beli 	= $this->Retur_beli_model->tabel("jurnal.no_faktur = '".$this->input->post('no_faktur')."' and jurnal.mode = 'Retur Beli'")->row_array();
        $data = [
            'id_retur_beli'  => $retur_beli['id']
        ];
        $this->Retur_beli_detail_model->update_idretur_beli($data);
        
        $this->Audit_model->log('Tambah Retur Beli', 'jurnal', $retur_beli['id'], 'Menambah retur beli senilai Rp. ' . rupiah($total) . ' (No Faktur: ' . $this->input->post('no_faktur') . ')');

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
         
    }

    


}
