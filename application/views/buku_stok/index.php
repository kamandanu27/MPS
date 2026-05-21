<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold text-dark"><i class="fas fa-history mr-2"></i> <?= $judul ?></h1>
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
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 10px;">
                <div class="card-body py-4">
                    <div class="row align-items-end mx-0">
                        <div class="col-md-4 px-1">
                            <div class="form-group mb-md-0">
                                <label class="text-muted small font-weight-bold text-uppercase">Pilih Produk</label>
                                <select id="id_barang" class="form-control js-example-basic-single" style="width:100%">
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach ($list_barang as $row): ?>
                                        <option value="<?= $row->id ?>"><?= $row->barcode ?> - <?= $row->nama_barang ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 px-1">
                            <div class="form-group mb-md-0">
                                <label class="text-muted small font-weight-bold text-uppercase">Tgl Awal</label>
                                <input type="text" class="form-control datepicker" id="tgl_awal" value="<?= date('01/m/Y') ?>">
                            </div>
                        </div>
                        <div class="col-md-2 px-1">
                            <div class="form-group mb-md-0">
                                <label class="text-muted small font-weight-bold text-uppercase">Tgl Akhir</label>
                                <input type="text" class="form-control datepicker" id="tgl_akhir" value="<?= date('d/m/Y') ?>">
                            </div>
                        </div>
                        <div class="col-md-4 px-1 text-right">
                            <button type="button" class="btn btn-primary px-4 shadow-sm" id="btnFilterStok">
                                <i class="fas fa-search mr-1"></i> Lihat Kartu Stok
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List Card -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 10px;">
                <div class="card-header bg-white pt-4 pb-0 border-0">
                    <h5 class="card-title font-weight-bold text-primary"><i class="fas fa-list-ul mr-2"></i> Rincian Mutasi Barang</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabelBukuStok" class="table table-hover table-bordered table-striped" width="100%">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th width="12%">Tanggal</th>
                                    <th width="15%">No. Faktur</th>
                                    <th width="12%">Tipe</th>
                                    <th width="31%">Memo / Keterangan</th>
                                    <th width="10%" class="text-right">Masuk</th>
                                    <th width="10%" class="text-right">Keluar</th>
                                    <th width="10%" class="text-right">Saldo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td colspan="7" class="text-center py-4 bg-white text-muted italic">Pilih produk dan tanggal terlebih dahulu</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
