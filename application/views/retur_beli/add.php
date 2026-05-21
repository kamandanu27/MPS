<?php
$data['title'] = 'Tambah Retur Pembelian';
$data['js'] = 'retur_beli_excel.js'; 
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
  <section class="content-header pt-4">
    <div class="container-fluid">
      <div class="row align-items-center mb-4">
        <div class="col-sm-6">
          <h1 class="font-weight-bold text-dark"><i class="fas fa-reply-all mr-2 text-warning"></i> Retur Pembelian</h1>
          <p class="text-muted mb-0">Pengembalian barang ke supplier (mengurangi stok)</p>
        </div>
        <div class="col-sm-6 text-md-right mt-3 mt-md-0">
          <a href="<?= base_url('retur_beli') ?>" class="btn btn-outline-secondary shadow-sm rounded-pill px-4">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Riwayat
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <form id="formReturBatch">
        <!-- Header Info -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
          <div class="card-body">
            <div class="row">
              <div class="col-md-3">
                <div class="form-group mb-md-0">
                  <label class="small font-weight-bold text-muted">No. Faktur Retur</label>
                  <input type="text" name="no_faktur" id="no_faktur" class="form-control bg-light font-weight-bold" value="<?= $this->Retur_beli_model->get_no_faktur() ?>" readonly>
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
              <div class="col-md-3">
                <div class="form-group mb-md-0">
                  <label class="small font-weight-bold text-muted">Tanggal Retur</label>
                  <input type="text" name="tgl" id="tgl" class="form-control datepicker" value="<?= date('d/m/Y') ?>" required>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group mb-md-0">
                  <label class="small font-weight-bold text-muted">Metode Pengembalian</label>
                  <select name="metode" id="metode" class="form-control" required>
                    <option value="Tunai">Tunai / Potong Kasir</option>
                    <option value="Kredit">Potong Hutang (Kredit)</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="row mt-3">
               <div class="col-12">
                  <input type="text" name="memo" class="form-control form-control-sm" placeholder="Alasan retur (opsional)...">
               </div>
            </div>
          </div>
        </div>

        <!-- Excel-Like Table -->
        <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 15px;">
          <div class="card-header bg-white py-3 border-0">
            <h3 class="card-title font-weight-bold"><i class="fas fa-list mr-2 text-warning"></i> Detail Barang Retur</h3>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-bordered mb-0" id="tableBatchItems">
                <thead class="bg-light-yellow small text-uppercase text-muted">
                  <tr>
                    <th width="40px" class="text-center">#</th>
                    <th width="35%">Barang</th>
                    <th width="15%">Satuan</th>
                    <th width="10%" class="text-center">Qty</th>
                    <th width="15%" class="text-right">Harga Retur (Beli)</th>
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
               <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3" id="btnAddRow">
                  <i class="fas fa-plus mr-1"></i> Tambah Baris Retur
               </button>
            </div>
          </div>
          
          <div class="card-footer bg-white border-0 py-4">
             <div class="row align-items-center">
                <div class="col-md-8">
                   <div class="alert alert-warning border-0 mb-md-0 small">
                      <i class="fas fa-exclamation-triangle mr-1"></i> 
                      <strong>PERHATIAN:</strong> Transaksi retur akan <strong>mengurangi stok</strong> barang di gudang dan menyesuaikan saldo (Kas/Hutang).
                   </div>
                </div>
                <div class="col-md-4 text-right">
                   <h5 class="text-muted small text-uppercase mb-1">Total Retur</h5>
                   <h2 class="font-weight-bold mb-3 text-warning" id="displayGrandTotal">Rp 0</h2>
                   <button type="submit" class="btn btn-warning btn-lg btn-block shadow-sm rounded-pill py-3 font-weight-bold">
                      <i class="fas fa-save mr-1"></i> SIMPAN RETUR
                   </button>
                </div>
             </div>
          </div>
        </div>
      </form>
    </div>
  </section>
</div>

<!-- Modal Konfirmasi Retur -->
<div class="modal fade" id="modalKonfirmasiRetur" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      <div class="modal-header bg-gradient-warning text-dark border-0 py-4">
        <h5 class="modal-title font-weight-bold">
          <i class="fas fa-check-circle mr-2"></i> Konfirmasi Retur Beli
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <div class="alert alert-danger border-0 small mb-4">
          <i class="fas fa-info-circle mr-1"></i> Transaksi ini akan mengurangi stok barang secara permanen.
        </div>
        
        <div class="table-responsive">
          <table class="table table-borderless table-sm mb-0">
            <tr>
              <td width="40%" class="text-muted font-weight-bold small text-uppercase">No. Faktur Retur</td>
              <td class="font-weight-bold" id="conf_no_faktur">-</td>
            </tr>
            <tr>
              <td class="text-muted font-weight-bold small text-uppercase">Tanggal</td>
              <td id="conf_tgl">-</td>
            </tr>
            <tr>
              <td class="text-muted font-weight-bold small text-uppercase">Supplier</td>
              <td class="text-warning font-weight-bold" id="conf_supplier">-</td>
            </tr>
            <tr>
              <td class="text-muted font-weight-bold small text-uppercase">Metode</td>
              <td><span class="badge badge-warning px-3" id="conf_metode">-</span></td>
            </tr>
            <tr><td colspan="2"><hr class="my-3"></td></tr>
            <tr>
              <td class="text-muted font-weight-bold small text-uppercase">Total Retur</td>
              <td class="h4 font-weight-bold text-dark mb-0" id="conf_total">Rp 0</td>
            </tr>
          </table>
        </div>
      </div>
      <div class="modal-footer border-0 p-4 pt-0">
        <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-warning rounded-pill px-5 shadow-sm font-weight-bold" id="btnConfirmSubmit">
          <i class="fas fa-save mr-2"></i> SIMPAN RETUR
        </button>
      </div>
    </div>
  </div>
</div>

<style>
  .bg-light-yellow { background-color: #fffdf5; }
  .table-bordered td, .table-bordered th { border: 1px solid #ebf0f5; }
  input.form-control-table { border: none; background: transparent; width: 100%; padding: 0; font-weight: 500; }
  input.form-control-table:focus { outline: none; box-shadow: none; border-bottom: 2px solid #ffc107; }
  .td-qty input { text-align: center; font-weight: bold; }
  .td-price input { text-align: right; }
  .td-subtotal { font-weight: bold; text-align: right; color: #e67e22; }
  .table-responsive { overflow: visible !important; }
</style>

<?php $this->load->view('layouts/footer'); ?>