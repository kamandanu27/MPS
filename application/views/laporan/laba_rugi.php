<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="font-weight-bold ml-2"><i class="fas fa-chart-line mr-2"></i> Laporan Laba Rugi</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active"><?= $judul ?></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- Panel Filter -->
        <div class="col-12">
          <div class="card card-outline card-info shadow-sm border-0">
            <div class="card-body">
              <form action="<?= current_url() ?>" method="GET" class="form-inline d-flex justify-content-between">
                <div class="d-flex align-items-center">
                  <div class="form-group mr-3">
                    <label class="mr-2 small font-weight-bold text-uppercase">Periode Dari</label>
                    <input type="text" name="tgl_awal" class="form-control form-control-sm datepicker" value="<?= date('d/m/Y', strtotime($tgl_awal)) ?>">
                  </div>
                  <div class="form-group mr-3">
                    <label class="mr-2 small font-weight-bold text-uppercase">Sampai</label>
                    <input type="text" name="tgl_akhir" class="form-control form-control-sm datepicker" value="<?= date('d/m/Y', strtotime($tgl_akhir)) ?>">
                  </div>
                  <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm">
                    <i class="fas fa-search mr-1"></i> Lihat Laporan
                  </button>
                </div>
                <div>
                  <a href="<?= current_url() ?>?tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>&print=true" target="_blank" class="btn btn-outline-danger btn-sm px-4">
                    <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                  </a>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Laporan Table -->
        <div class="col-12">
          <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 text-center py-4">
               <h4 class="font-weight-bold mb-0"><?= strtoupper($pengaturan->nama_toko) ?></h4>
               <h5 class="mb-1 text-muted">LAPORAN LABA RUGI</h5>
               <p class="text-muted small">Periode: <?= date_indo($tgl_awal) ?> s/d <?= date_indo($tgl_akhir) ?></p>
            </div>
            <div class="card-body px-5 pb-5">
              <table class="table table-sm table-borderless">
                 <!-- PENDAPATAN -->
                 <tr class="bg-light">
                    <td colspan="2" class="font-weight-bold py-2">PENDAPATAN</td>
                 </tr>
                 <?php 
                 $total_pendapatan = 0;
                 foreach($pendapatan as $p): 
                    $total_pendapatan += $p['balance'];
                 ?>
                 <tr>
                    <td class="pl-4"><?= $p['nama'] ?></td>
                    <td class="text-right">Rp <?= number_format($p['balance'], 0, ',', '.') ?></td>
                 </tr>
                 <?php endforeach; ?>
                 <tr class="border-top">
                    <td class="font-weight-bold text-right">TOTAL PENDAPATAN</td>
                    <td class="text-right font-weight-bold border-top" style="border-top: 2px solid #333 !important;">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></td>
                 </tr>

                 <tr><td colspan="2"><br></td></tr>

                 <!-- HPP (Cost of Goods Sold) -->
                 <tr class="bg-light">
                    <td colspan="2" class="font-weight-bold py-2">HARGA POKOK PENJUALAN (HPP)</td>
                 </tr>
                 <?php 
                 $total_hpp = 0;
                 foreach($hpp as $h): 
                    $total_hpp += $h['balance'];
                 ?>
                 <tr>
                    <td class="pl-4"><?= $h['nama'] ?></td>
                    <td class="text-right">Rp <?= number_format($h['balance'], 0, ',', '.') ?></td>
                 </tr>
                 <?php endforeach; ?>
                 <tr class="border-top">
                    <td class="font-weight-bold text-right">TOTAL HPP</td>
                    <td class="text-right font-weight-bold border-top" style="border-top: 2px solid #333 !important;">Rp <?= number_format($total_hpp, 0, ',', '.') ?></td>
                 </tr>

                 <tr class="bg-info text-white">
                    <td class="font-weight-bold text-right py-2">LABA KOTOR (GROSS PROFIT)</td>
                    <td class="text-right font-weight-bold py-2">Rp <?= number_format($total_pendapatan - $total_hpp, 0, ',', '.') ?></td>
                 </tr>

                 <tr><td colspan="2"><br></td></tr>

                 <!-- BEBAN USAHA -->
                 <tr class="bg-light">
                    <td colspan="2" class="font-weight-bold py-2">BEBAN / BIAYA OPERASIONAL</td>
                 </tr>
                 <?php 
                 $total_beban = 0;
                 foreach($beban as $b): 
                    $total_beban += $b['balance'];
                 ?>
                 <tr>
                    <td class="pl-4"><?= $b['nama'] ?></td>
                    <td class="text-right">Rp <?= number_format($b['balance'], 0, ',', '.') ?></td>
                 </tr>
                 <?php endforeach; ?>
                 <tr class="border-top">
                    <td class="font-weight-bold text-right">TOTAL BEBAN USAHA</td>
                    <td class="text-right font-weight-bold border-top" style="border-top: 2px solid #333 !important;">Rp <?= number_format($total_beban, 0, ',', '.') ?></td>
                 </tr>

                 <tr><td colspan="2"><br></td></tr>

                 <?php 
                    $laba_bersih = ($total_pendapatan - $total_hpp) - $total_beban;
                    $bg_laba = $laba_bersih >= 0 ? "bg-success" : "bg-danger";
                 ?>
                 <tr class="<?= $bg_laba ?> text-white">
                    <td class="font-weight-bold text-right py-3" style="font-size: 1.2rem;"><?= $laba_bersih >= 0 ? "LABA (BERSIH) PERIODE" : "RUGI (BERSIH) PERIODE" ?></td>
                    <td class="text-right font-weight-bold py-3" style="font-size: 1.2rem;">Rp <?= number_format($laba_bersih, 0, ',', '.') ?></td>
                 </tr>
              </table>
            </div>
            <div class="card-footer bg-white text-muted small px-5 border-top-0">
               * Laporan dicetak pada: <?= date('d/m/Y H:i') ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
