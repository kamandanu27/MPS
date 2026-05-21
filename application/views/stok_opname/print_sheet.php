<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lembar Stok Opname - <?= $pengaturan->nama_toko ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #444; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; letter-spacing: 1px; }
        .info { margin-bottom: 15px; display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 8px 5px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        .text-center { text-align: center; }
        .col-check { width: 80px; }
        .footer { margin-top: 30px; }
        .sign { float: right; width: 200px; text-align: center; margin-top: 20px; }
        .sign-placeholder { height: 60px; }
        
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 20px; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>Lembar Perhitungan Stok Fisik (Opname)</h2>
        <div><?= $pengaturan->nama_toko ?> - <?= $pengaturan->alamat ?></div>
    </div>

    <div class="info">
        <div>
            <strong>Kategori:</strong> <?= $kategori_nama ?><br>
            <strong>Tanggal Cetak:</strong> <?= $tgl ?>
        </div>
        <div style="text-align: right;">
            <strong>Petugas:</strong> ____________________
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="120">Barcode</th>
                <th>Nama Barang</th>
                <th width="80">Satuan</th>
                <th width="100">Kategori</th>
                <th class="col-check text-center">Stok Fisik</th>
                <th width="120">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($list_barang as $b): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= $b->barcode ?></td>
                <td><strong><?= $b->nama_barang ?></strong></td>
                <td><?= $b->nama_satuan ?></td>
                <td><?= $b->nama_kategori ?></td>
                <td class="text-center"></td>
                <td></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p><em>* Catatan: Mohon diisi dengan angka perhitungan fisik yang akurat. Gunakan ballpoint hitam.</em></p>
        
        <div class="sign">
            <p>Petugas Penghitung,</p>
            <div class="sign-placeholder"></div>
            <p><strong>( ____________________ )</strong></p>
        </div>
    </div>

    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px;">
        <button onclick="window.history.back()" style="padding: 10px 20px; background: #666; color: white; border: none; cursor: pointer; border-radius: 5px;">Kembali</button>
        <button onclick="window.print()" style="padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 5px;">Cetak Sekarang</button>
    </div>
</body>
</html>
