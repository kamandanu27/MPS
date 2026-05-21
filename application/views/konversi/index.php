<?php
$data['title'] = 'Setting Multi-Satuan';
$data['js'] = 'kkonversi.js';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
  <section class="content-header pt-4">
    <div class="container-fluid">
      <div class="row align-items-center mb-3">
        <div class="col-sm-6">
          <h1 class="font-weight-bold text-dark"><i class="fas fa-layer-group mr-2 text-primary"></i> Setting Multi-Satuan</h1>
          <p class="text-muted">Kelola satuan alternatif dan konversi harga untuk <strong><?= $data_barang['nama_barang'] ?></strong></p>
        </div>
        <div class="col-sm-6 text-right">
          <a href="<?= base_url()?>barang" class="btn btn-outline-secondary shadow-sm rounded-pill px-4">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Master
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- Item Info Sidebar -->
        <div class="col-md-4">
          <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
            <div class="card-header bg-white py-3">
              <h3 class="card-title font-weight-bold"><i class="fas fa-info-circle mr-2 text-info"></i> Detail Barang</h3>
            </div>
            <div class="card-body">
              <div class="text-center mb-4">
                <div class="bg-light d-inline-block p-4 rounded-circle mb-3">
                  <i class="fas fa-box fa-3x text-secondary"></i>
                </div>
                <h5 class="font-weight-bold mb-1"><?= $data_barang['nama_barang'] ?></h5>
                <span class="badge badge-light border"><?= $data_barang['barcode'] ?></span>
              </div>
              
              <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                  <span class="text-muted">Kategori</span>
                  <span class="font-weight-bold"><?= $data_barang['nama_kategori'] ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                  <span class="text-muted">Satuan Dasar</span>
                  <span class="badge badge-primary px-3"><?= $data_barang['nama_satuan'] ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                  <span class="text-muted">Harga Jual (Base)</span>
                  <span class="text-primary font-weight-bold">Rp <?= rupiah($data_barang['harga_jual']) ?></span>
                </li>
              </ul>
              
              <div class="alert alert-info mt-4 mb-0 small border-0 shadow-none">
                <i class="fas fa-lightbulb mr-1"></i> 
                <strong>Tips:</strong> Konversi dihitung berdasarkan jumlah satuan dasar dalam 1 satuan alternatif. 
                Misal: 1 Dus = 40 Pcs, maka isi konversi adalah 40.
              </div>
            </div>
          </div>
        </div>

        <!-- Conversion Table -->
        <div class="col-md-8">
          <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
              <h3 class="card-title font-weight-bold"><i class="fas fa-list mr-2 text-primary"></i> Daftar Konversi Satuan</h3>
              <button class="btn btn-success btn-sm rounded-pill px-3" data-id="<?= $data_barang['id'] ?>" id="addKonversi">
                <i class="fas fa-plus mr-1"></i> Tambah Satuan
              </button>
            </div>

            <div class="card-body p-0">
              <input type="hidden" name="id_barang" id="id_barang" value="<?= $data_barang['id'] ?>">
              
              <div class="table-responsive">
                <table id="tabelKKonversi" class="table table-hover table-valign-middle mb-0" style="width:100%">
                  <thead class="bg-light small text-uppercase text-muted">
                    <tr>
                      <th class="border-0 px-4 py-3">No</th>
                      <th class="border-0 py-3">Nama Satuan</th>
                      <th class="border-0 py-3 text-center">Isi Konversi</th>
                      <th class="border-0 py-3 text-right">Harga Jual</th>
                      <th class="border-0 py-3 text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Loaded via AJAX -->
                  </tbody>
                </table>
              </div>
            </div>
            <div class="card-footer bg-white border-0 py-3">
              <div class="row align-items-center">
                <div class="col-sm-6" id="tabelKKonversi_info"></div>
                <div class="col-sm-6 text-right" id="tabelKKonversi_paginate"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<style>
  #tabelKKonversi thead th { vertical-align: middle; }
  .table-valign-middle td { vertical-align: middle !important; }
  .list-group-item { border-color: rgba(0,0,0,.05); }
  .btn-icon-xs { width: 30px; height: 30px; padding: 0; line-height: 28px; text-align: center; border-radius: 8px; }
  .table-hover tbody tr:hover { background-color: #f8fbff; }
</style>

<?php $this->load->view('konversi/_form_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>