<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rincian Umur Piutang - <?= $pengaturan->nama_toko ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 13px; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h3 { margin: 0; text-transform: uppercase; color: #800; }
        .header p { margin: 5px 0 0 0; font-size: 11px; color: #555; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { padding: 6px; border: 1px solid #444; }
        .table th { background-color: #ffd966; font-weight: bold; text-align: center; font-size: 12px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .footer { margin-top: 50px; }
        .sign { float: right; width: 200px; text-align: center; }
        @media print {
            @page { size: landscape; margin: 1cm; }
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h3><?= $pengaturan->nama_toko ?></h3>
        <p><?= $pengaturan->alamat ?> | Telp: <?= $pengaturan->telp ?></p>
        <h4 style="margin: 10px 0 0 0; font-weight: bold; color: black; border-top: 1px solid #999; display: inline-block; padding-top: 5px;">LAPORAN RINCIAN UMUR PIUTANG</h4>
    </div>
    
    <div style="text-align: center; margin-bottom: 20px;">
        <p style="margin: 0; font-weight: bold;">Per Tanggal: <?= date('d M Y') ?></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="12%">Nomor #</th>
                <th width="10%">Tanggal</th>
                <th width="18%">Pelanggan</th>
                <th width="10%">Piutang</th>
                <th width="5%">Umur</th>
                <th width="9%">1 - 30</th>
                <th width="9%">31 - 60</th>
                <th width="9%">61 - 90</th>
                <th width="9%">91 - 120</th>
                <th width="9%">> 120</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_piutang = 0; $total_r1 = 0; $total_r2 = 0; $total_r3 = 0; $total_r4 = 0; $total_r5 = 0;
            if(empty($list)): ?>
                <tr><td colspan="10" class="text-center">Tidak ada data piutang</td></tr>
            <?php else:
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
                    <td class="text-center"><?= date('d/m/Y', strtotime($row->tgl)) ?></td>
                    <td><?= $row->nama_pelanggan ?></td>
                    <td class="text-right"><?= number_format($row->piutang, 0, ',', '.') ?></td>
                    <td class="text-center"><?= $row->umur ?> hr</td>
                    <td class="text-right font-weight-bold"><?= $row->range_1 > 0 ? number_format($row->range_1, 0, ',', '.') : '0' ?></td>
                    <td class="text-right font-weight-bold"><?= $row->range_2 > 0 ? number_format($row->range_2, 0, ',', '.') : '0' ?></td>
                    <td class="text-right font-weight-bold"><?= $row->range_3 > 0 ? number_format($row->range_3, 0, ',', '.') : '0' ?></td>
                    <td class="text-right font-weight-bold"><?= $row->range_4 > 0 ? number_format($row->range_4, 0, ',', '.') : '0' ?></td>
                    <td class="text-right font-weight-bold"><?= $row->range_5 > 0 ? number_format($row->range_5, 0, ',', '.') : '0' ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot class="bold bg-light">
            <tr style="background-color: #eee;">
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

    <div class="footer">
        <p style="font-style: italic; font-size: 11px;">Dicetak pada: <?= date('d/m/Y H:i:s') ?> oleh <?= $this->session->userdata('nama') ?></p>
        <div class="sign">
           Dilaporkan Oleh,<br><br><br><br><br>
           (____________________)<br>
           Admin Bagian Keuangan
        </div>
    </div>
</body>
</html>
