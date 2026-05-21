<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembelian extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Barang_model');
        $this->load->model('Supplier_model');
        $this->load->model('Stok_detail_model');
        $this->load->model('Pembelian_model');
        $this->load->model('Pembelian_detail_model');
        $this->load->model('Daftar_akun_model');
        $this->load->model('Audit_model');
        $this->load->helper('tgl_indo');
        $this->load->helper('rupiah');
        $this->load->helper('alert'); // helper notifikasi swal
        $this->load->helper('sync'); // helper for generate_uuid
    }

    public function index()
    {
        $data['pengaturan'] = $this->Pengaturan_model->get_data();
        $data['judul'] = $this->Pengaturan_model->get_data()->nama_toko;
        $this->load->view('pembelian/index', $data);
    }

    public function add()
    {
        // cek_shift_buka(); // Removed shift system
        $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => $this->Pengaturan_model->get_data()->nama_toko,
            'list_supplier' => $this->Supplier_model->tabel()->result()
        ];
        $this->load->view('pembelian/add', $data);
    }

    public function ajax_list()
    {
        $tgl_awal = tgl_db($this->input->post('tgl_awal'));
        $tgl_akhir = tgl_db($this->input->post('tgl_akhir'));
        $metode = $this->input->post('metode');

        if ($metode == 'Semua') {
            $q_metode = '';
        } else {
            $q_metode = ' and jurnal.metode = "' . $metode . '"';
        }

        $list = $this->Pembelian_model->tabel('jurnal.tgl between "' . $tgl_awal . '" and "' . $tgl_akhir . '" and jurnal.mode = "Pembelian" ' . $q_metode . '')->result();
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
            $row[] = htmlspecialchars($k->nama_supplier);
            $row[] = htmlspecialchars($k->memo);
            $row[] = '
                <div class="btn-group">
                    <button class="btn btn-primary btn-xs mr-1" title="Lihat Detail" onclick="detailPembelian(\'' . $k->id . '\')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                ';


            $data[] = $row;
        }

        echo json_encode([
            "recordsTotal" => $this->Pembelian_model->tabel()->num_rows(),
            "recordsFiltered" => $this->Pembelian_model->tabel()->num_rows(),
            "data" => $data,
        ]);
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

    public function ajax_get_by_barcode()
    {
        $code = $this->input->get('code');
        $this->db->select('barang.id, barang.barcode, barang.nama_barang, barang.harga_beli, satuan.nama_satuan');
        $this->db->from('barang');
        $this->db->join('satuan', 'barang.id_satuan = satuan.id');
        $this->db->where('barang.barcode', $code);
        $this->db->or_where('barang.kode_barang', $code);
        $this->db->where('barang.is_deleted', 0);
        $this->db->limit(1);
        $barang = $this->db->get()->row();

        if ($barang) {
            echo json_encode([
                'status' => true,
                'data' => [
                    'id' => $barang->id,
                    'barcode' => $barang->barcode,
                    'nama_barang' => $barang->nama_barang,
                    'harga_beli' => $barang->harga_beli,
                    'satuan_dasar' => $barang->nama_satuan
                ]
            ]);
        } else {
            echo json_encode(['status' => false]);
        }
    }

    public function ajax_get_satuan_item($id)
    {
        $barang = $this->Barang_model->detail($id)->row();
        if(!$barang){
            echo json_encode([]);
            return;
        }

        // 1. Ambil Satuan Dasar
        $res = [];
        $res[] = [
            'nama' => $barang->nama_satuan,
            'konversi' => 1,
            'harga_beli' => $barang->harga_beli,
            'is_base' => true
        ];

        // 2. Ambil Satuan Alternatif (dari produk_satuan)
        $alternatif = $this->db->get_where('produk_satuan', ['id_produk' => $id])->result();
        foreach ($alternatif as $alt) {
            $res[] = [
                'nama' => $alt->nama_satuan,
                'konversi' => $alt->konversi,
                // Harga beli untuk satuan alternatif disproposional dengan konversi jika tidak diset khusus, 
                // tapi kita asumsikan base_price * konversi sebagai default awal
                'harga_beli' => $barang->harga_beli * $alt->konversi,
                'is_base' => false
            ];
        }
        echo json_encode($res);
    }

    public function ajax_detail()
    {
        $list = $this->Pembelian_detail_model->tabel('pembelian_detail.id_pembelian = 0')->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {

            $no++;
            $row = [];
            $row[] = htmlspecialchars($k->nama_barang);
            $row[] = htmlspecialchars(rupiah($k->harga));
            $row[] = htmlspecialchars($k->qty);
            $row[] = htmlspecialchars($k->satuan);
            $row[] = htmlspecialchars(rupiah($k->harga * $k->qty));
            $row[] = '
                <button type="button" class="btn btn-warning btn-sm btn-icon-xs" title="Pilih" onclick="editBarangFromRow(' . $k->id . ', \'' . htmlspecialchars($k->nama_barang) . '\', \'' . htmlspecialchars($k->satuan) . '\', ' . $k->harga . ', ' . $k->qty . ')">
                    <i class="fas fa-edit fa-sm"></i>
                </button>

                <button type="button" class="btn btn-danger btn-sm btn-icon-xs" title="Pilih" onclick="hapusBarangFromRow(' . $k->id . ')">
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

    public function ajax_edit($id)
    {
        echo json_encode($this->Pembelian_model->detail($id)->row_array());
    }

    public function addcart()
    {
        $pattern = array(',', '_', '%');
        $replace = array('', '', '');

        if ($this->input->post('kodeBarang') == '') {
            if (!$this->input->post('id_barang')) {
                echo json_encode(['status' => false, 'message' => 'Barang Wajib Dipilih']);
                return;
            }
            $id_barang = $this->input->post('id_barang');
            $harga_3 = str_replace($pattern, $replace, $this->input->post('harga_beli'));
            $harga_2 = str_replace($pattern, $replace, $harga_3);
            $harga_1 = str_replace($pattern, $replace, $harga_2);
            $qty = $this->input->post('qty');
            $expired = '2025-01-01';
            $no_batch = $this->input->post('no_batch');
            $satuan = $this->input->post('satuan');
        } else {
            $data_barang = $this->Barang_model->tabel('barang.barcode = "' . $this->input->post('kodeBarang') . '"')->row_array();
            if ($data_barang == null) {
                echo json_encode(['status' => false, 'message' => 'Kode Barang Tidak Ditemukan']);
                return;
            } else {
                $id_barang = $data_barang['id'];
                $harga_3 = str_replace($pattern, $replace, $data_barang['harga_beli']);
                $harga_2 = str_replace($pattern, $replace, $harga_3);
                $harga_1 = str_replace($pattern, $replace, $harga_2);
                $qty = $this->input->post('qty') ? $this->input->post('qty') : 1;
                $expired = '2025-01-01';
                $no_batch = 'B001';
                $satuan = $data_barang['nama_satuan'];
            }
        }


        $cek = $this->Pembelian_detail_model->tabel('pembelian_detail.id_barang = "' . $id_barang . '" and pembelian_detail.id_pembelian = 0 ')->row_array();




        if ($cek == null) {
            $data = [
                'id_barang' => $id_barang,
                'satuan' => $satuan,
                'konversi' => 1,
                'qty' => $qty,
                'harga' => $harga_1,
                'expired' => $expired,
                'no_batch' => $no_batch
            ];
            $this->Pembelian_detail_model->insert($data);

            $data_barang = [
                'id' => $id_barang,
                'harga_beli' => $harga_1,
                'hpp' => $harga_1
            ];
            $this->Barang_model->update($data_barang, $id_barang);

            set_swal('success', 'Data berhasil ditambahkan');
            echo json_encode(['status' => true]);
        } else {
            $data = [
                'id_barang' => $id_barang,
                'id_pembelian' => 0,
                'qty' => $cek['qty'] + $qty,
                'harga' => $harga_1,
            ];
            $this->Pembelian_detail_model->addqty($data);

            $data_barang = [
                'id' => $id_barang,
                'harga_beli' => $harga_1,
                'hpp' => $harga_1
            ];
            $this->Barang_model->update($data_barang, $id_barang);
            set_swal('success', 'Qty berhasil ditambahkan');
            echo json_encode(['status' => true]);
        }



    }

    public function editcart()
    {
        if (!$this->input->post('id_modal')) {
            echo json_encode(['status' => false, 'message' => 'Barang Wajib Dipilih']);
            return;
        }

        $pattern = array(',', '_', '%');
        $replace = array('', '', '');
        $harga_3 = str_replace($pattern, $replace, $this->input->post('harga_beli_modal'));
        $harga_2 = str_replace($pattern, $replace, $harga_3);
        $harga_1 = str_replace($pattern, $replace, $harga_2);

        $data = [
            'id' => $this->input->post('id_modal'),
            'harga' => $harga_1,
            'qty' => $this->input->post('qty_modal')
        ];
        $this->Pembelian_detail_model->update($data, $this->input->post('id_modal'));

        $cek = $this->Pembelian_detail_model->tabel('pembelian_detail.id = "' . $this->input->post('id_modal') . '"')->row_array();

        $data_barang = [
            'id' => $cek['id_barang'],
            'harga_beli' => $harga_1,
            'hpp' => $harga_1
        ];
        $this->Barang_model->update($data_barang, $cek['id_barang']);

        set_swal('success', 'Data berhasil ditambahkan');
        echo json_encode(['status' => true]);

    }

    public function show($id)
    {
        $pembelian = $this->Pembelian_model->tabel('jurnal.id = "' . $id . '"')->row_array();
        if (!$pembelian) {
            echo "Data tidak ditemukan";
            return;
        }

        echo '
            <div class="modal-header bg-gradient-info text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-shopping-bag mr-2"></i> Detail Pembelian</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 pb-3 border-bottom">
                    <div class="col-md-6 border-right">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td width="35%" class="text-muted small text-uppercase font-weight-bold">No. Faktur</td><td width="65%">: <span class="text-info font-weight-bold">'.$pembelian['no_faktur'].'</span></td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Tanggal</td><td>: '.date_indo($pembelian['tgl']).'</td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Pembayaran</td><td>: <span class="badge badge-info">'.$pembelian['metode'].'</span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6 pl-md-4">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td width="35%" class="text-muted small text-uppercase font-weight-bold">Supplier</td><td width="65%">: '.($pembelian['nama_supplier'] ?: '-').'</td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Memo</td><td>: '.($pembelian['memo'] ?: '-').'</td></tr>
                        </table>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tabelShowItems" class="table table-bordered table-striped table-hover mb-0" style="width:100%">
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
        $list = $this->Pembelian_detail_model->tabel('pembelian_detail.id_pembelian = "' . $id . '"')->result();
        foreach ($list as $k) {
            $subtotal = $k->harga * $k->qty;
            echo '
                            <tr>
                                <td class="font-weight-bold">' . htmlspecialchars($k->nama_barang) . '</td>
                                <td class="text-right">' . rupiah($k->harga) . '</td>
                                <td class="text-center">' . $k->qty . '</td>
                                <td>' . htmlspecialchars($k->satuan) . '</td>
                                <td class="text-right font-weight-bold">' . rupiah($subtotal) . '</td>
                            </tr>';
            $grand_total += $subtotal;
        }
        echo '
                        </tbody>
                        <tfoot class="bg-light">
                            <tr class="bg-info text-white shadow-sm">
                                <th colspan="4" class="text-right text-uppercase font-weight-bold py-3">Grand Total</th>
                                <th class="text-right font-weight-bold py-3" style="font-size: 1.1rem">' . rupiah($grand_total) . '</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-4 p-3 bg-light rounded border border-dashed">
                    <p class="mb-0 small text-muted font-italic">
                        <i class="fas fa-info-circle mr-1"></i> Data di atas adalah hasil pencatatan stok dan jurnal pembelian dari supplier terkait.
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
                        "ordering": false, "info": false, "autoWidth": false, "destroy": true
                    });
                }
            </script>
        ';
    }

    public function ajax_delete_barang($id)
    {
        $this->Pembelian_detail_model->delete_barang($id);
        echo json_encode(['status' => true]);
    }

    public function ajax_delete_pembelian($id)
    {
        $cek = $this->Pembelian_model->tabel('jurnal.id = "' . $id . '"')->row_array();
        if ($cek !== null) {
            $this->Pembelian_model->delete($id);
            $this->Pembelian_model->delete_jurnal($cek['no_faktur']);
            
            $this->Audit_model->log('Hapus Pembelian', 'jurnal', $id, 'Menghapus data pembelian (No Faktur: ' . $cek['no_faktur'] . ')');
            
            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false]);
        }
    }

    public function total_pembelian()
    {
        $tgl_awal = tgl_db($this->input->post('tgl_awal'));
        $tgl_akhir = tgl_db($this->input->post('tgl_akhir'));
        $metode = $this->input->post('metode');

        if ($metode == 'Semua') {
            $q_metode = '';
        } else {
            $q_metode = ' and jurnal.metode = "' . $metode . '"';
        }

        $pembelian = $this->Pembelian_model->sum('jurnal.tgl between "' . $tgl_awal . '" and "' . $tgl_akhir . '" and jurnal.mode = "Pembelian" ' . $q_metode . '')->row_array();
        if ($pembelian['total'] == null) {
            $total = 0;
        } else {
            $total = rupiah($pembelian['total']);
        }
        echo '
            <h4>Total Pembelian</h4>
            <input type="text" class="form-control text-right" id="grandtotal_rp" name="grandtotal_rp" value="Rp. ' . $total . '" style="font-size: 25px; background-color:rgba(252, 249, 97, 1); color: black;" required="required" autocomplete="off" readonly>
        ';
    }

    public function total_barang()
    {
        $pembelian = $this->Pembelian_detail_model->sum('pembelian_detail.id_pembelian = 0')->row_array();
        if ($pembelian['total'] == null) {
            $total = 0;
        } else {
            $total = rupiah($pembelian['total']);
        }
        echo '
            <input type="text" class="form-control text-right" id="grandtotal_rp" name="grandtotal_rp" value="Rp. ' . $total . '" style="font-size: 25px; background-color:rgba(252, 249, 97, 1); color: black;" required="required" autocomplete="off" readonly>
             <input type="hidden" id="totalGrandKasir" name="totalGrandKasir" value="' . $total . '">
        ';
    }

    public function nofaktur()
    {
        $no_faktur = $this->Pembelian_model->get_no_faktur();
        echo '
            <input title="Faktur" class="form-control datepicker-here" type="text" id="no_faktur" name="no_faktur" value="' . $no_faktur . '" readonly>
        ';
    }



    public function bayarkasir()
    {
        // cek_shift_buka(); // Removed shift system
        if (!$this->input->post('id_supplier')) {
            echo json_encode(['status' => false, 'message' => 'Suplier Wajib Dipilih']);
            return;
        }

        $sum_cart = $this->Pembelian_detail_model->sum('pembelian_detail.id_pembelian = 0')->row_array();
        if ($sum_cart['total'] == null) {
            $total = 0;
        } else {
            $total = $sum_cart['total'];
        }

        $supplier = $this->Supplier_model->detail($this->input->post('id_supplier'))->row();
        $nama_supplier = $supplier ? $supplier->nama_supplier : '';

        $tgl = tgl_db($this->input->post('tgl'));
        $tgl_jatuh_tempo = tgl_db($this->input->post('tgl_jatuh_tempo'));

        $id_pembelian = 0;
        $memo = $this->input->post('memo');

        if ($this->input->post('metode') == 'Kredit') {

            $id_pembelian = generate_uuid();
            //debit persediaan barang id_akun 5 / 1004
            $data = [
                'id' => $id_pembelian,
                'no_faktur' => $this->input->post('no_faktur'),
                'tgl' => $tgl,
                'tgl_jatuh_tempo' => $tgl_jatuh_tempo,
                'id_mitra' => $this->input->post('id_supplier'),
                'debit' => $total,
                'hutang_total' => $total,
                'hutang_sisa' => $total,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1004'),
                'metode' => $this->input->post('metode'),
                'mode' => 'Pembelian',
                'reff' => 'Pembelian Persediaan (' . $nama_supplier . ') #' . $this->input->post('no_faktur'),
                'memo' => $memo,
            ];
            $this->Pembelian_model->insert($data);

            //Kredit Hutang Usaha id_akun 6 / 2001
            $data = [
                'no_faktur' => $this->input->post('no_faktur'),
                'tgl' => $tgl,
                'tgl_jatuh_tempo' => $tgl_jatuh_tempo,
                'id_mitra' => $this->input->post('id_supplier'),
                'kredit' => $total,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('2001'),
                'reff' => 'Kredit Pembelian Persediaan (' . $nama_supplier . ') #' . $this->input->post('no_faktur'),
                'memo' => $memo,
            ];
            $this->Pembelian_model->insert($data);

        } elseif ($this->input->post('metode') == 'Transfer') {
            $id_pembelian = generate_uuid();
            //debit persediaan barang id_akun 5 / 1004
            $data = [
                'id' => $id_pembelian,
                'no_faktur' => $this->input->post('no_faktur'),
                'tgl' => $tgl,
                'id_mitra' => $this->input->post('id_supplier'),
                'debit' => $total,
                'hutang_total' => 0,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1004'),
                'mode' => 'Pembelian',
                'metode' => $this->input->post('metode'),
                'reff' => 'Pembelian Persediaan (' . $nama_supplier . ') #' . $this->input->post('no_faktur'),
                'memo' => $memo,
            ];
            $this->Pembelian_model->insert($data);

            //kredit BANK id_akun 3 / 1002
            $data = [
                'no_faktur' => $this->input->post('no_faktur'),
                'tgl' => $tgl,
                'id_mitra' => $this->input->post('id_supplier'),
                'kredit' => $total,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1002'),
                'reff' => 'Transfer Pembelian Persediaan (' . $nama_supplier . ') #' . $this->input->post('no_faktur'),
                'memo' => $memo,
            ];
            $this->Pembelian_model->insert($data);
        } else {
            $id_pembelian = generate_uuid();
            //debit persediaan barang id_akun 5 / 1004
            $data = [
                'id' => $id_pembelian,
                'no_faktur' => $this->input->post('no_faktur'),
                'tgl' => $tgl,
                'id_mitra' => $this->input->post('id_supplier'),
                'debit' => $total,
                'hutang_total' => 0,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1004'),
                'mode' => 'Pembelian',
                'metode' => $this->input->post('metode'),
                'reff' => 'Pembelian Persediaan (' . $nama_supplier . ') #' . $this->input->post('no_faktur'),
                'memo' => $memo,
            ];
            $this->Pembelian_model->insert($data);

            //kredit KAS id_akun 2 / 1001
            $data = [
                'no_faktur' => $this->input->post('no_faktur'),
                'tgl' => $tgl,
                'id_mitra' => $this->input->post('id_supplier'),
                'kredit' => $total,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1001'),
                'reff' => 'Tunai Pembelian Persediaan (' . $nama_supplier . ') #' . $this->input->post('no_faktur'),
                'memo' => $memo,
            ];
            $this->Pembelian_model->insert($data);
        }


        //update stok
        $list = $this->Pembelian_detail_model->tabel('pembelian_detail.id_pembelian = 0')->result();
        foreach ($list as $l) {
            $konversi = ($l->konversi > 0) ? $l->konversi : 1;
            $jumlah = $l->qty * $konversi;
            $set_hpp = $l->harga / $konversi;

            $cek_stok_detail = $this->Stok_detail_model->tabel('stok_detail.id_barang = "' . $l->id_barang . '" and stok_detail.no_batch = "' . $l->no_batch . '" and stok_detail.expired = "' . $l->expired . '" ')->row_array();

            //jika tidak ada di detail stok maka akan insert
            if ($cek_stok_detail == null) {
                $data = [
                    'id_barang' => $l->id_barang,
                    'no_batch' => $l->no_batch,
                    'expired' => $l->expired,
                    'qty' => $jumlah,
                    'harga_beli' => $set_hpp,
                ];
                $this->Stok_detail_model->insert($data);
            } else { //jika ada di detail stok maka akan update
                $data = [
                    'id' => $cek_stok_detail['id'],
                    'qty' => $cek_stok_detail['qty'] + $jumlah,
                    'harga_beli' => $set_hpp,
                ];
                $this->Stok_detail_model->update($data);
            }

            // Update HPP di tabel barang
            $this->Barang_model->update(['hpp' => $set_hpp], $l->id_barang);
        }

        //ubah id pembelian detail beli
        if ($id_pembelian) {
            $data_update = [
                'id_pembelian' => $id_pembelian
            ];
            $this->Pembelian_detail_model->update_idpembelian($data_update);

            // Log audit (Dimatikan sementara atas permintaan user)
            $this->Audit_model->log('Tambah Pembelian', 'jurnal', $id_pembelian, 'Menambah pembelian baru senilai Rp. ' . rupiah($total) . ' dari supplier ' . $nama_supplier . ' (No Faktur: ' . $this->input->post('no_faktur') . ')');
        }

        if (ob_get_length())
            ob_clean();
        echo json_encode(['status' => true]);
    }

    public function bayarkasir_batch()
    {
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
        $tgl_jt        = ($metode == 'Kredit') ? tgl_db($this->input->post('tgl_jatuh_tempo')) : $tgl;

        // Calculate Grand Total from items
        $total = 0;
        foreach ($items as $item) {
            $total += (float)$item['harga'] * (float)$item['qty'];
        }

        // 1. Insert Jurnal (Header Pembelian)
        $id_akun_debit  = $this->Daftar_akun_model->get_id_by_nomor('1004'); // Persediaan Barang
        $id_akun_kredit = $this->Daftar_akun_model->get_id_by_nomor('1001'); // Default Kas
        if ($metode == 'Kredit')   $id_akun_kredit = $this->Daftar_akun_model->get_id_by_nomor('2001'); // Hutang Usaha
        if ($metode == 'Transfer') $id_akun_kredit = $this->Daftar_akun_model->get_id_by_nomor('1002'); // Bank

        $id_pembelian = generate_uuid();
        // Entry Debit (Persediaan)
        $data_jurnal_debit = [
            'id'              => $id_pembelian,
            'no_faktur'       => $no_faktur,
            'tgl'             => $tgl,
            'tgl_jatuh_tempo' => $tgl_jt,
            'id_mitra'        => $id_supplier,
            'id_user'         => $this->session->userdata('user_id'),
            'debit'           => $total,
            'hutang_total'    => ($metode == 'Kredit') ? $total : 0,
            'hutang_sisa'     => ($metode == 'Kredit') ? $total : 0,
            'id_akun'         => $id_akun_debit,
            'metode'          => $metode,
            'mode'            => 'Pembelian',
            'reff'            => 'Pembelian Persediaan (' . $nama_supplier . ') #' . $no_faktur,
            'memo'            => $memo,
        ];
        $this->db->insert('jurnal', $data_jurnal_debit);

        // Entry Kredit (Kas/Bank/Hutang)
        $data_jurnal_kredit = [
            'no_faktur'       => $no_faktur,
            'tgl'             => $tgl,
            'tgl_jatuh_tempo' => $tgl_jt,
            'id_mitra'        => $id_supplier,
            'id_user'         => $this->session->userdata('user_id'),
            'kredit'          => $total,
            'id_akun'         => $id_akun_kredit,
            'metode'          => $metode,
            'reff'            => $metode . ' - Pembelian Persediaan (' . $nama_supplier . ') #' . $no_faktur,
            'memo'            => $memo,
        ];
        $this->db->insert('jurnal', $data_jurnal_kredit);

        // 2. Loop Items -> Insert Details & Update Stock
        foreach ($items as $item) {
            $id_barang = $item['id_barang'];
            $qty       = (float)$item['qty'];
            $konversi  = (float)($item['konversi'] ?? 1);
            $harga_beli_satuan = (float)$item['harga']; // harga per satuan yang dipilih
            
            // Hitung Qty Unit Dasar dan HPP (Harga Satuan Dasar)
            $qty_dasar = $qty * $konversi;
            $hpp       = $harga_beli_satuan / $konversi;

            // Insert Detail
            $data_detail = [
                'id_pembelian' => $id_pembelian,
                'id_barang'    => $id_barang,
                'satuan'       => $item['nama_satuan'],
                'konversi'     => $konversi,
                'qty'          => $qty,
                'harga'        => $harga_beli_satuan,
                'no_batch'     => 'B-'.date('ymd'),
                'expired'      => date('Y-12-31'),
            ];
            $this->db->insert('pembelian_detail', $data_detail);

            // Update Stok (tabel stok_detail)
            // Cari apakah di batch yang sama sudah ada (untuk batch simplified ini kita buat batch-per-transaksi)
            $batch_no = 'B-'.date('ymd');
            $cek_stok = $this->db->get_where('stok_detail', [
                'id_barang' => $id_barang,
                'no_batch'  => $batch_no
            ])->row();

            if ($cek_stok) {
                $this->db->where('id', $cek_stok->id);
                $this->db->update('stok_detail', [
                    'qty'        => $cek_stok->qty + $qty_dasar,
                    'harga_beli' => $hpp // Update HPP terbaru
                ]);
            } else {
                $this->db->insert('stok_detail', [
                    'id_barang'  => $id_barang,
                    'id_cabang'  => $this->session->userdata('id_cabang'),
                    'no_batch'   => $batch_no,
                    'qty'        => $qty_dasar,
                    'harga_beli' => $hpp,
                    'expired'    => date('Y-12-31')
                ]);
            }

            // 3. Update Master Barang (HPP & Harga Beli)
            // USER REQUEST: Jika harga beli berubah, HPP dan Harga Beli di master ikut berubah.
            $this->db->where('id', $id_barang);
            $this->db->update('barang', [
                'harga_beli' => $harga_beli_satuan / $konversi, // simpan harga per unit dasar
                'hpp'        => $hpp
            ]);
        }

        $this->Audit_model->log('Tambah Pembelian Batch', 'jurnal', $id_pembelian, 'Pembelian senilai Rp. ' . rupiah($total) . ' (Faktur: ' . $no_faktur . ')');

        echo json_encode(['status' => true, 'message' => 'Transaksi pembelian berhasil disimpan']);
    }
}
