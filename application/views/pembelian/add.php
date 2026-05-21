<?php
$data['title'] = 'Tambah Pembelian';
$data['js'] = 'pembelian_excel.js'; // Menggunakan JS baru khusus batch entry
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
  <section class="content-header pt-4">
    <div class="container-fluid">
      <div class="row align-items-center mb-4">
        <div class="col-sm-6">
          <h1 class="font-weight-bold text-dark"><i class="fas fa-cart-plus mr-2 text-primary"></i> Transaksi Pembelian</h1>
          <p class="text-muted mb-0">Input stok barang masuk dengan model spreadsheet</p>
        </div>
        <div class="col-sm-6 text-md-right mt-3 mt-md-0">
          <a href="<?= base_url('pembelian') ?>" class="btn btn-outline-secondary shadow-sm rounded-pill px-4">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Riwayat
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <form id="formPembelianBatch">
        <!-- Header Info -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
          <div class="card-body">
            <div class="row">
              <div class="col-md-3">
                <div class="form-group mb-md-0">
                  <label class="small font-weight-bold text-muted">No. Faktur</label>
                  <input type="text" name="no_faktur" id="no_faktur" class="form-control bg-light font-weight-bold" value="<?= $this->Pembelian_model->get_no_faktur() ?>" readonly>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group mb-md-0">
                  <label class="small font-weight-bold text-muted">Supplier</label>
                  <select name="id_supplier" id="id_supplier" class="form-control select2" required>
                    <option value="">Pilih Supplier</option>
                    <?php foreach ($list_supplier as $s): ?>
                      <option value="<?= $s->id ?>"><?= $s->nama_supplier ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group mb-md-0">
                  <label class="small font-weight-bold text-muted">Tanggal</label>
                  <input type="text" name="tgl" id="tgl" class="form-control datepicker" value="<?= date('d/m/Y') ?>" required>
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group mb-md-0">
                  <label class="small font-weight-bold text-muted">Metode Bayar</label>
                  <select name="metode" id="metode" class="form-control" required>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer">Transfer</option>
                    <option value="Kredit">Kredit / Tempo</option>
                  </select>
                </div>
              </div>
              <div class="col-md-2" id="box_jt" style="display:none;">
                <div class="form-group mb-md-0">
                  <label class="small font-weight-bold text-muted">Jatuh Tempo</label>
                  <input type="text" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo" class="form-control datepicker" value="<?= date('d/m/Y', strtotime('+30 days')) ?>">
                </div>
              </div>
            </div>
            <div class="row mt-3">
               <div class="col-12">
                  <input type="text" name="memo" class="form-control form-control-sm" placeholder="Catatan tambahan (opsional)...">
               </div>
            </div>
          </div>
        </div>

        <!-- Excel-Like Table -->
        <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 15px;">
          <div class="card-header bg-white py-3 border-0">
            <h3 class="card-title font-weight-bold"><i class="fas fa-th-list mr-2 text-primary"></i> Detail Item Pembelian</h3>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-bordered mb-0" id="tableBatchItems">
                <thead class="bg-light-cyan small text-uppercase text-muted">
                  <tr>
                    <th width="40px" class="text-center">#</th>
                    <th width="35%">Barang</th>
                    <th width="15%">Satuan</th>
                    <th width="10%" class="text-center">Qty</th>
                    <th width="15%" class="text-right">Harga Beli Satuan</th>
                    <th width="15%" class="text-right">Sub-Total</th>
                    <th width="50px" class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody id="tbodyBatch">
                  <!-- JS will append rows here -->
                </tbody>
              </table>
            </div>
            
            <div class="p-3 bg-light">
               <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" id="btnAddRow">
                  <i class="fas fa-plus mr-1"></i> Tambah Baris Baru
               </button>
            </div>
          </div>
          
          <div class="card-footer bg-white border-0 py-4">
             <div class="row align-items-center">
                <div class="col-md-8">
                   <div class="alert alert-info border-0 mb-md-0 small">
                      <i class="fas fa-info-circle mr-1"></i> 
                      <strong>Ketik nama barang</strong> atau scan barcode pada kolom Barang. Satuan akan otomatis mengikuti master namun bisa dirubah ke satuan alternatif.
                   </div>
                </div>
                <div class="col-md-4 text-right">
                   <h5 class="text-muted small text-uppercase mb-1">Grand Total</h5>
                   <h2 class="font-weight-bold mb-3 text-primary" id="displayGrandTotal">Rp 0</h2>
                   <button type="submit" class="btn btn-primary btn-lg btn-block shadow-sm rounded-pill py-3 font-weight-bold">
                      <i class="fas fa-save mr-1"></i> SIMPAN TRANSAKSI
                   </button>
                </div>
             </div>
          </div>
        </div>
      </form>
    </div>
  </section>
</div>

<!-- Modal Konfirmasi Pembelian -->
<div class="modal fade" id="modalKonfirmasiPembelian" tabindex="-1" role="dialog" aria-labelledby="modalKonfirmasiLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      <div class="modal-header bg-gradient-primary text-white border-0 py-4">
        <h5 class="modal-title font-weight-bold" id="modalKonfirmasiLabel">
          <i class="fas fa-check-circle mr-2"></i> Konfirmasi Pembelian
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <div class="alert alert-warning border-0 small mb-4">
          <i class="fas fa-exclamation-triangle mr-1"></i> Periksa kembali data di bawah ini sebelum menyimpan transaksi.
        </div>
        
        <div class="table-responsive">
          <table class="table table-borderless table-sm mb-0">
            <tr>
              <td width="40%" class="text-muted font-weight-bold small text-uppercase">No. Faktur</td>
              <td class="font-weight-bold" id="conf_no_faktur">-</td>
            </tr>
            <tr>
              <td class="text-muted font-weight-bold small text-uppercase">Tanggal</td>
              <td id="conf_tgl">-</td>
            </tr>
            <tr>
              <td class="text-muted font-weight-bold small text-uppercase">Supplier</td>
              <td class="text-primary font-weight-bold" id="conf_supplier">-</td>
            </tr>
            <tr>
              <td class="text-muted font-weight-bold small text-uppercase">Metode Bayar</td>
              <td><span class="badge badge-info px-3" id="conf_metode">-</span></td>
            </tr>
            <tr id="row_conf_tempo" style="display:none;">
              <td class="text-muted font-weight-bold small text-uppercase font-italic text-danger">Jatuh Tempo</td>
              <td class="text-danger font-weight-bold" id="conf_tempo">-</td>
            </tr>
            <tr><td colspan="2"><hr class="my-3"></td></tr>
            <tr>
              <td class="text-muted font-weight-bold small text-uppercase" style="font-size: 0.8rem">Total Transaksi</td>
              <td class="h4 font-weight-bold text-dark mb-0" id="conf_total">Rp 0</td>
            </tr>
          </table>
        </div>
      </div>
      <div class="modal-footer border-0 p-4 pt-0">
        <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary rounded-pill px-5 shadow-sm font-weight-bold" id="btnConfirmSubmit">
          <i class="fas fa-save mr-2"></i> SIMPAN SEKARANG
        </button>
      </div>
    </div>
  </div>
</div>

<style>
  .bg-light-cyan { background-color: #f8fbff; }
  .table-bordered td, .table-bordered th { border: 1px solid #ebf0f5; }
  input.form-control-table { 
    border: none; 
    background: transparent; 
    width: 100%; 
    padding: 0; 
    font-weight: 500;
  }
  input.form-control-table:focus { outline: none; box-shadow: none; border-bottom: 2px solid #4e73df; }
  .select2-container--bootstrap4 .select2-selection { border: none !important; background: transparent !important; }
  .td-qty input { text-align: center; font-weight: bold; }
  .td-price input { text-align: right; }
  .td-subtotal { font-weight: bold; text-align: right; color: #4e73df; }
  
  /* Select2 Styling in Table */
  .select2-container .select2-selection--single { height: 38px !important; border: none !important; background-color: transparent !important; }
  .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 38px !important; font-weight: 600; }
  .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px !important; }

  /* Fix for Select2 in Table Responsive */
  .table-responsive { overflow: visible !important; }
</style>

<?php $this->load->view('layouts/footer'); ?>