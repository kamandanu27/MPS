<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjualan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        cek_login();
        $this->load->model('Pengaturan_model');
        $this->load->model('Penjualan_model');
        $this->load->model('Penjualan_detail_model');
        $this->load->model('Pelanggan_model');
        $this->load->model('Sales_model');
        $this->load->helper('tgl_indo');
        $this->load->helper('rupiah');
    }

    // List Retail (Tunai)
    public function retail()
    {
        $pengaturan = $this->Pengaturan_model->get_data();
        $pelanggan = $this->Pelanggan_model->tabel()->result();
        $sales = $this->Sales_model->get_all();
        $data = [
            'pengaturan' => $pengaturan,
            'judul' => 'Penjualan Retail',
            'pelanggan' => $pelanggan,
            'sales' => $sales,
            'js' => 'penjualan.js',
            'type' => 'Retail'
        ];
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('penjualan/list', $data);
        $this->load->view('layouts/footer');
    }


    // AJAX: Get Filtered Data
    public function ajax_list()
    {
        $type = $this->input->post('type');
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $id_pel = $this->input->post('id_pelanggan');
        $id_sales = $this->input->post('id_sales');
        $metode = $this->input->post('metode');

        $this->db->select('jurnal.*, pelanggan.nama_pelanggan, sales.nama as nama_sales');
        $this->db->from('jurnal');
        $this->db->join('pelanggan', 'jurnal.id_mitra = pelanggan.id', 'left');
        $this->db->join('sales', 'pelanggan.id_sales = sales.id', 'left');
        $this->db->where('jurnal.mode', 'Penjualan');
        $this->db->where('jurnal.id_cabang', $this->session->userdata('id_cabang'));

        if ($type == 'Retail') {
            if ($metode == 'Tunai') {
                $this->db->where('jurnal.metode', 'Tunai');
            } else if ($metode == 'Transfer') {
                $this->db->where('jurnal.metode', 'Transfer');
            } else {
                $this->db->where_in('jurnal.metode', ['Tunai', 'Transfer']);
            }
        } else {
            $this->db->where('jurnal.metode', 'Kredit');
        }

        if ($tgl_awal)
            $this->db->where('jurnal.tgl >=', $tgl_awal);
        if ($tgl_akhir)
            $this->db->where('jurnal.tgl <=', $tgl_akhir);
        if ($id_pel)
            $this->db->where('jurnal.id_mitra', $id_pel);
        if ($id_sales && $type != 'Retail')
            $this->db->where('pelanggan.id_sales', $id_sales);

        $this->db->order_by('jurnal.tgl', 'DESC');
        $this->db->order_by('jurnal.id', 'DESC');

        $list = $this->db->get()->result();
        $data = [];
        $total_transaksi = 0;

        foreach ($list as $k) {
            $total_net = $k->debit; // Nilai netto setelah diskon yang tersimpan di Debit Jurnal Penjualan
            $total_diskon = $k->diskon;
            $total_bruto = $total_net + $total_diskon;
            $total_transaksi += $total_net;

            $row = [];
            $row[] = '<div class="text-center font-weight-bold">' . date('d/m/Y', strtotime($k->tgl)) . '</div>';

            // Kolom Jatuh Tempo
            $jatuh_tempo = ($k->metode == 'Kredit' && $k->tgl_jatuh_tempo) ? '<span class="badge badge-warning">' . date('d/m/Y', strtotime($k->tgl_jatuh_tempo)) . '</span>' : '-';
            $row[] = '<div class="text-center">' . $jatuh_tempo . '</div>';

            $row[] = '<span class="text-primary font-weight-bold">' . $k->no_faktur . '</span>';
            $metode_badge = $k->metode == 'Tunai' ? ' <span class="badge badge-success small">Tunai</span>' : ' <span class="badge badge-info small">Transfer</span>';
            if ($type != 'Retail') {
                $metode_badge = '';
            }
            $row[] = '<div>' . htmlspecialchars($k->nama_pelanggan) . $metode_badge . '<br><small class="text-muted">Sales: ' . htmlspecialchars($k->nama_sales ?? '-') . '</small></div>';

            $row[] = '<div class="text-right">Rp. ' . number_format($total_bruto, 0, ',', '.') . '</div>';
            $row[] = '<div class="text-right text-danger">Rp. ' . number_format($total_diskon, 0, ',', '.') . '</div>';
            $row[] = '<div class="text-right font-weight-bold text-success">Rp. ' . number_format($total_net, 0, ',', '.') . '</div>';

            $row[] = '<div class="text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary btn-xs shadow-sm mr-1" onclick="viewTransaction(\'' . $k->id . '\')" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-info btn-xs shadow-sm" onclick="cetakFakturQZ(\'' . $k->no_faktur . '\')" title="Cetak Struk">
                                <i class="fas fa-print mr-1"></i> Cetak
                            </button>
                        </div>
                      </div>';
            $data[] = $row;
        }

        echo json_encode([
            'data' => $data,
            'total_transaksi' => 'Rp. ' . number_format($total_transaksi, 0, ',', '.')
        ]);
    }

    public function show($id)
    {
        $penjualan = $this->Penjualan_model->detail($id)->row_array();
        if (!$penjualan) {
            echo "Data tidak ditemukan";
            return;
        }

        echo '
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-shopping-cart mr-2"></i> Detail Penjualan</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 pb-3 border-bottom">
                    <div class="col-md-6 border-right">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td width="35%" class="text-muted small text-uppercase font-weight-bold">No. Faktur</td><td width="65%">: <span class="text-primary font-weight-bold">' . $penjualan['no_faktur'] . '</span></td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Tanggal</td><td>: ' . date_indo($penjualan['tgl']) . '</td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Pembayaran</td><td>: <span class="badge badge-info">' . $penjualan['metode'] . '</span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6 pl-md-4">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><td width="35%" class="text-muted small text-uppercase font-weight-bold">Pelanggan</td><td width="65%">: ' . ($penjualan['nama_pelanggan'] ?: '-') . '</td></tr>
                            <tr><td class="text-muted small text-uppercase font-weight-bold">Jatuh Tempo</td><td>: ' . ($penjualan['tgl_jatuh_tempo'] ? date_indo($penjualan['tgl_jatuh_tempo']) : '-') . '</td></tr>
                        </table>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped table-bordered mb-0" id="tabelShowItems" style="width:100%">
                        <thead class="bg-light small text-uppercase text-muted">
                            <tr>
                                <th class="py-2">Item Barang</th>
                                <th class="py-2 text-right">Harga Satuan</th>
                                <th class="py-2 text-right">Diskon</th>
                                <th class="py-2 text-center" width="10%">Qty</th>
                                <th class="py-2" width="12%">Satuan</th>
                                <th class="py-2 text-right">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody>';

        $items = $this->Penjualan_detail_model->tabel(['id_penjualan' => $id])->result();
        $total_items = 0;
        $total_diskon_item = 0;
        foreach ($items as $item) {
            $diskon_per_item = ($item->harga_jual_master - $item->harga);
            if ($diskon_per_item < 0)
                $diskon_per_item = 0; // Safeguard

            $subtotal = $item->qty * $item->harga;
            $total_items += ($item->qty * $item->harga_jual_master);
            $total_diskon_item += ($diskon_per_item * $item->qty);

            echo '
                            <tr>
                                <td class="font-weight-bold">' . htmlspecialchars($item->nama_barang) . '</td>
                                <td class="text-right">' . rupiah($item->harga_jual_master) . '</td>
                                <td class="text-right text-danger">' . ($diskon_per_item > 0 ? rupiah($diskon_per_item) : '-') . '</td>
                                <td class="text-center font-weight-bold">' . $item->qty . '</td>
                                <td>' . $item->satuan . '</td>
                                <td class="text-right font-weight-bold">' . rupiah($subtotal) . '</td>
                            </tr>';
        }

        // Hitung Diskon dan Pajak jika ada (disimpan di jurnal header)
        $diskon = $penjualan['diskon'];
        $netto = $penjualan['debit']; // Di sistem ini, debit adalah nilai netto yang masuk ke piutang/kas

        echo '
                        </tbody>
                        <tfoot class="bg-light border-top-0">
                            <tr>
                                <th colspan="5" class="text-right text-muted small text-uppercase font-weight-bold py-2">Total Bruto </th>
                                <td class="text-right font-weight-bold py-2">' . rupiah($total_items) . '</td>
                            </tr>';

        if ($total_diskon_item > 0) {
            echo '
                            <tr>
                                <th colspan="5" class="text-right text-muted small text-uppercase font-weight-bold py-2 text-danger">Potongan Harga Item</th>
                                <td class="text-right font-weight-bold text-danger py-2">- ' . rupiah($total_diskon_item) . '</td>
                            </tr>';
        }

        if ($diskon > 0) {
            echo '
                            <tr>
                                <th colspan="5" class="text-right text-muted small text-uppercase font-weight-bold py-2 text-danger">Diskon Nota / Tambahan</th>
                                <td class="text-right font-weight-bold text-danger py-2">- ' . rupiah($diskon) . '</td>
                            </tr>';
        }

        echo '
                            <tr class="bg-primary text-white shadow-sm">
                                <th colspan="5" class="text-right text-uppercase font-weight-bold py-3" style="font-size: 1.1rem">Total Netto</th>
                                <td class="text-right font-weight-bold py-3" style="font-size: 1.1rem">' . rupiah($netto) . '</td>
                            </tr>';

        if ($penjualan['metode'] != 'Kredit') {
            $dibayar_val = $penjualan['dibayar'] ?: ($netto + $penjualan['kembali']);
            echo '
                            <tr class="bg-light">
                                <th colspan="5" class="text-right text-muted small text-uppercase font-weight-bold py-2 text-secondary">Bayar</th>
                                <td class="text-right font-weight-bold py-2 text-dark">' . rupiah($dibayar_val) . '</td>
                            </tr>
                            <tr class="bg-light">
                                <th colspan="5" class="text-right text-muted small text-uppercase font-weight-bold py-2 text-secondary">Kembali</th>
                                <td class="text-right font-weight-bold py-2 text-dark">' . rupiah($penjualan['kembali'] ?: 0) . '</td>
                            </tr>';
        }

        echo '
                        </tfoot>
                    </table>
                </div>
                
                <div class="mt-4 p-3 bg-light rounded border border-dashed">
                    <p class="mb-0 small text-muted font-italic">
                        <i class="fas fa-info-circle mr-1"></i> Data di atas adalah riwayat transaksi yang tersimpan secara permanen di buku besar penjualan.
                    </p>
                </div>
            </div>
            <div class="modal-footer bg-white border-0">
                <button type="button" class="btn btn-primary px-4 shadow-sm" data-dismiss="modal">Tutup</button>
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
}
