<?php
$this->load->view('layouts/header');
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
  <section class="content-header">

  </section>


  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header d-flex flex-column">
          <h3 class="card-title font-weight-bold">
            <i class="fas fa-tags"></i> Data Supplier
          </h3>
          <div class="mt-3">
            <?php if (has_akses('supplier', 'add')) : ?>
              <button class="btn btn-success btn-sm" onclick="addSupplier()">
                <i class="fas fa-plus"></i> Tambah
              </button>
            <?php endif; ?>
            <button class="btn btn-info btn-sm" onclick="importSupplier()">
              <i class="fas fa-file-import"></i> Import
            </button>
            <button class="btn btn-warning btn-sm" onclick="reloadTable()">
              <i class="fas fa-sync-alt"></i> Refresh
            </button>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
          <table id="tabelSupplier" class="table table-bordered">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th width="15%">Total Hutang</th>
                <th width="15%">Aksi</th>
              </tr>
            </thead>
          </table>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Detail Hutang -->
<div class="modal fade" id="modalDetailHutang" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" style="border-radius:15px;">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-file-invoice-dollar mr-2"></i> Detail Hutang : <span id="nama_supplier_detail"></span></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="tabelDetailHutang" style="font-size:.9rem;">
                        <thead class="bg-light">
                            <tr>
                                <th>No. Faktur</th>
                                <th>Tanggal</th>
                                <th>Jatuh Tempo</th>
                                <th class="text-right">Total Tagihan</th>
                                <th class="text-right">Terbayar</th>
                                <th class="text-right">Sisa Hutang</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody id="list_hutang_supplier"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-between">
                <div class="text-left font-weight-bold">
                    <span class="text-muted mr-3">TOTAL TAGIAN: <span id="total_tagihan_detail" class="text-dark"></span></span>
                    <span class="text-muted">TOTAL SISA: <span id="total_sisa_detail" class="text-danger"></span></span>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('supplier/_form_modal'); ?>
<?php $this->load->view('supplier/_import_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>