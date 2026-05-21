<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kasir extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Penjualan_model');
        $this->load->model('Stok_detail_model');
        $this->load->model('Barang_model');
        $this->load->model('Konversi_model'); // Untuk multi-satuan
        $this->load->model('Pelanggan_model');
        $this->load->model('Penjualan_detail_model');
        $this->load->model('Daftar_akun_model');
        $this->load->model('Audit_model');
        $this->load->helper('tgl_indo');
        $this->load->helper('rupiah');
        $this->load->helper('sync');
        $this->load->helper('alert'); // helper notifikasi swal
    }

    private function cart_id()
    {
        $user_id = $this->session->userdata('user_id');
        return $user_id ?: session_id();
    }

    public function index()
    {
        // cek_shift_buka(); // Removed shift system
        $this->db->where('id_penjualan', $this->cart_id())->delete('penjualan_detail');
        $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => $this->Pengaturan_model->get_data()->nama_toko,
            'list_pelanggan' => $this->Pelanggan_model->tabel()->result()
        ];
        $this->load->view('kasir/add', $data);
    }

    public function ajax_barang()
    {
        $list = $this->Barang_model->tabel()->result();
        $data = [];
        $no = 0;
        foreach ($list as $k) {
            $stok = $k->stok_real ?? 0;

            // Cek apakah ada satuan alternatif (multi-satuan)
            $count_satuan = $this->db->where('id_produk', $k->id)->count_all_results('produk_satuan');
            $badge_satuan = $count_satuan > 0
                ? ' <span class="badge badge-info ml-1" title="Multi Satuan"><i class="fas fa-layer-group"></i> ' . $count_satuan . '</span>'
                : '';

            $no++;
            $row = [];
            $row[] = $no;
            $row[] = htmlspecialchars($k->barcode);
            $row[] = htmlspecialchars($k->nama_barang) . $badge_satuan;
            $row[] = htmlspecialchars($k->nama_kategori);
            $row[] = htmlspecialchars($k->nama_satuan);
            $row[] = 'Rp ' . htmlspecialchars(rupiah($k->harga_jual));
            $row[] = htmlspecialchars($stok);
            $row[] = '<button type="button" class="btn btn-success btn-sm" title="Pilih" onclick="pilihBarangFromRow(\'' . $k->id . '\')">
                    <i class="fas fa-check fa-sm"></i> Pilih
                </button>';

            $data[] = $row;
        }

        echo json_encode([
            'recordsTotal'    => $this->Barang_model->tabel()->num_rows(),
            'recordsFiltered' => $this->Barang_model->tabel()->num_rows(),
            'data'            => $data,
        ]);
    }

    // ===================================================================
    // MULTI-SATUAN: Endpoint baru untuk mengambil semua satuan dari produk
    // Mengembalikan: satuan dasar + semua alternative dari produk_satuan
    // ===================================================================
    public function ajax_get_satuan($id_barang)
    {
        $barang = $this->Barang_model->detail($id_barang)->row_array();
        if (!$barang) {
            echo json_encode(['status' => false, 'satuan' => []]);
            return;
        }

        // Satuan dasar (konversi = 1, harga = harga_jual utama)
        $result = [
            [
                'id'          => 0,          // 0 = satuan dasar
                'nama_satuan' => $barang['nama_satuan'],
                'konversi'    => 1,
                'harga_jual'  => (int) $barang['harga_jual'],
                'is_base'     => true,
            ]
        ];

        // Satuan alternatif dari produk_satuan
        // FUTURE HOOK: Untuk harga bertingkat (price tier), tambahkan logika di sini
        $alternates = $this->Konversi_model->tabel("produk_satuan.id_produk = '$id_barang'")->result_array();
        foreach ($alternates as $alt) {
            $result[] = [
                'id'          => $alt['id'],
                'nama_satuan' => $alt['nama_satuan'],
                'konversi'    => (int) $alt['konversi'],
                'harga_jual'  => (int) $alt['harga_jual'],
                'is_base'     => false,
            ];
        }

        echo json_encode([
            'status'    => true,
            'id_barang' => $id_barang,
            'nama'      => $barang['nama_barang'],
            'barcode'   => $barang['barcode'],
            'hpp'       => $barang['hpp'],
            'satuan'    => $result,
        ]);
    }

    // Endpoint untuk scan barcode: cari produk berdasarkan barcode dan kembalikan id_barang
    // sehingga JS bisa memanggil ajax_get_satuan($id_barang) untuk menampilkan pilihan satuan
    public function ajax_get_satuan_by_barcode($barcode)
    {
        $barcode = trim($barcode);
        $barang = $this->Barang_model->tabel(['barang.barcode' => $barcode])->row_array();
        if (!$barang) {
            echo json_encode(['status' => false]);
            return;
        }
        echo json_encode(['status' => true, 'id_barang' => $barang['id']]);
    }

    public function ajax_detail()
    {
        $cart_id = $this->cart_id();
        $list = $this->Penjualan_detail_model->tabel("penjualan_detail.id_penjualan = " . $this->db->escape($cart_id))->result();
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
                <button type="button" class="btn btn-warning btn-sm btn-icon-xs" title="Pilih" onclick="editBarangFromRow(\'' . $k->id . '\', \'' . addslashes(htmlspecialchars($k->nama_barang)) . '\', \'' . addslashes(htmlspecialchars($k->satuan)) . '\', ' . $k->harga . ', ' . $k->qty . ')">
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

    public function ajax_edit($id)
    {
        echo json_encode($this->Penjualan_model->detail($id)->row_array());
    }

    public function addcart()
    {
        $pattern = ['.', ',', '_', '%'];
        $replace = ['', '', '', ''];

        if ($this->input->post('id_barang')) {
            // Barang dipilih dari modal / POS card click
            $id_barang   = trim($this->input->post('id_barang') ?? '');
            $qty         = (int) ($this->input->post('qty') ?: 1);
            $expired     = $this->input->post('expired') ?: '2025-01-01';
            $no_batch    = $this->input->post('no_batch') ?: 'B001';
            $satuan_post = $this->input->post('satuan');
            if ($satuan_post) {
                // Satuan dikirim eksplisit dari form lama / modal
                $harga_1  = (int) str_replace($pattern, $replace, $this->input->post('harga_jual'));
                $satuan   = $satuan_post;
                $konversi = (int) ($this->input->post('konversi') ?: 1);
                if ($konversi < 1) $konversi = 1;
            } else {
                // Auto-fill satuan dasar dari produk (POS card grid)
                $barang_data = $this->Barang_model->detail($id_barang)->row_array();
                $harga_1     = (int) ($barang_data['harga_jual'] ?? 0);
                $satuan      = $barang_data['nama_satuan'] ?? '-';
                $konversi    = 1;
            }
        } elseif ($this->input->post('kodeBarang') != '') {
            // Scan barcode: pakai satuan dasar produk
            $data_barang = $this->Barang_model->tabel(['barang.barcode' => $this->input->post('kodeBarang')])->row_array();
            if ($data_barang == null) {
                if (ob_get_length()) ob_clean();
                echo json_encode(['status' => false, 'message' => 'Kode Barang Tidak Ditemukan']);
                return;
            }
            $id_barang = $data_barang['id'];
            $harga_1   = (int) $data_barang['harga_jual'];
            $qty       = (int) ($this->input->post('qty') ?: 1);
            $expired   = '2025-01-01';
            $no_batch  = 'B001';
            $satuan    = $data_barang['nama_satuan'];
            $konversi  = 1; // Scan barcode selalu pakai satuan dasar
        } else {
            if (ob_get_length()) ob_clean();
            echo json_encode(['status' => false, 'message' => 'Barang Wajib Dipilih']);
            return;
        }

        // Cek Stok Tersedia (dalam unit DASAR)
        $barang_detail = $this->Barang_model->detail($id_barang)->row_array();
        $stok_tersedia = (int) ($barang_detail['stok_real'] ?? 0);
        // HPP per unit dasar; untuk satuan alternatif, HPP tidak berubah per-unit-dasar
        $hpp_val = $barang_detail ? (int) $barang_detail['hpp'] : 0;

        // Cek apakah item sudah ada di keranjang dengan satuan yang SAMA
        $cek = $this->Penjualan_detail_model->tabel(
            "penjualan_detail.id_barang = '$id_barang'" .
            " AND penjualan_detail.id_penjualan = " . $this->db->escape($this->cart_id()) .
            ' AND penjualan_detail.satuan = "' . $this->db->escape_str($satuan) . '"'
        )->row_array();

        $qty_keranjang_dasar = $cek ? ($cek['qty'] * $cek['konversi']) : 0;
        $qty_baru_dasar      = $qty * $konversi;

        // Validasi Stok: bandingkan dalam unit dasar
        if (($qty_keranjang_dasar + $qty_baru_dasar) > $stok_tersedia) {
            if (ob_get_length()) ob_clean();
            echo json_encode([
                'status'  => false,
                'message' => 'Stok tidak cukup! Tersedia: ' . $stok_tersedia . ' ' . ($barang_detail['nama_satuan'] ?? 'unit') . '. Dibutuhkan: ' . ($qty_keranjang_dasar + $qty_baru_dasar)
            ]);
            return;
        }

        if ($cek == null) {
            // Insert baru dengan satuan dan konversi
            $this->Penjualan_detail_model->insert([
                'id_barang'    => $id_barang,
                'id_penjualan' => $this->cart_id(),
                'satuan'       => $satuan,
                'konversi'     => $konversi,
                'qty'          => $qty,
                'harga'        => $harga_1,
                'expired'      => $expired,
                'no_batch'     => $no_batch,
                'hpp'          => $hpp_val * $konversi, // HPP total per unit satuan alternatif
            ]);
        } else {
            // Update qty pada baris yang sudah ada
            $this->Penjualan_detail_model->addqty([
                'id_barang'    => $id_barang,
                'id_penjualan' => $this->cart_id(),
                'satuan'       => $satuan,
                'qty'          => $cek['qty'] + $qty,
                'harga'        => $harga_1,
                'hpp'          => $hpp_val * $konversi,
            ]);
        }

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    public function editcart()
    {
        if (!$this->input->post('id_modal')) {
            echo json_encode(['status' => false, 'message' => 'Barang Wajib Dipilih']);
            return;
        }

        $id_modal = $this->input->post('id_modal');
        $qty_baru = $this->input->post('qty_modal');

        // Cek data di keranjang
        $cek = $this->Penjualan_detail_model->tabel("penjualan_detail.id = " . $this->db->escape($id_modal) . " AND penjualan_detail.id_penjualan = " . $this->db->escape($this->cart_id()))->row_array();
        if (!$cek) {
            echo json_encode(['status' => false, 'message' => 'Barang tidak ditemukan di keranjang']);
            return;
        }

        // Cek Stok Tersedia
        $barang_stok = $this->Barang_model->detail($cek['id_barang'])->row_array();
        $stok_tersedia = (int) ($barang_stok['stok_real'] ?? 0);

        if ($qty_baru > $stok_tersedia) {
            echo json_encode(['status' => false, 'message' => 'Stok tidak cukup! Tersedia: ' . $stok_tersedia]);
            return;
        }

        $pattern = array(',', '_', '%');
        $replace = array('', '', '');
        $harga_3 = str_replace($pattern, $replace, $this->input->post('harga_jual_modal'));
        $harga_2 = str_replace($pattern, $replace, $harga_3);
        $harga_1 = str_replace($pattern, $replace, $harga_2);

        $data = [
            'id' => $id_modal,
            'harga' => $harga_1,
            'qty' => $qty_baru
        ];
        $this->Penjualan_detail_model->update($data, $id_modal);

        $data_barang = [
            'id' => $cek['id_barang'],
            'harga_jual' => $harga_1
        ];
        $this->Barang_model->update($data_barang, $cek['id_barang']);

        set_swal('success', 'Data berhasil diaupdate');
        echo json_encode(['status' => true]);

    }

    public function show($id)
    {
        $penjualan = $this->Penjualan_model->tabel("jurnal.id = '$id'")->row_array();
        echo '
            <div class="modal-header">
                <h5 class="modal-title">Detail Penjualan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table" width="100%">
                      <tr>
                        <td style="width:15%">No Faktur</td>
                        <td style="width:20%"> : ' . $penjualan['no_faktur'] . '</td>
                        <td style="width:5%"></td>
                        <td style="width:15%">Suplier</td>
                        <td style="width:30%"> : ' . $penjualan['nama_pelanggan'] . '</td>
                      </tr>

                      <tr>
                        <td style="width:15%">Tanggal</td>
                        <td style="width:20%"> : ' . date_indo($penjualan['tgl']) . '</td>
                        <td style="width:5%"></td>
                        <td style="width:15%">Pembayaran</td>
                        <td style="width:30%"> : ' . $penjualan['metode'] . '</td>
                      </tr>

                    </table>

                    <table id="tabelShow" class="table table-bordered">
                    <thead>
                        <tr>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Satuan</th>
                        <th>Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>';
        $grand_total = 0;
        $list = $this->Penjualan_detail_model->tabel("penjualan_detail.id_penjualan = '$id'")->result();
        foreach ($list as $k) {
            echo '
                            <tr>
                                <td>' . $k->nama_barang . '</td>
                                <td>' . rupiah($k->harga) . '</td>
                                <td>' . $k->qty . '</td>
                                <td>' . $k->satuan . '</td>
                                <td>' . rupiah($k->harga * $k->qty) . '</td>
                            </tr>
                        ';
            $grand_total = $grand_total + ($k->harga * $k->qty);
        }
        echo '
                    </tbody>
                    <tfoot>
                        <tr>
                        <th colspan="4"></th>
                        <th>' . rupiah($grand_total) . '</th>
                        </tr>
                    </tfoot>

                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" title="Hapus" onclick="deletepenjualan(\'' . $id . '\')">
                    <i class="fas fa-trash-alt fa-sm"></i> Hapus
                </button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Tutp</button>
            </div>

            <script>
                $("#tabelShow").DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": false,
                    "ordering": false,
                    "info": false,
                    "responsive": false,
                    "autoWidth": false,
                    "destroy": true,
                    "pageLength": 10
                });
            </script>
        ';
    }

    public function ajax_delete_barang($id)
    {
        $this->Penjualan_detail_model->delete_barang($id, $this->cart_id());
        echo json_encode(['status' => true]);
    }

    // ===================================================================
    // POS v2: Clean JSON endpoints for the new product-grid & cart UI
    // ===================================================================

    /** Returns all products with stock and multi-satuan flag */
    public function ajax_products_json()
    {
        try {
            $stok_query = $this->Barang_model->get_stok_query('barang.id');
            $this->db->select('barang.id, barang.nama_barang, barang.barcode, barang.harga_jual, barang.hpp, barang.id_kategori, kategori.nama_kategori, satuan.nama_satuan,
                ' . $stok_query . ' as stok,
                (SELECT COUNT(*) FROM produk_satuan WHERE id_produk = barang.id) as has_multisatuan');
            $this->db->from('barang');
            $this->db->join('kategori', 'barang.id_kategori = kategori.id', 'left');
            $this->db->join('satuan', 'barang.id_satuan = satuan.id', 'left');
            $this->db->where('barang.is_deleted', 0);
            $this->db->order_by('barang.nama_barang', 'ASC');
            // $this->db->limit(500); // Optional: prevent huge payloads
            $result = $this->db->get()->result_array();
            
            if (ob_get_length()) ob_clean();
            echo json_encode(['status' => true, 'data' => $result]);
        } catch (Exception $e) {
            if (ob_get_length()) ob_clean();
            echo json_encode(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /** Returns category list */
    public function ajax_categories_json()
    {
        $this->db->select('kategori.id, kategori.nama_kategori');
        $this->db->from('kategori');
        $this->db->order_by('kategori.nama_kategori', 'ASC');
        $result = $this->db->get()->result_array();
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true, 'data' => $result]);
    }

    /** Returns current cart items as clean JSON, including all satuan options per item */
    public function ajax_detail_json()
    {
        $cart_id = $this->cart_id();
        $list = $this->Penjualan_detail_model->tabel("penjualan_detail.id_penjualan = " . $this->db->escape($cart_id))->result();
        $items    = [];
        $subtotal = 0;

        foreach ($list as $k) {
            $barang = $this->Barang_model->detail($k->id_barang)->row_array();
            if (!$barang) continue; // Skip if product not found (safety)

            $base_satuan = $barang['nama_satuan'] ?? 'Pcs';
            $base_harga  = (int) ($barang['harga_jual'] ?? 0);

            // Build satuan options: base first, then alternates
            $satuan_options = [
                [
                    'value'    => '0',
                    'label'    => $base_satuan,
                    'nama_satuan' => $base_satuan,
                    'konversi' => 1,
                    'harga'    => $base_harga,
                    'selected' => ($k->satuan == $base_satuan && (int) $k->konversi == 1),
                ]
            ];

            $alternates = $this->Konversi_model->tabel("produk_satuan.id_produk = '$k->id_barang'")->result_array();
            foreach ($alternates as $alt) {
                $satuan_options[] = [
                    'value'    => $alt['id'],
                    'label'    => $alt['nama_satuan'] . ' (1=' . $alt['konversi'] . ' unit)',
                    'nama_satuan' => $alt['nama_satuan'],
                    'konversi' => (int) $alt['konversi'],
                    'harga'    => (int) $alt['harga_jual'],
                    'selected' => ($k->satuan == $alt['nama_satuan'] && (int) $k->konversi == (int) $alt['konversi']),
                ];
            }

            // Fallback: select base if nothing matched
            $any = array_filter($satuan_options, function($o) { return $o['selected']; });
            if (empty($any)) {
                $satuan_options[0]['selected'] = true;
            }

            $item_subtotal = $k->harga * $k->qty;
            $subtotal += $item_subtotal;

            $items[] = [
                'id'             => $k->id,
                'id_barang'      => $k->id_barang,
                'nama_barang'    => $k->nama_barang,
                'satuan'         => $k->satuan,
                'konversi'       => $k->konversi,
                'qty'            => $k->qty,
                'harga'          => $k->harga,
                'subtotal'       => $item_subtotal,
                'stok_tersedia'  => (int) ($barang['stok_real'] ?? 0),
                'satuan_options' => $satuan_options,
            ];
        }

        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true, 'items' => $items, 'subtotal' => $subtotal]);
    }

    /** Update satuan of a cart item (and its price/konversi) */
    public function update_cart_satuan()
    {
        $id        = $this->input->post('id');
        $satuan_id = $this->input->post('satuan_id');
        $id_barang = $this->input->post('id_barang');

        if ($satuan_id === "0" || $satuan_id === 0) {
            $barang   = $this->Barang_model->detail($id_barang)->row_array();
            $satuan   = $barang['nama_satuan'] ?? 'Pcs';
            $konversi = 1;
            $harga    = (int) ($barang['harga_jual'] ?? 0);
        } else {
            $ps = $this->db->get_where('produk_satuan', ['id' => $satuan_id])->row_array();
            if (!$ps) {
                echo json_encode(['status' => false, 'message' => 'Satuan tidak ditemukan']);
                return;
            }
            $satuan   = $ps['nama_satuan'];
            $konversi = (int) $ps['konversi'];
            $harga    = (int) $ps['harga_jual'];
        }

        $this->db->where('id', $id);
        $this->db->where('id_penjualan', $this->cart_id());
        $this->db->update('penjualan_detail', [
            'satuan'   => $satuan,
            'konversi' => $konversi,
            'harga'    => $harga,
        ]);
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    /** Update qty of a cart item */
    public function update_cart_qty()
    {
        $id  = $this->input->post('id');
        $qty = (int) $this->input->post('qty');
        if ($qty < 1) $qty = 1;
        $this->db->where('id', $id);
        $this->db->where('id_penjualan', $this->cart_id());
        $this->db->update('penjualan_detail', ['qty' => $qty]);
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    /** Returns current invoice number as JSON */
    public function nofaktur_json()
    {
        if (ob_get_length()) ob_clean();
        echo json_encode(['no_faktur' => $this->Penjualan_model->get_no_faktur()]);
    }

    /** Clear all items from cart (id_penjualan = 0) */
    public function clear_cart()
    {
        $this->db->where('id_penjualan', $this->cart_id())->delete('penjualan_detail');
        if (ob_get_length()) ob_clean();
        echo json_encode(['status' => true]);
    }

    // ===================================================================
    // PRINT STRUK — Windows Print (thermal 80mm)
    // ===================================================================

    public function ajax_delete_penjualan($id)
    {
        $cek = $this->Penjualan_model->tabel("jurnal.id = '$id'")->row_array();
        if ($cek !== null) {
            $this->Penjualan_model->delete($id);
            $this->Penjualan_model->delete_jurnal($cek['no_faktur']);

            $this->Audit_model->log('Hapus Penjualan', 'jurnal', $id, 'Menghapus data penjualan (No Faktur: ' . $cek['no_faktur'] . ')');

            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false]);
        }
    }

    public function total_penjualan($tgl_awal, $tgl_akhir, $metode)
    {
        if ($metode == 'Semua') {
            $q_metode = '';
        } else {
            $q_metode = ' and jurnal.metode = "' . $metode . '"';
        }

        $penjualan = $this->Penjualan_model->sum('jurnal.tgl between "' . $tgl_awal . '" and "' . $tgl_akhir . '" and jurnal.mode = "Penjualan" ' . $q_metode . '')->row_array();
        if ($penjualan['total'] == null) {
            $total = 0;
        } else {
            $total = rupiah($penjualan['total']);
        }
        echo '
            <h4>Total Penjualan</h4>
            <input type="text" class="form-control text-right" id="grandtotal_rp" name="grandtotal_rp" value="Rp. ' . $total . '" style="font-size: 25px; background-color:rgba(252, 249, 97, 1); color: black;" required="required" autocomplete="off" readonly>
        ';
    }

    public function total_barang()
    {
        $cart_id = $this->cart_id();
        $penjualan = $this->Penjualan_detail_model->sum("penjualan_detail.id_penjualan = " . $this->db->escape($cart_id))->row_array();
        $total_num = $penjualan['total'] ?? 0;
        $total_rp = rupiah($total_num);
        
        echo '
            <div class="card shadow-sm border-0 bg-gradient-success text-white mb-0" style="border-radius: 12px;">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase small font-weight-bold mb-0 opacity-75">Total Bayar</h6>
                        <div class="h2 font-weight-bold mb-0">Rp. ' . $total_rp . '</div>
                    </div>
                    <div class="text-right">
                        <i class="fas fa-shopping-cart fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <input type="hidden" id="totalGrandKasir" name="totalGrandKasir" value="' . $total_rp . '">
        ';
    }

    public function nofaktur()
    {
        $no_faktur = $this->Penjualan_model->get_no_faktur();
        echo '
            <i class="fas fa-file-invoice mr-2 text-primary"></i> ' . $no_faktur . '
            <input type="hidden" id="no_faktur" name="no_faktur" value="' . $no_faktur . '">
        ';
    }

    public function bayarkasir()
    {
        // cek_shift_buka(); // Removed shift system
        if (!$this->input->post('id_pelanggan')) {
            echo json_encode(['status' => false, 'message' => 'Pelanggan Wajib Dipilih']);
            return;
        }

        $id_pelanggan = $this->input->post('id_pelanggan');
        $pel_data = $this->Pelanggan_model->detail($id_pelanggan)->row();
        $nama_pelanggan = $pel_data ? $pel_data->nama_pelanggan : 'Umum';
        $no_faktur = $this->Penjualan_model->get_no_faktur();
        $id_penjualan = generate_uuid();
        $reff_text = 'Penjualan (' . $nama_pelanggan . ') #' . $no_faktur;

        $dibayar = $this->input->post('dibayar') !== null ? (int)$this->input->post('dibayar') : 0;
        $kembali = $this->input->post('kembali') !== null ? (int)$this->input->post('kembali') : 0;

        $cart_id = $this->cart_id();
        $penjualan = $this->Penjualan_detail_model->sum("penjualan_detail.id_penjualan = " . $this->db->escape($cart_id))->row_array();
        if ($penjualan['total'] == null) {
            $total = 0;
        } else {
            $total = $penjualan['total'];
        }

        $penjualan_hpp = $this->Penjualan_detail_model->sumhpp("penjualan_detail.id_penjualan = " . $this->db->escape($cart_id))->row_array();
        if ($penjualan_hpp['total'] == null) {
            $total_hpp = 0;
        } else {
            $total_hpp = $penjualan_hpp['total'];
        }

        if ($total <= 0) {
            echo json_encode(['status' => false, 'message' => 'Keranjang kosong']);
            return;
        }

        $diskon = (int) $this->input->post('diskon_clean');
        $total_net = $total - $diskon;

        if ($this->input->post('metode') == 'Kredit') {
            //debit piutang usaha id_akun 4 / 1003
            $data = [
                'id' => $id_penjualan,
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'debit' => $total_net,
                'hutang_total' => $total_net,
                'hutang_sisa' => $total_net,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1003'),
                'diskon' => $diskon,
                'mode' => 'Penjualan',
                'metode' => $this->input->post('metode'),
                'reff' => $reff_text,
                'tgl_jatuh_tempo' => $this->input->post('tgl_jatuh_tempo')
            ];
            $this->Penjualan_model->insert($data);

            //Kredit penjualan id_akun 9 / 1001
            $data = [
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'kredit' => $total, // Menggunakan harga Gross
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('4001'),
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);

            //Debit diskon penjualan id_akun 11 / 1004 (Jika ada diskon)
            if ($diskon > 0) {
                $data = [
                    'no_faktur' => $no_faktur,
                    'tgl' => $this->input->post('tgl'),
                    'id_mitra' => $this->input->post('id_pelanggan'),
                    'debit' => $diskon,
                    'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('4003'),
                    'mode' => 'Diskon',
                    'reff' => 'Diskon ' . $reff_text,
                ];
                $this->Penjualan_model->insert($data);
            }

            //debit hpp id_akun 20 / 1004
            $data = [
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'debit' => $total_hpp,
                'hutang_total' => 0,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('5004'),
                'mode' => 'HPP',
                'metode' => $this->input->post('metode'),
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);

            //Kredit persediaan barang id_akun 5 / 1001
            $data = [
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'kredit' => $total_hpp,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1004'),
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);

        } elseif ($this->input->post('metode') == 'Transfer') {
            //debit Bank id_akun 3 / 1004
            $data = [
                'id' => $id_penjualan,
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'debit' => $total_net,
                'hutang_total' => 0,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1002'),
                'diskon' => $diskon,
                'mode' => 'Penjualan',
                'metode' => $this->input->post('metode'),
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);

            //Kredit penjualan id_akun 9 / 1001
            $data = [
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'kredit' => $total, // Menggunakan harga Gross
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('4001'),
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);

            //Debit diskon penjualan id_akun 11 / 1004 (Jika ada diskon)
            if ($diskon > 0) {
                $data = [
                    'no_faktur' => $no_faktur,
                    'tgl' => $this->input->post('tgl'),
                    'id_mitra' => $this->input->post('id_pelanggan'),
                    'debit' => $diskon,
                    'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('4003'),
                    'mode' => 'Diskon',
                    'reff' => 'Diskon ' . $reff_text,
                ];
                $this->Penjualan_model->insert($data);
            }

            //debit hpp id_akun 20 / 1004
            $data = [
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'debit' => $total_hpp,
                'hutang_total' => 0,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('5004'),
                'mode' => 'HPP',
                'metode' => $this->input->post('metode'),
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);

            //Kredit persediaan barang id_akun 5 / 1001
            $data = [
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'kredit' => $total_hpp,
                'id_akun' => 5,
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);
        } else {
            //debit kas id_akun 2 / 1004
            $data = [
                'id' => $id_penjualan,
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'debit' => $total_net,
                'hutang_total' => 0,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1001'),
                'diskon' => $diskon,
                'mode' => 'Penjualan',
                'metode' => $this->input->post('metode'),
                'reff' => $reff_text,
                'dibayar' => $dibayar,
                'kembali' => $kembali,
            ];
            $this->Penjualan_model->insert($data);

            //Kredit penjualan id_akun 9 / 1001
            $data = [
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'kredit' => $total, // Menggunakan harga Gross
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('4001'),
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);

            //Debit diskon penjualan id_akun 11 / 1004 (Jika ada diskon)
            if ($diskon > 0) {
                $data = [
                    'no_faktur' => $no_faktur,
                    'tgl' => $this->input->post('tgl'),
                    'id_mitra' => $this->input->post('id_pelanggan'),
                    'debit' => $diskon,
                    'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('4003'),
                    'mode' => 'Diskon',
                    'reff' => 'Diskon ' . $reff_text,
                ];
                $this->Penjualan_model->insert($data);
            }


            //debit hpp id_akun 20 / 1004
            $data = [
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'debit' => $total_hpp,
                'hutang_total' => 0,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('5004'),
                'mode' => 'HPP',
                'metode' => $this->input->post('metode'),
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);

            //Kredit persediaan barang id_akun 5 / 1001
            $data = [
                'no_faktur' => $no_faktur,
                'tgl' => $this->input->post('tgl'),
                'id_mitra' => $this->input->post('id_pelanggan'),
                'kredit' => $total_hpp,
                'id_akun' => $this->Daftar_akun_model->get_id_by_nomor('1004'),
                'reff' => $reff_text,
            ];
            $this->Penjualan_model->insert($data);
        }

        //update stok
        $list = $this->Penjualan_detail_model->tabel("penjualan_detail.id_penjualan = " . $this->db->escape($cart_id))->result();
        foreach ($list as $l) {
            $jumlah = $l->qty * $l->konversi;
            $set_hpp = $l->harga / $l->konversi;

            $cek_stok_detail = $this->Stok_detail_model->tabel("stok_detail.id_barang = '$l->id_barang' and stok_detail.no_batch = '$l->no_batch' and stok_detail.expired = '$l->expired'")->row_array();

            //jika tidak ada di detail stok maka akan insert
            if ($cek_stok_detail == null) {

            } else { //jika ada di detail stok maka akan update
                $data = [
                    'id' => $cek_stok_detail['id'],
                    'qty' => $cek_stok_detail['qty'] - $jumlah
                ];
                $this->Stok_detail_model->update($data);
            }

        }

        $data = [
            'id_penjualan' => $id_penjualan
        ];
        $this->Penjualan_detail_model->update_idpenjualan($data, $cart_id);

        $pelanggan = $this->Pelanggan_model->detail($this->input->post('id_pelanggan'))->row();
        $nama_pelanggan = $pelanggan ? $pelanggan->nama_pelanggan : 'Umum';

        $this->Audit_model->log('Tambah Penjualan', 'jurnal', $id_penjualan, 'Menambah penjualan baru senilai Rp. ' . rupiah($total_net) . ' ke pelanggan ' . $nama_pelanggan . ' (No Faktur: ' . $no_faktur . ')');

        if (ob_get_length())
            ob_clean();
        echo json_encode(['status' => true, 'no_faktur' => $no_faktur]);

    }


}
