<?php
$data['title'] = 'Master Barang (Multi-Satuan)';
$data['js'] = 'barang.js';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
  <section class="content-header pt-4">
    <div class="container-fluid">
      <div class="row align-items-center mb-4">
        <div class="col-sm-6">
          <h1 class="font-weight-bold text-dark"><i class="fas fa-boxes mr-2 text-primary"></i> Master Inventori</h1>
          <p class="text-muted mb-0">Manajemen stok dan harga multi-satuan minimarket</p>
        </div>
        <div class="col-sm-6 text-md-right mt-3 mt-md-0">
          <?php if (has_akses('barang', 'add')): ?>
            <button class="btn btn-primary shadow-sm rounded-pill px-4" onclick="addBarang()">
              <i class="fas fa-plus-circle mr-1"></i> Tambah Barang
            </button>
            <button class="btn btn-outline-info shadow-sm rounded-pill px-4 ml-1" onclick="importBarang()">
              <i class="fas fa-file-import mr-1"></i> Import Barang
            </button>
            <button class="btn btn-outline-secondary shadow-sm rounded-pill px-4 ml-1" onclick="importKonversi()">
              <i class="fas fa-layer-group mr-1"></i> Import Konversi
            </button>
          <?php endif; ?>
        </div>
      </div>

      <!-- Inventory Stats Cards -->
      <div class="row mb-4">
        <div class="col-lg-3 col-6">
          <div class="card border-0 shadow-sm gradient-primary text-white mb-0 overflow-hidden" style="border-radius: 15px;">
            <div class="card-body py-4 position-relative">
              <div class="stats-icon opacity-25">
                <i class="fas fa-box-open fa-3x"></i>
              </div>
              <h3 class="font-weight-bold mb-1" id="stat-total-barang">-</h3>
              <p class="mb-0 text-white-50">Total Jenis Barang</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="card border-0 shadow-sm gradient-warning text-white mb-0 overflow-hidden" style="border-radius: 15px;">
            <div class="card-body py-4 position-relative">
              <div class="stats-icon opacity-25">
                <i class="fas fa-exclamation-triangle fa-3x"></i>
              </div>
              <h3 class="font-weight-bold mb-1" id="stat-stok-limit">-</h3>
              <p class="mb-0 text-white-50">Stok Hampir Habis</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="card border-0 shadow-sm gradient-success text-white mb-0 overflow-hidden" style="border-radius: 15px;">
            <div class="card-body py-4 position-relative">
              <div class="stats-icon opacity-25">
                <i class="fas fa-layer-group fa-3x"></i>
              </div>
              <h3 class="font-weight-bold mb-1">Multi</h3>
              <p class="mb-0 text-white-50">Satuan Satuan Aktif</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="card border-0 shadow-sm bg-white mb-0 overflow-hidden" style="border-radius: 15px;">
            <div class="card-body py-4 position-relative">
              <div class="stats-icon opacity-10 text-primary">
                <i class="fas fa-chart-line fa-3x"></i>
              </div>
              <h3 class="font-weight-bold mb-1 text-dark">High</h3>
              <p class="mb-0 text-muted">Performance Items</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card shadow-sm border-0" style="border-radius: 15px;">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
          <h3 class="card-title font-weight-bold text-dark">
            <i class="fas fa-list-ul mr-2 text-primary"></i> Daftar Master Barang
          </h3>
          <div class="card-tools">
            <button class="btn btn-light btn-sm border" onclick="limitBarang()" title="Filter Stok Limit">
              <i class="fas fa-filter mr-1"></i> Stok Menipis
            </button>
            <button class="btn btn-light btn-sm border ml-1" onclick="reloadTable()" title="Refresh Data">
              <i class="fas fa-sync-alt"></i>
            </button>
          </div>
        </div>

        <div class="card-body p-0">
          <div class="table-responsive">
            <table id="tabelBarang" class="table table-hover align-middle mb-0" style="width:100%">
              <thead class="bg-light-cyan small text-uppercase text-muted">
                <tr>
                  <th class="border-0 text-center py-3">No</th>
                  <th class="border-0 py-3">Barcode</th>
                  <th class="border-0 py-3">Nama Barang</th>
                  <th class="border-0 py-3">Kategori</th>
                  <th class="border-0 py-3">Satuan Dasar</th>
                  <?php if ($this->session->userdata('role') !== 'kasir'): ?>
                    <th class="border-0 py-3 text-right">Harga Beli</th>
                  <?php endif; ?>
                  <th class="border-0 py-3 text-right">Harga Jual</th>
                  <th class="border-0 py-3 text-center">Stok</th>
                  <th class="border-0 py-3 text-center">Limit</th>
                  <th class="border-0 py-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="small">
                <!-- DataTables Loaded via AJAX -->
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
          <div class="row align-items-center">
            <div class="col-sm-6" id="tabelBarang_info"></div>
            <div class="col-sm-6 text-right" id="tabelBarang_paginate"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<style>
  .gradient-primary { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); }
  .gradient-warning { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); }
  .gradient-success { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); }
  .bg-light-cyan { background-color: #f8fbff; }
  
  .stats-icon {
    position: absolute;
    right: -10px;
    bottom: -10px;
    transform: rotate(-15deg);
  }
  
  .card { overflow: hidden; }
  #tabelBarang thead th { vertical-align: middle; letter-spacing: 0.05rem; }
  .table-hover tbody tr:hover { background-color: #f1f8ff; cursor: pointer; }
  
  .badge { font-weight: 600; }
  .btn-icon-xs { width: 30px; height: 30px; padding: 0; line-height: 28px; text-align: center; border-radius: 8px; }
  
  /* Datatables Custom Style */
  .dataTables_wrapper .dataTables_filter { padding: 1.25rem; }
  .dataTables_wrapper .dataTables_length { padding: 1.25rem; font-size: 0.875rem; color: #6c757d; }
  .paginate_button.page-item.active .page-link { background-color: #4e73df; border-color: #4e73df; }
</style>

<?php $this->load->view('barang/_form_modal'); ?>
<?php $this->load->view('barang/_import_modal'); ?>
<?php $this->load->view('barang/_import_konversi_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>