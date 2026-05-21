<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi - <?= $pengaturan->nama_toko ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 14px; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h3 { margin: 0; text-transform: uppercase; }
        .header p { margin: 5px 0 0 0; font-size: 12px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table td { padding: 5px 0; border-bottom: 1px dotted #ccc; }
        .title { font-weight: bold; padding: 10px 0; border-bottom: 1px solid #000; text-transform: uppercase; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .footer { margin-top: 50px; }
        .sign { float: right; width: 250px; text-align: center; }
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
        <h4 style="margin: 0; text-transform: uppercase;">LAPORAN LABA RUGI</h4>
        <p style="margin: 5px 0;">Periode: <?= date('d M Y', strtotime($tgl_awal)) ?> s/d <?= date('d M Y', strtotime($tgl_akhir)) ?></p>
    </div>

    <table class="table">
        <tr><td colspan="2" class="title">PENDAPATAN</td></tr>
        <?php 
        $total_pendapatan = 0;
        foreach($pendapatan as $p): 
            $total_pendapatan += $p['balance'];
        ?>
        <tr>
            <td style="padding-left: 20px;"><?= $p['nama'] ?></td>
            <td class="right">Rp <?= number_format($p['balance'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr><td class="bold right">TOTAL PENDAPATAN</td><td class="bold right" style="border-top: 2px solid #000; padding-top: 10px;">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></td></tr>

        <tr><td colspan="2"><br></td></tr>
        
        <tr><td colspan="2" class="title">HARGA POKOK PENJUALAN (HPP)</td></tr>
        <?php 
        $total_hpp = 0;
        foreach($hpp as $h): 
            $total_hpp += $h['balance'];
        ?>
        <tr>
            <td style="padding-left: 20px;"><?= $h['nama'] ?></td>
            <td class="right">Rp <?= number_format($h['balance'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr><td class="bold right">TOTAL HPP</td><td class="bold right" style="border-top: 2px solid #000; padding-top: 10px;">Rp <?= number_format($total_hpp, 0, ',', '.') ?></td></tr>

        <tr><td colspan="2" style="background: #eee; height: 30px;"><div style="display: flex; justify-content: space-between; padding: 5px 10px;"><strong>LABA KOTOR (GROSS PROFIT)</strong><strong>Rp <?= number_format($total_pendapatan - $total_hpp, 0, ',', '.') ?></strong></div></td></tr>

        <tr><td colspan="2"><br></td></tr>

        <tr><td colspan="2" class="title">BEBAN / BIAYA OPERASIONAL</td></tr>
        <?php 
        $total_beban = 0;
        foreach($beban as $b): 
            $total_beban += $b['balance'];
        ?>
        <tr>
            <td style="padding-left: 20px;"><?= $b['nama'] ?></td>
            <td class="right">Rp <?= number_format($b['balance'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr><td class="bold right">TOTAL BEBAN USAHA</td><td class="bold right" style="border-top: 2px solid #000; padding-top: 10px;">Rp <?= number_format($total_beban, 0, ',', '.') ?></td></tr>

        <tr><td colspan="2"><br></td></tr>
        
        <?php 
            $laba_bersih = ($total_pendapatan - $total_hpp) - $total_beban;
        ?>
        <tr style="background: #333; color: #fff;">
            <td class="bold py-3" style="font-size: 18px; padding: 15px;"><?= $laba_bersih >= 0 ? "LABA BERSIH PERIODE" : "RUGI BERSIH PERIODE" ?></td>
            <td class="right bold py-3" style="font-size: 18px; padding: 15px;">Rp <?= number_format($laba_bersih, 0, ',', '.') ?></td>
        </tr>
    </table>

    <div class="footer">
        <p style="font-style: italic; font-size: 11px;">Dicetak pada: <?= date('d/m/Y H:i:s') ?> oleh <?= $this->session->userdata('nama') ?></p>
        <div class="sign">
           Dibuat Oleh,<br><br><br><br><br>
           (____________________)<br>
           Admin Akuntansi
        </div>
    </div>
</body>
</html>
