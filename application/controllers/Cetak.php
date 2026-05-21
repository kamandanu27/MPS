<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cetak extends CI_Controller {

    public function __construct() {
        parent::__construct();
        cek_login();
        $this->load->model('Pengaturan_model');
        $this->load->model('Penjualan_model');
        $this->load->model('Penjualan_detail_model');
        $this->load->model('Pelanggan_model');
        $this->load->helper('rupiah');
        $this->load->helper('tgl_indo');
        $this->load->helper('terbilang'); // Assuming terbilang helper exists or I will create it/use a fallback
    }

    public function faktur($no_faktur, $jenis = null) {
        $pengaturan = $this->Pengaturan_model->get_data();
        if ($jenis == null) {
            $jenis = $pengaturan->ukuran_printer ?? '58';
        }

        $penjualan = $this->Penjualan_model->tabel('jurnal.no_faktur = "'.$no_faktur.'" AND jurnal.mode = "Penjualan"')->row_array();
        
        if(!$penjualan){
            show_error('Data Faktur Tidak Ditemukan.', 404);
            return;
        }

        $detail = $this->Penjualan_detail_model->tabel('penjualan_detail.id_penjualan = \''.$penjualan['id'].'\'')->result();

        $pelanggan = null;
        if ($penjualan['id_mitra']) {
            $pelanggan = $this->Pelanggan_model->detail($penjualan['id_mitra'])->row_array();
        }

        $data = [
            'pengaturan' => $pengaturan,
            'penjualan'  => $penjualan,
            'detail'     => $detail,
            'pelanggan'  => $pelanggan
        ];
        
        if ($jenis == '58') {
            $this->load->view('cetak/faktur_58', $data);
        } else if ($jenis == '80') {
            $this->load->view('cetak/faktur_80', $data);
        } else if ($jenis == 'pdf') {
            $this->load->view('cetak/faktur_pdf', $data);
        } else if ($jenis == 'dotmetrix') {
            $this->load->view('cetak/faktur_dotmetrix', $data);
        } else {
            show_error('Format cetak tidak dikenal.', 400);
        }
    }
    public function faktur_data($no_faktur) {
        $pengaturan = $this->Pengaturan_model->get_data();
        $penjualan = $this->Penjualan_model->tabel('jurnal.no_faktur = "'.$no_faktur.'" AND jurnal.mode = "Penjualan"')->row_array();
        
        if(!$penjualan){
            header('Content-Type: application/json');
            echo json_encode(['status' => false, 'message' => 'Faktur tidak ditemukan']);
            return;
        }

        $detail = $this->Penjualan_detail_model->tabel('penjualan_detail.id_penjualan = \''.$penjualan['id'].'\'')->result();

        $data = [
            'status' => true,
            'pengaturan' => $pengaturan,
            'penjualan'  => $penjualan,
            'detail'     => $detail,
            'kasir'      => $this->session->userdata('nama')
        ];
        
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function faktur_escpos($no_faktur) {
        try {
            $this->load->library('Escpos');
            
            $pengaturan = $this->Pengaturan_model->get_data();
            $penjualan = $this->Penjualan_model->tabel('jurnal.no_faktur = "'.$no_faktur.'" AND jurnal.mode = "Penjualan"')->row_array();
            
            if(!$penjualan){
                throw new Exception('Data Faktur Tidak Ditemukan.');
            }

            $detail = $this->Penjualan_detail_model->tabel('penjualan_detail.id_penjualan = '.$penjualan['id'])->result();
            $kasir = $this->session->userdata('nama');

            // Initialize Printer (Dynamic name from settings)
            $printer_name = $pengaturan->nama_printer ?? "POS-80";
            $connector = new Mike42\Escpos\PrintConnectors\WindowsPrintConnector($printer_name);
            $printer = new Mike42\Escpos\Printer($connector);

            /* Initialize */
            $printer->initialize();

            /* Header */
            $printer->feedReverse(2); // Attempt to pull paper back
            $printer->setLineSpacing(30);
            $printer->setJustification(Mike42\Escpos\Printer::JUSTIFY_CENTER);
            $printer->selectPrintMode(Mike42\Escpos\Printer::MODE_DOUBLE_WIDTH | Mike42\Escpos\Printer::MODE_DOUBLE_HEIGHT | Mike42\Escpos\Printer::MODE_EMPHASIZED);
            $namaToko = str_replace('@', '', strtoupper($pengaturan->nama_toko));
            $printer->text($namaToko . "\n");
            
            $printer->selectPrintMode(); // Reset to normal
            $printer->text($pengaturan->alamat . "\n");
            $printer->text("Telp: " . $pengaturan->telp . "\n");
            $printer->setLineSpacing(); // Reset
            $printer->feed();

            /* Info */
            $printer->setJustification(Mike42\Escpos\Printer::JUSTIFY_LEFT);
            $printer->text("Faktur : " . $penjualan['no_faktur'] . "\n");
            $printer->text("Tanggal: " . date('d M Y H:i', strtotime($penjualan['tgl'])) . "\n");
            $printer->text("Kasir  : " . $kasir . "\n");
            $printer->text("Cust   : " . ($penjualan['nama_pelanggan'] ?: 'Umum') . "\n");
            $printer->text(str_repeat("-", 42) . "\n");

            /* Items */
            $subtotal = 0;
            foreach ($detail as $item) {
                $sub = (float)$item->harga * (float)$item->qty;
                $subtotal += $sub;

                // Item Name
                $printer->setEmphasis(true);
                $printer->text(strtoupper($item->nama_barang) . "\n");
                $printer->setEmphasis(false);

                // Qty x Price     Total
                $qtyStr = $item->qty . " " . ($item->satuan ?: '');
                $priceStr = rupiah($item->harga);
                $totalStr = rupiah($sub);

                $leftPart = "  " . $qtyStr . " x " . $priceStr;
                $rightPart = $totalStr;
                $spaces = 42 - strlen($leftPart) - strlen($rightPart);
                if ($spaces < 1) $spaces = 1;

                $printer->text($leftPart . str_repeat(" ", $spaces) . $rightPart . "\n");
            }

            $printer->text(str_repeat("-", 42) . "\n");

            /* Footer / Totals */
            $printer->text($this->formatRow("Subtotal", rupiah($subtotal)));
            $printer->text($this->formatRow("Diskon", rupiah($penjualan['diskon'] ?: 0)));

            $printer->setEmphasis(true);
            $totalAfterDiscount = $subtotal - (float)($penjualan['diskon'] ?: 0);
            $printer->text($this->formatRow("TOTAL", rupiah($totalAfterDiscount)));
            $printer->setEmphasis(false);

            if ($penjualan['metode'] != 'Kredit') {
                $bayar = (float)($penjualan['dibayar'] ?: $penjualan['total'] ?: 0);
                if ($bayar == 0) $bayar = $totalAfterDiscount + (float)($penjualan['kembali'] ?: 0);

                $printer->text($this->formatRow("Tunai", rupiah($bayar)));
                $printer->text($this->formatRow("Kembali", rupiah($penjualan['kembali'] ?: 0)));
            } else {
                $printer->text($this->formatRow("Sisa Tagihan", rupiah($penjualan['hutang_sisa'] ?: 0)));
                if ($penjualan['tgl_jatuh_tempo']) {
                    $printer->text($this->formatRow("Jatuh Tempo", $penjualan['tgl_jatuh_tempo']));
                }
            }

            $printer->feed();
            $printer->setJustification(Mike42\Escpos\Printer::JUSTIFY_CENTER);
            $printer->text(str_repeat("-", 42) . "\n");
            $printer->text("Terima kasih atas kunjungan Anda\n");
            $printer->text("Barang yang sudah dibeli\n");
            $printer->text("tidak dapat ditukar/dikembalikan\n");
            $printer->feed(6);

            /* Cut */
            $printer->cut();
            $printer->close();

            header('Content-Type: application/json');
            echo json_encode(['status' => true, 'message' => 'Struk berhasil dicetak']);

        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    private function formatRow($label, $value, $width = 42) {
        $spaces = $width - strlen($label) - strlen($value);
        if ($spaces < 1) $spaces = 1;
        return $label . str_repeat(" ", $spaces) . $value . "\n";
    }
}
