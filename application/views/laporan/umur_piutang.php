<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold text-dark"><i class="fas fa-history mr-2"></i> <?= $judul ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Header Card for Layout -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 10px;">
                <div class="card-header bg-white pt-4 border-0">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h3 class="font-weight-bold mb-0 text-danger" style="letter-spacing: 1px;">Rincian Umur Piutang</h3>
                            <h5 class="text-muted">Per Tanggal: <?= date('d M Y') ?></h5>
                            <p class="text-sm font-italic">Cabang: <?= $pengaturan->nama_toko ?></p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabelUmurPiutang" class="table table-hover table-bordered table-striped" width="100%">
                            <thead class="bg-gradient-warning text-dark small text-bold">
                                <tr>
                                    <th class="text-center align-middle" width="15%">Nomor #</th>
                                    <th class="text-center align-middle" width="10%">Tanggal</th>
                                    <th class="text-center align-middle" width="20%">Pelanggan</th>
                                    <th class="text-center align-middle" width="10%">Piutang</th>
                                    <th class="text-center align-middle" width="5%">Umur (hr)</th>
                                    <th class="text-center align-middle">1 - 30</th>
                                    <th class="text-center align-middle">31 - 60</th>
                                    <th class="text-center align-middle">61 - 90</th>
                                    <th class="text-center align-middle">91 - 120</th>
                                    <th class="text-center align-middle">> 120</th>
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
                                    <td><?= date_indo($row->tgl) ?></td>
                                    <td><?= $row->nama_pelanggan ?></td>
                                    <td class="text-right"><?= rupiah($row->piutang) ?></td>
                                    <td class="text-center"><?= $row->umur ?></td>
                                    <td class="text-right font-weight-bold <?= $row->range_1 > 0 ? '' : 'text-muted opacity-5' ?>"><?= rupiah($row->range_1) ?></td>
                                    <td class="text-right font-weight-bold <?= $row->range_2 > 0 ? '' : 'text-muted opacity-5' ?>"><?= rupiah($row->range_2) ?></td>
                                    <td class="text-right font-weight-bold <?= $row->range_3 > 0 ? '' : 'text-muted opacity-5' ?>"><?= rupiah($row->range_3) ?></td>
                                    <td class="text-right font-weight-bold <?= $row->range_4 > 0 ? '' : 'text-muted opacity-5' ?>"><?= rupiah($row->range_4) ?></td>
                                    <td class="text-right font-weight-bold <?= $row->range_5 > 0 ? '' : 'text-muted opacity-5' ?>"><?= rupiah($row->range_5) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="3" class="text-center text-uppercase">T O T A L</td>
                                    <td class="text-right"><?= rupiah($total_piutang) ?></td>
                                    <td></td>
                                    <td class="text-right"><?= rupiah($total_r1) ?></td>
                                    <td class="text-right"><?= rupiah($total_r2) ?></td>
                                    <td class="text-right"><?= rupiah($total_r3) ?></td>
                                    <td class="text-right"><?= rupiah($total_r4) ?></td>
                                    <td class="text-right"><?= rupiah($total_r5) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white pt-4 pb-4 border-0 text-right">
                     <a href="<?= site_url('laporan_piutang/cetak') ?>" target="_blank" class="btn btn-warning px-5 shadow-sm font-weight-bold mr-2 text-dark">
                        <i class="fas fa-print mr-1"></i> Cetak Laporan
                     </a>
                </div>
            </div>
        </div>
    </section>
</div>
