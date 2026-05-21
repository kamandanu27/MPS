<?php
$data['title'] = 'pembelian';
$data['js'] = 'pembelian.js';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group row">
                <label class="col-sm-5">Tanggal Awal</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control datepicker" id="tgl_awal" name="tgl_awal" value="<?= date('d/m/Y') ?>">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-5">Tanggal Akhir</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control datepicker" id="tgl_akhir" name="tgl_akhir" value="<?= date('d/m/Y') ?>">
                </div>
              </div>

            </div>
            <div class="col-md-2">
              <div class="form-group row">
                <div class="col-sm-12">
                  <select type="date" class="form-control" id="metode" name="metode">
                    <option value="Semua">Semua</option>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer">Transfer</option>
                    <option value="Kredit">Kredit</option>
                  </select>
                </div>
              </div>

              <div class="form-group row">
                <button class="btn btn-success btn-block" id="cariPembelian">
                  <i class="fas fa-search"></i> Filter
                </button>
              </div>

              
            </div>
            <div class="col-md-6" id="total_pembelian">
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header d-flex flex-column">
          <h3 class="card-title font-weight-bold">
            <i class="fas fa-tags"></i> Data pembelian
          </h3>
          <div class="mt-3">
            <?php if (has_akses('pembelian', 'add')): ?>
              <a href="<?= base_url() ?>pembelian/add" class="btn btn-success btn-sm" onclick="addpembelian()">
                <i class="fas fa-plus"></i> Tambah
              </a>
            <?php endif; ?>
            <!-- <button class="btn btn-info btn-sm" onclick="importpembelian()">
              <i class="fas fa-file-import"></i> Import
            </button> -->
            <button class="btn btn-warning btn-sm" onclick="reloadTable()">
              <i class="fas fa-sync-alt"></i> Refresh
            </button>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
          <table id="tabelPembelian" class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Faktur</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Supplier</th>
                <th>Memo</th>
                <th>Aksi</th>
              </tr>
            </thead>
          </table>
          </div>

          <div class="row mt-2">
            <div class="col-sm-6">
              <div id="tabelpembelian_info" class="dataTables_info"></div>
            </div>
            <div class="col-sm-6 text-right">
              <div id="tabelpembelian_paginate" class="dataTables_paginate paging_simple_numbers"></div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

<?php $this->load->view('pembelian/_form_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>