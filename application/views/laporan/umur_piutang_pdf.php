<html>
<head>
    <title>Laporan Rincian Umur Piutang</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h3 { margin: 0; color: #800; text-transform: uppercase; border-bottom: 2px solid #800; display: inline-block; padding-bottom: 5px; }
        .header p { margin: 5px 0; color: #666; font-size: 9pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 6px; font-size: 8pt; }
        th { background-color: #ffd966; color: #333; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bg-light { background-color: #f2f2f2; font-weight: bold; }
        .text-muted { color: #ccc; }
    </style>
</head>
<body>
    <div class="header">
        <h3>Rincian Umur Piutang</h3>
        <p>Per Tgl: <?= date('d M Y') ?></p>
        <p>Cabang: <?= $pengaturan->nama_toko ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%" class="text-center">Nomor #</th>
                <th width="12%" class="text-center">Tanggal</th>
                <th width="18%" class="text-center">Pelanggan</th>
                <th width="10%" class="text-center">Piutang</th>
                <th width="5%" class="text-center">Umur</th>
                <th width="8%" class="text-center">1 - 30</th>
                <th width="8%" class="text-center">31 - 60</th>
                <th width="8%" class="text-center">61 - 90</th>
                <th width="8%" class="text-center">91 - 120</th>
                <th width="8%" class="text-center">> 120</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_piutang = 0; $total_r1 = 0; $total_r2 = 0; $total_r3 = 0; $total_r4 = 0; $total_r5 = 0;
            foreach ($list as $row): 
                $total_piutang += $row->piutang;
                $total_r1 += $row->range_1;
                $total_r2 += $row->range_2;
                $total_r3 += $row->range_3;
                $total_r4 += $row->range_4;
                $total_r5 += $row->range_5;
            ?>
            <tr>
                <td><?= $row->no_faktur ?></td>
                <td><?= date('d/m/Y', strtotime($row->tgl)) ?></td>
                <td><?= $row->nama_pelanggan ?></td>
                <td class="text-right"><?= number_format($row->piutang, 0, ',', '.') ?></td>
                <td class="text-center"><?= $row->umur ?> hr</td>
                <td class="text-right"><?= $row->range_1 > 0 ? number_format($row->range_1, 0, ',', '.') : '0' ?></td>
                <td class="text-right"><?= $row->range_2 > 0 ? number_format($row->range_2, 0, ',', '.') : '0' ?></td>
                <td class="text-right"><?= $row->range_3 > 0 ? number_format($row->range_3, 0, ',', '.') : '0' ?></td>
                <td class="text-right"><?= $row->range_4 > 0 ? number_format($row->range_4, 0, ',', '.') : '0' ?></td>
                <td class="text-right"><?= $row->range_5 > 0 ? number_format($row->range_5, 0, ',', '.') : '0' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="bg-light">
            <tr>
                <td colspan="3" class="text-center">T O T A L</td>
                <td class="text-right"><?= number_format($total_piutang, 0, ',', '.') ?></td>
                <td></td>
                <td class="text-right"><?= number_format($total_r1, 0, ',', '.') ?></td>
                <td class="text-right"><?= number_format($total_r2, 0, ',', '.') ?></td>
                <td class="text-right"><?= number_format($total_r3, 0, ',', '.') ?></td>
                <td class="text-right"><?= number_format($total_r4, 0, ',', '.') ?></td>
                <td class="text-right"><?= number_format($total_r5, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
