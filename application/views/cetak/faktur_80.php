<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk 80mm - <?= $penjualan['no_faktur'] ?></title>
    <style>
        body { margin: 0; padding: 0; font-family: 'Courier New', Courier, monospace; font-size: 13px; background-color: #fff; }
        .receipt { width: 80mm; max-width: 80mm; margin: 0 auto; background: #fff; padding: 5px 10px; box-sizing: border-box; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .separator { border-top: 1px dashed #000; margin: 8px 0; }
        .table { width: 100%; border-collapse: collapse; }
        .table td { vertical-align: top; padding: 2px 0; }
        .right { text-align: right; }
        .left { text-align: left; }
        @media print {
            body { background: transparent; }
            .receipt { margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <div class="center">
            <h2 style="margin: 0 0 5px 0; font-size: 18px;"><?= htmlspecialchars($pengaturan->nama_toko) ?></h2>
            <p style="margin: 0; font-size: 12px;"><?= htmlspecialchars($pengaturan->alamat) ?><br>Telp: <?= htmlspecialchars($pengaturan->telp) ?></p>
        </div>
        
        <div class="separator"></div>
        <table class="table">
            <tr><td width="30%">No. Faktur</td><td width="2%">:</td><td><?= $penjualan['no_faktur'] ?></td></tr>
            <tr><td>Tanggal</td><td>:</td><td><?= date('d M Y H:i', strtotime($penjualan['tgl'] . ' ' . date('H:i:s'))) ?></td></tr>
            <tr><td>Kasir</td><td>:</td><td><?= $this->session->userdata('nama') ?></td></tr>
            <tr><td>Pelanggan</td><td>:</td><td><?= htmlspecialchars($penjualan['nama_pelanggan']) ?></td></tr>
            <tr><td>Jenis Bayar</td><td>:</td><td><?= htmlspecialchars($penjualan['metode']) ?></td></tr>
        </table>
        <div class="separator"></div>

        <table class="table">
            <thead>
                <tr>
                    <th class="left border-bottom" style="border-bottom: 1px dashed #000; padding-bottom: 3px;">Item</th>
                    <th class="right border-bottom" style="border-bottom: 1px dashed #000; padding-bottom: 3px;">Qty</th>
                    <th class="right border-bottom" style="border-bottom: 1px dashed #000; padding-bottom: 3px;">Harga</th>
                    <th class="right border-bottom" style="border-bottom: 1px dashed #000; padding-bottom: 3px;">Total</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $subtotal = 0;
            foreach ($detail as $d): 
               $sub = $d->harga * $d->qty;
               $subtotal += $sub;
            ?>
            <tr>
                <td colspan="4" class="bold" style="padding-top: 5px;"><?= htmlspecialchars($d->nama_barang) ?></td>
            </tr>
            <tr>
                <td></td>
                <td class="right"><?= $d->qty ?> <?= htmlspecialchars($d->satuan) ?></td>
                <td class="right"><?= number_format($d->harga, 0, ',', '.') ?></td>
                <td class="right bold"><?= number_format($sub, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="separator"></div>
        <table class="table" style="width:100%;">
            <tr>
                <td colspan="2"></td>
                <td class="right" width="40%">Subtotal :</td>
                <td class="right bold" width="30%"><?= number_format($subtotal, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td class="right">Diskon :</td>
                <td class="right"><?= number_format($penjualan['diskon'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td class="right bold">Grand Total :</td>
                <td class="right bold" style="font-size: 14px;"><?= number_format($penjualan['kredit'] ?: $penjualan['debit'], 0, ',', '.') ?></td>
            </tr>
            
            <?php if ($penjualan['mode'] == 'Penjualan' && $penjualan['metode'] != 'Kredit'): ?>
            <tr><td colspan="4" class="separator"></td></tr>
            <tr>
                <td colspan="2"></td>
                <td class="right">Tunai :</td>
                <td class="right"><?= number_format($penjualan['dibayar'] ?: ($penjualan['debit'] + $penjualan['kembali']), 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td class="right">Kembali :</td>
                <td class="right"><?= number_format($penjualan['kembali'] ?? 0, 0, ',', '.') ?></td>
            </tr>
            <?php endif; ?>

            <?php if ($penjualan['metode'] == 'Kredit'): ?>
            <tr><td colspan="4" class="separator"></td></tr>
            <tr>
                <td colspan="2"></td>
                <td class="right bold">Sisa Tagihan :</td>
                <td class="right bold"><?= number_format($penjualan['hutang_sisa'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td class="right text-muted" style="font-size:11px;">Jatuh Tempo :</td>
                <td class="right bold" style="font-size:11px;"><?= isset($penjualan['tgl_jatuh_tempo']) ? date('d/m/Y', strtotime($penjualan['tgl_jatuh_tempo'])) : '-' ?></td>
            </tr>
            <?php endif; ?>
        </table>
        
        <div class="separator"></div>
        <div class="center" style="font-size: 11px; margin-top: 10px;">
            <p>Terima kasih atas kunjungan Anda.<br>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
        </div>
    </div>
</body>
</html>
