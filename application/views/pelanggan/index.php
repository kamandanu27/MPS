<?php
$data['title'] = 'Pelanggan';
$data['js'] = 'pelanggan.js';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<style>
.badge-piutang { font-size: .88rem; font-weight: 600; }
.modal-piutang-detail .modal-content { border-radius: 16px; border: none; box-shadow: 0 12px 40px rgba(0,0,0,.18); overflow: hidden; }
.modal-piutang-detail .modal-header { background: linear-gradient(135deg, #1e3a8a, #2563eb); color: #fff; padding: 18px 24px; border-radius: 0; }
.modal-piutang-detail .modal-header .close { color: #fff; opacity: 1; }
.summary-strip { display: flex; gap: 16px; padding: 14px 20px; background: #f8fafc; border-bottom: 1px solid #e5e7eb; }
.summary-strip .strip-item { flex: 1; background: #fff; border-radius: 10px; padding: 12px 16px; box-shadow: 0 1px 6px rgba(0,0,0,.06); }
.strip-item .strip-label { font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: #6b7280; margin-bottom: 4px; }
.strip-item .strip-val { font-size: 1.1rem; font-weight: 700; }
</style>

<div class="content-wrapper">
  <section class="content-header">

  </section>


  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header d-flex flex-column">
          <h3 class="card-title font-weight-bold">
            <i class="fas fa-users"></i> Data Pelanggan
          </h3>
          <div class="mt-3">
            <?php if (has_akses('pelanggan', 'add')): ?>
              <button class="btn btn-success btn-sm" onclick="addPelanggan()">
                <i class="fas fa-plus"></i> Tambah
              </button>
              <button class="btn btn-info btn-sm" onclick="importPelanggan()">
                <i class="fas fa-file-excel"></i> Impor
              </button>
            <?php endif; ?>
            <button class="btn btn-warning btn-sm" onclick="reloadTable()">
              <i class="fas fa-sync-alt"></i> Refresh
            </button>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
          <table id="tabelPelanggan" class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Kontak</th>
                <th>Alamat &amp; Kota</th>
                <th>Sales</th>
                <th>Piutang</th>
                <th>Aksi</th>
              </tr>
            </thead>
          </table>
          </div>

          <div class="row mt-2">
            <div class="col-sm-6">
              <div id="tabelPelanggan_info" class="dataTables_info"></div>
            </div>
            <div class="col-sm-6 text-right">
              <div id="tabelPelanggan_paginate" class="dataTables_paginate paging_simple_numbers"></div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

<!-- MODAL DETAIL PIUTANG PELANGGAN -->
<!-- MODAL IMPOR PELANGGAN -->
<div class="modal fade" id="modalImportPelanggan" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-file-excel mr-1"></i> Impor Pelanggan dari Excel</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form id="formImportPelanggan" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="alert alert-info py-2">
            <small>
              <i class="fas fa-info-circle mr-1"></i> Format Excel:
              <br>Kolom: <b>Nama pelanggan, alamat, kota, No HP</b> (Dimulai dari baris ke-2)
            </small>
          </div>
          <div class="form-group">
            <label>Pilih File Excel (.xlsx / .xls)</label>
            <input type="file" name="file_excel" class="form-control-file" accept=".xlsx, .xls" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-upload mr-1"></i> Impor Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade modal-piutang-detail" id="modalPiutangPelanggan" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <div style="font-size:.78rem; opacity:.8; margin-bottom:2px;"><i class="fas fa-file-invoice-dollar mr-1"></i>Detail Piutang Pelanggan</div>
          <h5 class="mb-0 font-weight-bold" id="piutangPelangganTitle">-</h5>
        </div>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>

      <div class="summary-strip" id="piutangSummaryStrip" style="display:none;">
        <div class="strip-item">
          <div class="strip-label">Total Tagihan</div>
          <div class="strip-val text-primary" id="stripTotalTagihan">-</div>
        </div>
        <div class="strip-item">
          <div class="strip-label">Sisa Piutang</div>
          <div class="strip-val text-danger" id="stripTotalSisa">-</div>
        </div>
      </div>

      <div class="modal-body p-0">
        <div id="piutangPelangganBody" class="text-center py-5">
          <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
        </div>
      </div>

      <div class="modal-footer">
        <a href="<?= site_url('piutang') ?>" class="btn btn-primary btn-sm">
          <i class="fas fa-external-link-alt mr-1"></i> Buka Menu Piutang
        </a>
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('pelanggan/_form_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>