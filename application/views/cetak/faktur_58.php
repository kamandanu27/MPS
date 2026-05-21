<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk 58mm - <?= $penjualan['no_faktur'] ?></title>
    <style>
        body { margin: 0; padding: 0; font-family: 'Courier New', Courier, monospace; font-size: 11px; background-color: #f7f7f7; }
        .receipt { width: 58mm; max-width: 58mm; margin: 0 auto; background: #fff; padding: 5px; box-sizing: border-box; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .separator { border-top: 1px dashed #000; margin: 5px 0; }
        .table { width: 100%; border-collapse: collapse; }
        .table td { vertical-align: top; padding: 1px 0; }
        .right { text-align: right; }
        .left { text-align: left; }
        @media print {
            @page { margin: 0; }
            body { background: transparent; margin: 0; padding: 0; }
            .receipt { margin: 0; margin-top: -15px; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <div class="center">
            <h3 style="margin: 0 0 3px 0; font-size: 24px;">TOKO RAYHAN</h3>
            <p style="margin: 0; font-size: 10px;">Jl. Sunan Gn Jati - Karangreja</p>
        </div>
        
        <div class="separator"></div>
        <table class="table">
            <tr><td>Faktur</td><td>:</td><td><?= $penjualan['no_faktur'] ?></td></tr>
            <tr><td>Tgl</td><td>:</td><td><?= date('d/m/y H:i', strtotime($penjualan['tgl'] . ' ' . date('H:i:s'))) ?></td></tr>
            <tr><td>Kasir</td><td>:</td><td><?= $this->session->userdata('nama') ?></td></tr>
            <tr><td>Knsmn</td><td>:</td><td><?= htmlspecialchars($penjualan['nama_pelanggan']) ?></td></tr>
            <tr><td>Bayar</td><td>:</td><td><?= htmlspecialchars($penjualan['metode']) ?></td></tr>
        </table>
        <div class="separator"></div>

        <table class="table">
            <?php 
            $subtotal = 0;
            foreach ($detail as $d): 
               $sub = $d->harga * $d->qty;
               $subtotal += $sub;
            ?>
            <tr>
                <td colspan="3" class="bold"><?= htmlspecialchars($d->nama_barang) ?></td>
            </tr>
            <tr>
                <td class="left"><?= $d->qty ?>x</td>
                <td class="right"><?= number_format($d->harga, 0, ',', '.') ?></td>
                <td class="right bold"><?= number_format($sub, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="separator"></div>
        <table class="table">
            <tr>
                <td class="bold">Subtotal</td>
                <td class="right bold"><?= number_format($subtotal, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Diskon</td>
                <td class="right"><?= number_format($penjualan['diskon'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td class="bold">Total</td>
                <td class="right bold"><?= number_format($penjualan['kredit'] ?: $penjualan['debit'], 0, ',', '.') ?></td>
            </tr>
            <?php if ($penjualan['mode'] == 'Penjualan' && $penjualan['metode'] != 'Kredit'): ?>
            <tr>
                <td>Tunai</td>
                <td class="right"><?= number_format($penjualan['dibayar'] ?: ($penjualan['debit'] + $penjualan['kembali']), 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Kembali</td>
                <td class="right"><?= number_format($penjualan['kembali'] ?? 0, 0, ',', '.') ?></td>
            </tr>
            <?php endif; ?>

            <?php if ($penjualan['metode'] == 'Kredit'): ?>
            <tr>
                <td colspan="2" class="separator"></td>
            </tr>
            <tr>
                <td class="bold">Sisa Tagihan</td>
                <td class="right bold"><?= number_format($penjualan['hutang_sisa'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td class="bold" style="font-size:10px;">Jatuh Tempo</td>
                <td class="right bold" style="font-size:10px;"><?= isset($penjualan['tgl_jatuh_tempo']) ? date('d/m/y', strtotime($penjualan['tgl_jatuh_tempo'])) : '-' ?></td>
            </tr>
            <?php endif; ?>
        </table>
        
        <div class="separator"></div>
        <div class="center" style="font-size: 10px; margin-top: 5px;">
            Terima kasih atas kunjungan Anda
        </div>
    </div>
</body>
</html>
