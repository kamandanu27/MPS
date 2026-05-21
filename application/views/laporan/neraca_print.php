<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Neraca - <?= $pengaturan->nama_toko ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 14px; margin: 40px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h3 { margin: 0; text-transform: uppercase; }
        .header p { margin: 5px 0 0 0; font-size: 11px; }
        .table { width: 100%; border-collapse: collapse; }
        .table td { padding: 4px 6px; }
        .title { font-weight: bold; background: #f0f0f0; padding: 10px; border-bottom: 1px solid #000; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .footer { margin-top: 40px; }
        .sign { float: right; width: 200px; text-align: center; }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h3><?= $pengaturan->nama_toko ?></h3>
        <p><?= $pengaturan->alamat ?> | Telp: <?= $pengaturan->telp ?></p>
    </div>
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h4 style="margin: 0; text-transform: uppercase;">LAPORAN NERACA</h4>
        <p style="margin: 5px 0;">Per Tanggal: <?= date('d M Y', strtotime($tgl)) ?></p>
    </div>

    <div style="display: flex; gap: 20px;">
        <!-- SISI AKTIVA -->
        <table class="table" style="width: 50%; border: 1px solid #000;">
            <thead>
                <tr><th class="title" colspan="2">AKTIVA (ASET)</th></tr>
            </thead>
            <tbody>
                <?php 
                $total_aset = 0;
                foreach($aset as $a): 
                    $total_aset += $a['balance'];
                ?>
                <tr>
                    <td class="small"><?= $a['nomor'] ?> <?= $a['nama'] ?></td>
                    <td class="right bold">Rp <?= number_format($a['balance'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr><td><br></td><td><br></td></tr>
                <tr><td><br></td><td><br></td></tr>
            </tbody>
            <tfoot>
                <tr style="background: #333; color: #fff;">
                    <td class="bold shadow-sm p-3 py-3" style="padding: 10px;">TOTAL AKTIVA</td>
                    <td class="right bold shadow-sm p-3 py-3" style="padding: 10px;">Rp <?= number_format($total_aset, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- SISI PASIVA -->
        <table class="table" style="width: 50%; border: 1px solid #000;">
            <thead>
                <tr><th class="title" colspan="2" style="background: #ddd;">KEWAJIBAN (HUTANG)</th></tr>
            </thead>
            <tbody>
                <?php 
                $total_kewajiban = 0;
                foreach($kewajiban as $k): 
                    $total_kewajiban += $k['balance'];
                ?>
                <tr>
                    <td class="small"><?= $k['nomor'] ?> <?= $k['nama'] ?></td>
                    <td class="right bold">Rp <?= number_format($k['balance'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                
                <tr><th class="title" colspan="2" style="background: #ddd; border-top: 1px solid #000;">EKUITAS (MODAL)</th></tr>
                <?php 
                $total_modal = 0;
                foreach($modal as $m): 
                    $total_modal += $m['balance'];
                ?>
                <tr>
                    <td class="small"><?= $m['nomor'] ?> <?= $m['nama'] ?></td>
                    <td class="right bold">Rp <?= number_format($m['balance'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td class="small italic">Laba Rugi Periode Berjalan</td>
                    <td class="right bold">Rp <?= number_format($laba_berjalan, 0, ',', '.') ?></td>
                </tr>
                <?php $total_modal += $laba_berjalan; ?>
            </tbody>
            <tfoot>
                <tr style="background: #333; color: #fff;">
                    <td class="bold p-3 py-3" style="padding: 10px;">TOTAL PASIVA</td>
                    <td class="right bold p-3 py-3" style="padding: 10px;">Rp <?= number_format($total_kewajiban + $total_modal, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="footer">
        <p style="font-style: italic; font-size: 11px;">Dicetak pada: <?= date('d/m/Y H:i:s') ?> oleh <?= $this->session->userdata('nama') ?></p>
        <p style="font-weight: bold; font-size: 12px; margin-top: 30px;">
           Status Neraca: <?= abs($total_aset - ($total_kewajiban + $total_modal)) < 1 ? "BALANCE (SEIMBANG)" : "TIDAK SEIMBANG" ?>
        </p>
        <div class="sign">
           Dibuat Oleh,<br><br><br><br><br>
           (____________________)<br>
           Manager Keuangan
        </div>
    </div>
</body>
</html>
