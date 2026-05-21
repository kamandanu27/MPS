<?php
$item_count_total = count($detail);
// Determine layout and paging configurations
if ($item_count_total < 9) {
    // Single page, half-page layout
    $page_chunks = [$detail];
    $target_rows_per_page = [6];
    $paper_height = "139mm";
    $wrapper_height = "120mm";
} else {
    // Multi-page, full-page layout
    $paper_height = "279mm";
    $wrapper_height = "245mm";
    $page_chunks = array_chunk($detail, 30);
    $total_pages = count($page_chunks);
    
    // Default rows for all pages
    $target_rows_per_page = array_fill(0, $total_pages, 30);
    // Last page target rows (user wants it full page but slightly less rows might be better to fit footer)
    // However the user says "target_rows = 29" in their current code. Let's use 29 for the last page.
    $target_rows_per_page[$total_pages - 1] = 29;
}
$total_hal = count($page_chunks);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sales Invoice - <?= htmlspecialchars($penjualan['no_faktur']) ?></title>
    <style>
        @media print {
            @page {
                margin: 0.5cm 1cm;
                size: 216mm 279mm portrait;
            }

            body {
                margin: 0;
            }

            .page-sheet {
                page-break-after: always;
            }

            .page-sheet:last-child {
                page-break-after: auto;
            }
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: top;
            padding: 2px 5px;
        }

        .title-invoice {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 15px 0;
        }

        .items-table {
            border: 1px solid #000;
        }

        .items-table th,
        .items-table td {
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            padding: 2px 5px;
        }

        .items-table th {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            text-align: center;
        }

        .items-table .bottom-border {
            border-bottom: 1px solid #000;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .font-weight-bold {
            font-weight: bold;
        }

        .page-num {
            text-align: right;
            font-size: 11px;
            font-style: italic;
            color: #555;
            margin-bottom: 5px;
        }
    </style>
</head>

<body onload="window.print()">

    <?php foreach ($page_chunks as $idx => $chunk): 
        $current_hal = $idx + 1;
        $is_last_page = ($current_hal == $total_hal);
        $target_rows = $target_rows_per_page[$idx];
    ?>
    <div class="page-sheet" style="min-height: <?= $wrapper_height ?>; position: relative; display: flex; flex-direction: column;">
        
        <div style="flex: 1;">
            <?php if ($total_hal > 1): ?>
                <div class="page-num">Halaman <?= $current_hal ?> dari <?= $total_hal ?></div>
            <?php endif; ?>

            <!-- Header -->
            <table class="header-table">
                <tr>
                    <td style="width: 40%;">
                        <strong style="font-size: 18px; font-style: italic; text-transform: uppercase;">
                            <?= htmlspecialchars($pengaturan->nama_toko ?? '') ?>
                        </strong><br>
                        <?= nl2br(htmlspecialchars($pengaturan->alamat ?? '')) ?><br>
                        <?= htmlspecialchars($pengaturan->telp ?? '') ?>
                    </td>
                    <td style="width: 20%;"></td>
                    <td style="width: 40%; padding-left: 20px;">
                        Kepada :<br>
                        <strong style="font-size: 14px;">
                            <?= $pelanggan ? htmlspecialchars($pelanggan['nama_pelanggan'] ?? '') : 'UMUM' ?>
                        </strong><br>
                        <?= $pelanggan ? nl2br(htmlspecialchars($pelanggan['alamat'] ?? '')) : '' ?><br>
                        <?= $pelanggan ? htmlspecialchars($pelanggan['no_telp'] ?? '') : '' ?>
                    </td>
                </tr>
            </table>

            <div class="title-invoice">Sales Invoice</div>

            <?php
            $tgl_inv = strtotime($penjualan['tgl']);
            if (!empty($penjualan['tgl_jatuh_tempo'])) {
                $tgl_jt = strtotime($penjualan['tgl_jatuh_tempo']);
                $selisih = round(($tgl_jt - $tgl_inv) / 86400);
                $tgl_jt_str = date('d M Y', $tgl_jt);
                $top_str = 'Nett ' . $selisih . ' Hari';
            } else {
                $selisih = 0;
                $tgl_jt_str = '-';
                $top_str = 'Cash';
            }
            ?>

            <table class="header-table" style="margin-bottom: 5px; border-bottom: 1px solid #ccc;">
                <tr>
                    <td width="15%">Tanggal</td>
                    <td width="2%">:</td>
                    <td width="33%"><?= date('d M Y', strtotime($penjualan['tgl'])) ?></td>

                    <td width="15%">Salesman</td>
                    <td width="2%">:</td>
                    <td width="33%"><?= $pelanggan ? htmlspecialchars($pelanggan['nama_sales'] ?? '') : '-' ?></td>
                </tr>
                <tr>
                    <td>Nomor Invoice</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($penjualan['no_faktur'] ?? '') ?></td>

                    <td>Tgl Jatuh Tempo</td>
                    <td>:</td>
                    <td><?= $tgl_jt_str ?></td>
                </tr>
                <tr>
                    <td>T O P</td>
                    <td>:</td>
                    <td><strong><?= $top_str ?></strong></td>
                    <td colspan="3"></td>
                </tr>
            </table>

            <!-- Items -->
            <table class="items-table" style="margin-bottom: 0; padding: 2px;">
                <thead>
                    <tr>
                        <th width="15%">Kode Barang</th>
                        <th width="45%">Nama Barang</th>
                        <th width="8%">Qty</th>
                        <th width="12%">Harga</th>
                        <th width="8%">Disc</th>
                        <th width="12%">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $subtotal_on_this_page = 0; // Cumulative logic might needed, but user just wants totals at the end
                    foreach ($chunk as $d):
                        $harga_master = (isset($d->harga_jual_master) && $d->harga_jual_master > 0) ? $d->harga_jual_master : $d->harga;
                        $total_item_gross = $harga_master * $d->qty;
                        $diskon_rp = $harga_master - $d->harga;
                        $subtotal_on_this_page += $total_item_gross - $diskon_rp;
                        $diskon_pct = ($harga_master > 0 && $diskon_rp > 0) ? round(($diskon_rp / $harga_master) * 100, 2) . '%' : '';
                        ?>
                        <tr>
                            <td><?= isset($d->kode_barang) ? htmlspecialchars($d->kode_barang) : '' ?></td>
                            <td><?= htmlspecialchars($d->nama_barang ?? '') ?></td>
                            <td class="text-center"><?= $d->qty ?></td>
                            <td class="text-right"><?= rupiah($harga_master) ?></td>
                            <td class="text-center"><?= $diskon_pct ?></td>
                            <td class="text-right"><?= rupiah($harga_master - $diskon_rp) ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php
                    // add padding to reach bottom of page
                    $current_rows = count($chunk);
                    $pad = $target_rows - $current_rows;
                    if ($pad < 0) $pad = 0;
                    for ($i = 0; $i < $pad; $i++):
                        ?>
                        <tr>
                            <td>&nbsp;</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    <?php endfor; ?>
                    <tr class="bottom-border">
                        <td colspan="6" style="padding: 2px;"></td>
                    </tr>
                </tbody>
            </table>
        </div> <!-- End flex: 1 -->

        <?php if ($is_last_page): ?>
            <?php 
            // Calculate grand subtotal (all items) for the footer
            $grand_subtotal = 0;
            foreach ($detail as $row) {
                 $h_m = (isset($row->harga_jual_master) && $row->harga_jual_master > 0) ? $row->harga_jual_master : $row->harga;
                 $d_r = $h_m - $row->harga;
                 $grand_subtotal += ($h_m * $row->qty) - ($d_r * $row->qty);
            }
            ?>
            <!-- Total Section -->
            <table style="width: 100%; border-collapse: collapse; margin-top: 0px;">
                <tr>
                    <td style="width: 68%; vertical-align: top; padding: 5px;">
                        <table style="width: 100%;">
                            <tr>
                                <td width="15%" style="vertical-align: top; font-style: italic;">Terbilang</td>
                                <td width="2%" style="vertical-align: top; text-align: center;">:</td>
                                <td style="font-style: italic; padding-bottom:10px;">
                                    <?= terbilang($penjualan['debit']) ?> Rupiah
                                </td>
                            </tr>
                        </table>
                        <div style="font-size: 13px;">
                            Pembayaran Via Transfer Mohon dikirim Ke Rekening<br>
                            <strong>IRWAN RUSWANTO<br> Bank BCA 1341 665 600</strong>
                        </div>
                    </td>
                    <td style="width: 32%; vertical-align: top; padding: 0;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="padding: 4px;">Sub Total</td>
                                <td class="text-right" style="padding: 4px;"><?= rupiah($grand_subtotal) ?></td>
                            </tr>
                            <tr>
                                <?php $diskon_total_pct = ($grand_subtotal > 0 && $penjualan['diskon'] > 0) ? round((($grand_subtotal - $penjualan['debit']) / $grand_subtotal) * 100, 2) . '%' : ''; ?>
                                <td style="padding: 4px;">Discount <?= $diskon_total_pct ? '(' . $diskon_total_pct . ')' : '' ?></td>
                                <td class="text-right" style="padding: 4px; border-bottom: 1px solid #000;">
                                    <?= rupiah($penjualan['debit'] - $grand_subtotal) ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 4px; font-weight: bold;">Total Invoice</td>
                                <td class="text-right" style="padding: 4px; font-weight: bold; border-bottom: 3px double #000;">
                                    <?= rupiah($penjualan['debit']) ?>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <!-- Signatures -->
            <table style="width: 100%; margin-top: 15px; text-align: center; background: white;">
                <tr>
                    <td width="33%">Penerima</td>
                    <td width="33%">Pengirim</td>
                    <td width="33%">Hormat Kami</td>
                </tr>
                <tr>
                    <td colspan="3" height="40"></td>
                </tr>
                <tr>
                    <td>
                        <div style="border-bottom: 1px solid #000; width: 60%; margin: 0 auto;"></div>
                        <div style="text-align: left; width: 60%; margin: 0 auto; margin-top: 4px;">Tgl.</div>
                    </td>
                    <td>
                        <div style="border-bottom: 1px solid #000; width: 60%; margin: 0 auto;"></div>
                        <div style="text-align: left; width: 60%; margin: 0 auto; margin-top: 4px;">Tgl.</div>
                    </td>
                    <td>
                        <div style="border-bottom: 1px solid #000; width: 60%; margin: 0 auto;"></div>
                        <div style="text-align: left; width: 60%; margin: 0 auto; margin-top: 4px;">Tgl.</div>
                    </td>
                </tr>
            </table>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>

</body>

</html>