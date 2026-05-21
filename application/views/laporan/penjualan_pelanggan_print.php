<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rincian Penjualan per Pelanggan - <?= $pengaturan->nama_toko ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 11px; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; color: #800; font-size: 18px; }
        .header h3 { margin: 5px 0 0 0; text-transform: uppercase; color: #cc0000; font-size: 16px; }
        .header p { margin: 5px 0 0 0; font-size: 11px; color: #444; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { padding: 4px 6px; border: 1px solid #000; }
        .table th { background-color: #f1f8ff; font-weight: bold; text-align: center; font-size: 10.5px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .footer { margin-top: 40px; }
        .sign { float: right; width: 220px; text-align: center; }
        @media print {
            @page { size: landscape; margin: 0.5cm; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2><?= $pengaturan->nama_toko ?></h2>
        <h3>Rincian Penjualan per Pelanggan</h3>
        <p>Dari <?= date('d M Y', strtotime($tgl_awal)) ?> s/d <?= date('d M Y', strtotime($tgl_akhir)) ?></p>
        <p class="text-sm">Cabang: <?= $pengaturan->nama_toko ?></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Pelanggan</th>
                <?php foreach($months as $m): ?>
                <th><?= $m['alias'] ?></th>
                <?php endforeach; ?>
                <th>Jumlah</th>
                <th>AVG</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $row): ?>
            <tr>
                <td class="bold"><?= $row->nama_pelanggan ?></td>
                <?php 
                foreach($months as $m): 
                    $val = $row->{$m['alias']};
                ?>
                <td class="text-right"><?= $val > 0 ? number_format($val, 0, ',', '.') : '0' ?></td>
                <?php endforeach; ?>
                <td class="text-right bold"><?= number_format($row->jumlah, 0, ',', '.') ?></td>
                <td class="text-right bold"><?= number_format($row->rata_rata, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p style="font-style: italic; font-size: 10px;">Dicetak pada: <?= date('d/m/Y H:i:s') ?> oleh <?= $this->session->userdata('nama') ?></p>
        <div class="sign">
           Dilaporkan Oleh,<br><br><br><br><br>
           (____________________)<br>
           Manajer Operasional
        </div>
    </div>
</body>
</html>
