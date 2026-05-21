<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="font-weight-bold ml-2"><i class="fas fa-balance-scale mr-2"></i> Neraca Keuangan</h1>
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
          <div class="card card-outline card-primary shadow-sm border-0">
            <div class="card-body py-1">
              <form action="<?= current_url() ?>" method="GET" class="form-inline d-flex justify-content-between my-2">
                <div class="d-flex align-items-center">
                  <div class="form-group mr-3">
                    <label class="mr-2 small font-weight-bold text-uppercase">Posisi Per Tanggal</label>
                    <input type="text" name="tgl" class="form-control form-control-sm datepicker" value="<?= date('d/m/Y', strtotime($tgl)) ?>">
                  </div>
                  <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm">
                    <i class="fas fa-search mr-1"></i> Lihat Neraca
                  </button>
                </div>
                <div>
                   <a href="<?= current_url() ?>?tgl=<?= $tgl ?>&print=true" target="_blank" class="btn btn-outline-danger btn-sm px-4 shadow-sm">
                      <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                   </a>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Neraca Table -->
        <div class="col-12">
          <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 text-center py-4">
               <h4 class="font-weight-bold mb-0"><?= strtoupper($pengaturan->nama_toko) ?></h4>
               <h5 class="mb-1 text-muted">LAPORAN NERACA KEUANGAN</h5>
               <p class="text-muted small">Per Tanggal: <?= date_indo($tgl) ?></p>
            </div>
            <div class="card-body">
              <div class="row">
                <!-- SISI AKTIVA -->
                <div class="col-md-6 border-right">
                   <table class="table table-sm table-borderless table-striped">
                      <thead>
                         <tr class="bg-primary text-white">
                            <th colspan="2" class="py-2 px-3 text-uppercase">AKTIVA / ASET</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php 
                         $total_aset = 0;
                         foreach($aset as $a): 
                           $total_aset += $a['balance'];
                         ?>
                         <tr>
                            <td class="pl-3 small"><?= $a['nomor'] ?> <?= $a['nama'] ?></td>
                            <td class="text-right pr-3 font-weight-bold">Rp <?= number_format($a['balance'], 0, ',', '.') ?></td>
                         </tr>
                         <?php endforeach; ?>
                      </tbody>
                   </table>
                </div>

                <!-- SISI PASIVA (Kewajiban & Modal) -->
                <div class="col-md-6">
                   <table class="table table-sm table-borderless table-striped">
                      <thead>
                         <tr class="bg-secondary text-white">
                            <th colspan="2" class="py-2 px-3 text-uppercase">KEWAJIBAN / HUTANG</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php 
                         $total_kewajiban = 0;
                         foreach($kewajiban as $k): 
                           $total_kewajiban += $k['balance'];
                         ?>
                         <tr>
                            <td class="pl-3 small"><?= $k['nomor'] ?> <?= $k['nama'] ?></td>
                            <td class="text-right pr-3 font-weight-bold">Rp <?= number_format($k['balance'], 0, ',', '.') ?></td>
                         </tr>
                         <?php endforeach; ?>
                      </tbody>

                      <thead>
                         <tr class="bg-dark text-white">
                            <th colspan="2" class="py-2 px-3 text-uppercase mt-2">EKUITAS / MODAL</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php 
                         $total_modal = 0;
                         foreach($modal as $m): 
                           $total_modal += $m['balance'];
                         ?>
                         <tr>
                            <td class="pl-3 small"><?= $m['nomor'] ?> <?= $m['nama'] ?></td>
                            <td class="text-right pr-3 font-weight-bold">Rp <?= number_format($m['balance'], 0, ',', '.') ?></td>
                         </tr>
                         <?php endforeach; ?>
                         <!-- Laba rugi Periode Berjalan -->
                         <tr>
                            <td class="pl-3 small text-info font-italic">Laba/Rugi Periode Berjalan</td>
                            <td class="text-right pr-3 font-weight-bold text-info">Rp <?= number_format($laba_berjalan, 0, ',', '.') ?></td>
                         </tr>
                         <?php $total_modal += $laba_berjalan; ?>
                      </tbody>
                   </table>
                </div>
              </div>

              <!-- TOTAL AKHIR -->
              <div class="row border-top mt-4 pt-3">
                 <div class="col-md-6">
                    <div class="bg-gradient-primary p-3 rounded shadow-sm text-white d-flex justify-content-between align-items-center">
                       <h5 class="font-weight-bold mb-0">TOTAL AKTIVA (ASET)</h5>
                       <h4 class="font-weight-bold mb-0">Rp <?= number_format($total_aset, 0, ',', '.') ?></h4>
                    </div>
                 </div>
                 <div class="col-md-6">
                    <div class="bg-gradient-dark p-3 rounded shadow-sm text-white d-flex justify-content-between align-items-center">
                       <h5 class="font-weight-bold mb-0">TOTAL PASIVA (KEWJ & MDL)</h5>
                       <h4 class="font-weight-bold mb-0">Rp <?= number_format($total_kewajiban + $total_modal, 0, ',', '.') ?></h4>
                    </div>
                 </div>
              </div>
            </div>
            <div class="card-footer bg-white text-muted small px-5 border-top-0 d-flex justify-content-between">
               <span>* Laporan dihasilkan secara otomatis berdasarkan Jurnal Accounting.</span>
               <span class="font-weight-bold <?= abs($total_aset - ($total_kewajiban + $total_modal)) < 1 ? "text-success" : "text-danger" ?>">
                  STATUS: <?= abs($total_aset - ($total_kewajiban + $total_modal)) < 1 ? "<i class='fas fa-check-circle'></i> BALANCE" : "<i class='fas fa-exclamation-triangle'></i> TIDAK SEIMBANG" ?>
               </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
