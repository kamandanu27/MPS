<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sales Invoice - <?= htmlspecialchars($penjualan['no_faktur']) ?></title>
    <style>
        @media print {
            @page {
                margin: 1cm;
                size: auto;
            }

            body {
                margin: 0;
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
            padding: 4px 5px;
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
    </style>
</head>

<body onload="window.print()">

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width: 50%;">
                <strong
                    style="font-size: 16px; font-style: italic; text-transform: uppercase;"><?= htmlspecialchars($pengaturan->nama_toko ?? '') ?></strong><br>
                <?= nl2br(htmlspecialchars($pengaturan->alamat ?? '')) ?><br>
                <?= htmlspecialchars($pengaturan->telp ?? '') ?>
            </td>
            <td style="width: 50%; padding-left: 20px;">
                Kepada :<br>
                <strong
                    style="font-size: 14px;"><?= $pelanggan ? htmlspecialchars($pelanggan['nama_pelanggan'] ?? '') : 'UMUM' ?></strong><br>
                <?= $pelanggan ? nl2br(htmlspecialchars($pelanggan['alamat'] ?? '')) : '' ?><br>
                <?= $pelanggan ? htmlspecialchars($pelanggan['no_telp'] ?? '') : '' ?>
            </td>
        </tr>
    </table>

    <div class="title-invoice">Sales Invoice</div>

    <?php
    $tgl_inv = strtotime($penjualan['tgl']);
    $tgl_jt = strtotime($penjualan['tgl_jatuh_tempo']);
    $selisih = round(($tgl_jt - $tgl_inv) / 86400);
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
            <td><?= date('d M Y', strtotime($penjualan['tgl_jatuh_tempo'])) ?></td>
        </tr>
        <tr>
            <td>T O P</td>
            <td>:</td>
            <td><strong><?= $selisih == 0 ? 'Cash' : 'Nett ' . $selisih . ' Hari' ?></strong></td>

            <td colspan="3"></td>
        </tr>
    </table>

    <!-- Items -->
    <table class="items-table" style="margin-bottom: 0;">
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
            $subtotal = 0;
            foreach ($detail as $d):
                $harga_master = (isset($d->harga_jual_master) && $d->harga_jual_master > 0) ? $d->harga_jual_master : $d->harga;
                $total_item_gross = $harga_master * $d->qty;
                $subtotal += $total_item_gross;

                $diskon_rp = $harga_master - $d->harga;
                $diskon_pct = ($harga_master > 0 && $diskon_rp > 0) ? round(($diskon_rp / $harga_master) * 100, 2) . '%' : '';
                ?>
                <tr>
                    <td><?= isset($d->kode_barang) ? htmlspecialchars($d->kode_barang) : '' ?></td>
                    <td><?= htmlspecialchars($d->nama_barang ?? '') ?></td>
                    <td class="text-center"><?= $d->qty ?></td>
                    <td class="text-right"><?= rupiah($harga_master) ?></td>
                    <td class="text-center"><?= $diskon_pct ?></td>
                    <td class="text-right"><?= rupiah($total_item_gross) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php
            // add padding if few items
            $rows = count($detail);
            $pad = $rows < 8 ? (8 - $rows) : 0;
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

    <!-- Total Section -->
    <table style="width: 100%; border-collapse: collapse; margin-top: 5px;">
        <tr>
            <td style="width: 68%; vertical-align: top; padding: 5px;">
                <table style="width: 100%;">
                    <tr>
                        <td width="15%" style="vertical-align: top; font-style: italic;">Terbilang</td>
                        <td width="2%" style="vertical-align: top; text-align: center;">:</td>
                        <td style="font-style: italic; padding-bottom:10px;"><?= terbilang($penjualan['debit']) ?>
                            Rupiah</td>
                    </tr>
                </table>
                <div style="font-size: 13px;">
                    Pembayaran Via Transfer Mohon dikirim Ke Rekening<br>
                    <strong>IRWAN RUSWANTO<br>
                        Bank BCA 1341 665 600</strong>
                </div>
            </td>
            <td style="width: 32%; vertical-align: top; padding: 0;">
                <table style="width: 100%; border-collapse: collapse; height: 100%;">
                    <tr>
                        <td style="padding: 5px;">Sub Total</td>
                        <td class="text-right" style="padding: 5px;"><?= rupiah($subtotal) ?></td>
                    </tr>
                    <tr>
                        <?php $diskon_total_pct = ($subtotal > 0 && $penjualan['diskon'] > 0) ? round(($penjualan['diskon'] / $subtotal) * 100, 2) . '%' : ''; ?>
                        <td style="padding: 5px;">Discount <?= $diskon_total_pct ? '(' . $diskon_total_pct . ')' : '' ?>
                        </td>
                        <td class="text-right" style="padding: 5px; border-bottom: 1px solid #000;">
                            <?= ($penjualan['diskon'] > 0) ? rupiah($penjualan['diskon']) : '-' ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; font-weight: bold;">Total Invoice</td>
                        <td class="text-right" style="padding: 5px; font-weight: bold; border-bottom: 3px double #000;">
                            <?= rupiah($penjualan['debit']) ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Signatures -->
    <table style="width: 100%; margin-top: 20px; text-align: center; background: white;">
        <tr>
            <td width="33%">Penerima</td>
            <td width="33%">Pengirim</td>
            <td width="33%">Hormat Kami</td>
        </tr>
        <tr>
            <td colspan="3" height="70"></td>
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

</body>

</html>