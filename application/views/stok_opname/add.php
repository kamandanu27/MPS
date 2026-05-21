<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold text-dark"><i class="fas fa-plus-circle mr-2"></i> <?= $judul ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; border-top: 5px solid #28a745 !important;">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group mb-md-0">
                                        <label class="text-muted small font-weight-bold text-uppercase"><i class="far fa-calendar-alt mr-1"></i> Tanggal Opname</label>
                                        <input type="text" class="form-control datepicker border-light shadow-none" id="tgl_opname" value="<?= date('d/m/Y') ?>">
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group mb-md-0">
                                        <label class="text-muted small font-weight-bold text-uppercase"><i class="fas fa-pencil-alt mr-1"></i> Keterangan / Memo Konteks</label>
                                        <input type="text" class="form-control border-light shadow-none" id="keterangan" placeholder="Contoh: Stok opname berkala gudang utama / audit rak 01">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm border-0" style="border-radius: 12px;">
                        <div class="card-header bg-white pt-4 pb-2 border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold text-muted"><i class="fas fa-list-ol mr-2"></i> Rincian Perhitungan</h3>
                                <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" id="btnCariBarang">
                                    <i class="fas fa-search mr-1"></i> Cari Produk (F1)
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="tabelItemOpname" class="table table-hover mb-0" width="100%">
                                    <thead class="bg-light text-muted small text-uppercase" style="background-color: #f8f9fa;">
                                        <tr>
                                            <th class="pl-4 py-3" width="35%">Nama Barang</th>
                                            <th class="text-center py-3" width="15%">Stok Sistem</th>
                                            <th class="text-center py-3" width="15%">Stok Fisik</th>
                                            <th class="text-center py-3" width="15%">Selisih</th>
                                            <th class="text-center py-3 pr-4" width="10%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyOpname">
                                        <!-- Items dynamicly added here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-light pt-4 pb-4 border-0 text-right">
                             <a href="<?= site_url('stok_opname') ?>" class="btn btn-link text-muted px-4 mr-2 font-weight-bold">Batalkan Penyesuaian</a>
                             <button type="button" class="btn btn-success px-5 shadow-sm font-weight-bold rounded-pill" id="btnSimpanOpname">
                                 <i class="fas fa-check-circle mr-1"></i> Finalisasi & Simpan Stok
                             </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Pencarian Barang -->
<div class="modal fade" id="modalBarangOpname" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Cari Produk</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="listBarangTable" class="table table-hover table-bordered" width="100%">
                        <thead class="bg-light">
                            <tr>
                                <th>Barcode</th>
                                <th>Nama Barang</th>
                                <th>Stok Sistem</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
