<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold text-dark"><i class="fas fa-chart-line mr-2"></i> <?= $judul ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Filter Section -->
            <div class="card shadow-sm border-0 mb-4 rounded-lg">
                <div class="card-body">
                    <form action="<?= site_url('laporan_penjualan_pelanggan') ?>" method="GET" class="row align-items-end">
                        <div class="col-md-3">
                            <label class="small font-weight-bold">Tanggal Awal</label>
                            <input type="text" name="tgl_awal" class="form-control datepicker" value="<?= date('d/m/Y', strtotime($tgl_awal)) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="small font-weight-bold">Tanggal Akhir</label>
                            <input type="text" name="tgl_akhir" class="form-control datepicker" value="<?= date('d/m/Y', strtotime($tgl_akhir)) ?>">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-block px-4 font-weight-bold shadow-sm">
                                <i class="fas fa-filter mr-1"></i> Filter Data
                            </button>
                        </div>
                        <div class="col-md-3">
                            <a href="<?= site_url('laporan_penjualan_pelanggan/index?' . http_build_query($_GET) . '&print=true') ?>" target="_blank" class="btn btn-danger btn-block px-4 font-weight-bold shadow-sm">
                                <i class="fas fa-print mr-1"></i> Cetak Laporan
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Report Header Card -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 10px;">
                <div class="card-header bg-white pt-4 border-0 text-center">
                    <h3 class="font-weight-bold mb-0 text-dark" style="letter-spacing: 1px; color:#800 !important;"><?= $pengaturan->nama_toko ?></h3>
                    <h4 class="font-weight-bold text-danger">Rincian Penjualan per Pelanggan</h4>
                    <h5 class="text-muted">Dari <?= date('d M Y', strtotime($tgl_awal)) ?> s/d <?= date('d M Y', strtotime($tgl_akhir)) ?></h5>
                    <p class="text-sm font-italic">Cabang: <?= $pengaturan->nama_toko ?></p>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabelPenjualanPelanggan" class="table table-sm table-hover table-bordered table-striped" width="100%">
                            <thead class="text-dark small text-bold">
                                <tr style="background-color: #d1ecf1;">
                                    <th class="text-center align-middle py-3" style="min-width: 150px;">Pelanggan</th>
                                    <?php foreach($months as $m): ?>
                                    <th class="text-center align-middle"><?= $m['alias'] ?></th>
                                    <?php endforeach; ?>
                                    <th class="text-center align-middle bg-info text-white">Jumlah</th>
                                    <th class="text-center align-middle bg-dark text-white">AVG</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($list as $row): ?>
                                <tr>
                                    <td class="font-weight-bold"><?= $row->nama_pelanggan ?></td>
                                    <?php 
                                    foreach($months as $m): 
                                        $val = $row->{$m['alias']};
                                    ?>
                                    <td class="text-right"><?= $val > 0 ? rupiah($val) : '0' ?></td>
                                    <?php endforeach; ?>
                                    <td class="text-right font-weight-bold text-info"><?= rupiah($row->jumlah) ?></td>
                                    <td class="text-right font-weight-bold text-dark"><?= rupiah($row->rata_rata) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
