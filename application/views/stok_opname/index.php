<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold text-dark"><i class="fas fa-boxes mr-2"></i> <?= $judul ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item active"><?= $judul ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Filter Card -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; border-left: 5px solid #007bff !important;">
                <div class="card-body">
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <div class="form-group mb-md-0">
                                <label class="text-muted small font-weight-bold text-uppercase"><i class="far fa-calendar-alt mr-1"></i> Tanggal Awal</label>
                                <input type="text" class="form-control datepicker shadow-none border-light" id="tgl_awal" value="<?= date('01/m/Y') ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-md-0">
                                <label class="text-muted small font-weight-bold text-uppercase"><i class="far fa-calendar-check mr-1"></i> Tanggal Akhir</label>
                                <input type="text" class="form-control datepicker shadow-none border-light" id="tgl_akhir" value="<?= date('d/m/Y') ?>">
                            </div>
                        </div>
                        <div class="col-md-6 text-right">
                           <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                <button type="button" class="btn btn-outline-info px-4 border-0 bg-white" id="btnCetakSheet">
                                    <i class="fas fa-print mr-1"></i> Cetak Lembar Opname
                                </button>
                                <button type="button" class="btn btn-primary px-4 border-0" id="btnFilterOpname">
                                    <i class="fas fa-search mr-1"></i> Filter
                                </button>
                           </div>
                            <?php if (has_akses('stok_opname', 'add')): ?>
                                <a href="<?= site_url('stok_opname/add') ?>" class="btn btn-success px-4 shadow-sm ml-2 rounded-pill">
                                    <i class="fas fa-plus mr-1"></i> Opname Baru
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List Card -->
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="tabelStokOpname" class="table table-hover mb-0" width="100%">
                            <thead class="bg-light-gray text-muted small text-uppercase" style="background-color: #f8f9fa;">
                                <tr>
                                    <th width="5%" class="pl-4">No</th>
                                    <th>Tanggal</th>
                                    <th>No Faktur</th>
                                    <th>Keterangan</th>
                                    <th width="15%" class="text-center pr-4">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Filter Cetak Sheet -->
<div class="modal fade" id="modalCetakSheet" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-print mr-2"></i> Cetak Lembar Perhitungan</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-4">Pilih kategori barang yang ingin dicetak untuk memudahkan staff saat melakukan perhitungan fisik di rak toko.</p>
                <div class="form-group">
                    <label class="font-weight-bold small text-muted text-uppercase">Berdasarkan Kategori</label>
                    <select id="id_kategori_cetak" class="form-control select2 shadow-none border-light">
                        <option value="">-- Semua Kategori --</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" id="btnProsesCetak">
                    <i class="fas fa-print mr-1"></i> Mulai Cetak
                </button>
            </div>
        </div>
    </div>
</div>
        </div>
    </section>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetailOpname" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="dataDetailOpname"></div>
    </div>
</div>
