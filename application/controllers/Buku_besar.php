<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_besar extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        cek_login(); // pastikan user login
        $this->load->model('Pengaturan_model');
        $this->load->model('Kategori_akun_model');
        $this->load->model('Daftar_akun_model');
        $this->load->model('Jurnal_model');
        $this->load->helper('alert');
        $this->load->helper('rupiah');
        $this->load->helper('tgl_indo');
    }

    public function index()
    {
        $data = [
            'pengaturan' => $this->Pengaturan_model->get_data(),
            'judul' => $this->Pengaturan_model->get_data()->nama_toko,
            'list_akun' => $this->Daftar_akun_model->tabel()->result(),
        ];
        $this->load->view('buku_besar/index', $data);
    }

    public function filter()
    {
        $tgl_awal  = tgl_db($this->input->post('tgl_awal'));
        $tgl_akhir = tgl_db($this->input->post('tgl_akhir'));
        $id_akun  = $this->input->post('id_akun');
        $id_akun_safe = $this->db->escape($id_akun);

        $data_akun = $this->Daftar_akun_model->tabel('daftar_akun.id = ' . $id_akun_safe . '')->row_array();


        if ($data_akun['kelompok'] == 'Neraca') {
            $saldo_awal = $data_akun['saldo_awal'];

            // Cek akun khusus berdasarkan nomor_akun atau nama_akun jika ID berubah-ubah (UUID)
            // Namun untuk sementara kita gunakan ID yang dikirim
            $data_sebelumnya = $this->Jurnal_model->tabel('jurnal.tgl < "' . $tgl_awal . '" and jurnal.id_akun = ' . $id_akun_safe . '')->result();

            if ($data_sebelumnya !== null) {
                foreach ($data_sebelumnya as $row) {
                    if ($data_akun['posisi'] == 'Debit') {
                        $saldo_awal = ($saldo_awal + $row->debit) - $row->kredit;
                    } else {
                        $saldo_awal = ($saldo_awal + $row->kredit) - $row->debit;
                    }
                }
            }

        } else {
            $saldo_awal = 0;
        }

        $data = $this->Jurnal_model->tabel('jurnal.tgl between "' . $tgl_awal . '" and "' . $tgl_akhir . '" and jurnal.id_akun = ' . $id_akun_safe . '', 'Asc')->result();

        echo '
            <div class="card-header d-flex flex-column text-center">
                <h3 class="card-title font-weight-bold">
                    Laporan Buku Besar <br> Akun ' . $data_akun['nama_akun'] . '
                </h3>
                <div class="mt-3">
                    
                </div>
                </div>
                <div class="card-body">
                <div class="table-responsive">
                    <table id="tabelbuku_besar" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Debit</th>
                                <th>Kredit</th>
                                <th>Saldo</th>
                            </tr>
                        </thead>
                        <tbody>';
        echo '
                                <tr>
                                    <td></td>
                                    <td>Saldo Awal</td>
                                    <td></td>
                                    <td></td>
                                    <td>' . rupiah($saldo_awal) . '</td>
                                </tr>
                            ';
        $saldo = $saldo_awal;
        foreach ($data as $row) {
            if ($data_akun['posisi'] == 'Debit') {
                $saldo = ($saldo + $row->debit) - $row->kredit;
            } else {
                $saldo = ($saldo + $row->kredit) - $row->debit;
            }

            echo '
                                <tr>
                                    <td>' . date_indo($row->tgl) . '</td>
                                    <td>' . $row->reff . ' <br> ' . $row->memo . '</td>
                                    <td>' . rupiah($row->debit) . '</td>
                                    <td>' . rupiah($row->kredit) . '</td>
                                    <td>' . rupiah($saldo) . '</td>
                                </tr>
                            ';
        }
        echo '
                        </tbody>
                    </table>
                </div>
            </div>
            <script>
                if ($.fn.DataTable.isDataTable("#tabelbuku_besar")) {
                    $("#tabelbuku_besar").DataTable().destroy();
                }
                $("#tabelbuku_besar").DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": false,
                    "info": true,
                    "autoWidth": false,
                    "pageLength": 100,
                    "language": {
                        "url": "https://cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
                    }
                });
            </script>
        ';
    }
}
