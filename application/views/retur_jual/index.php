<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="font-weight-bold"><i class="fas fa-undo-alt mr-2"></i> <?= $judul ?></h1>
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
        <!-- Filter Card -->
        <div class="col-12">
          <div class="card card-outline card-primary shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pb-0">
              <h3 class="card-title font-weight-bold text-dark"><i class="fas fa-filter mr-2 text-primary"></i> Panel Filter</h3>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="small font-weight-bold text-muted text-uppercase mb-1">Periode Awal</label>
                    <div class="input-group">
                      <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-calendar-alt"></i></span></div>
                      <input type="text" class="form-control datepicker" id="tgl_awal" name="tgl_awal" value="<?= date('01/m/Y') ?>">
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="small font-weight-bold text-muted text-uppercase mb-1">Periode Akhir</label>
                    <div class="input-group">
                      <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-calendar-alt"></i></span></div>
                      <input type="text" class="form-control datepicker" id="tgl_akhir" name="tgl_akhir" value="<?= date('d/m/Y') ?>">
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="small font-weight-bold text-muted text-uppercase mb-1">Jenis Kasir</label>
                    <select class="form-control" id="metode" name="metode">
                      <option value="Semua">-- Semua Jenis --</option>
                      <option value="Retail">Kasir Retail (Tunai)</option>
                      <option value="Tempo">Kasir Tempo (Kredit)</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mt-4">
                  <button class="btn btn-primary btn-block pt-2 pb-2 shadow-sm" id="cariretur_jual">
                    <i class="fas fa-search mr-2"></i> Tampilkan Data
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 mb-3 mt-1" id="total_retur_jual"></div>

        <!-- Table Card -->
        <div class="col-12">
          <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex align-items-center justify-content-between pt-3 pb-3">
              <h3 class="card-title font-weight-bold m-0 text-dark"><i class="fas fa-clipboard-list mr-2 text-primary"></i> Daftar Retur Penjualan</h3>
              <?php if (has_akses('retur_jual', 'add')): ?>
                <a href="<?= base_url('retur_jual/add') ?>" class="btn btn-success btn-sm shadow-sm py-2 px-3 text-uppercase font-weight-bold">
                  <i class="fas fa-plus mr-1"></i> Input Retur Baru
                </a>
              <?php endif; ?>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table id="tabelretur_jual" class="table table-hover table-valign-middle mb-0" style="width:100%">
                  <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                      <th class="border-0 py-3 text-center" width="5%">No</th>
                      <th class="border-0 py-3" width="15%">P. Tanggal</th>
                      <th class="border-0 py-3" width="15%">No. Faktur</th>
                      <th class="border-0 py-3 text-right" width="15%">Total Retur</th>
                      <th class="border-0 py-3 text-center" width="15%">Jenis Kasir</th>
                      <th class="border-0 py-3" width="25%">Konsumen</th>
                      <th class="border-0 py-3 text-center" width="10%">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="text-dark">
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php $this->load->view('retur_jual/_form_modal'); ?>
