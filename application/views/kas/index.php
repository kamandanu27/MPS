<?php
$data['title'] = 'kas';
$data['js'] = 'kas.js';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<script>
  const ID_KAS = '<?= $id_kas ?>';
  const ID_BANK = '<?= $id_bank ?>';
</script>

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
                  <input type="text" class="form-control datepicker" id="tgl_awal" name="tgl_awal"
                    value="<?= date('01/m/Y') ?>">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-5">Tanggal Akhir</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control datepicker" id="tgl_akhir" name="tgl_akhir"
                    value="<?= date('d/m/Y') ?>">
                </div>
              </div>

            </div>
            <div class="col-md-2">
              <input type="hidden" id="mode_aktif" value="<?= $mode_aktif ?>">
              <div class="form-group row">
                <button class="btn btn-primary btn-block" id="carikas">
                  <i class="fas fa-search"></i> Filter
                </button>
              </div>
            </div>
            <div class="col-md-6" id="total_kas">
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
            <i class="fas fa-money-check-alt"></i> Data <?= $mode_aktif ?>
          </h3>
          <div class="mt-3">
            <?php if ($mode_aktif == 'Pengeluaran' && has_akses('Pengeluaran', 'add')): ?>
              <button class="btn btn-success btn-sm" onclick="addPengeluaran()">
                <i class="fas fa-plus"></i> Tambah Pengeluaran
              </button>
            <?php elseif ($mode_aktif == 'Pemasukan' && has_akses('Pemasukan', 'add')): ?>
              <button class="btn btn-success btn-sm" onclick="addPemasukan()">
                <i class="fas fa-plus"></i> Tambah Pemasukan
              </button>
            <?php elseif ($mode_aktif == 'Transfer' && has_akses('Transfer', 'add')): ?>
              <button class="btn btn-info btn-sm" onclick="addTransfer()">
                <i class="fas fa-exchange-alt"></i> Mutasi Kas / Bank
              </button>
            <?php endif; ?>

            <button class="btn btn-default btn-sm border" onclick="reloadTable()">
              <i class="fas fa-sync-alt"></i> Refresh
            </button>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table id="tabelkas" class="table table-bordered">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Faktur</th>
                  <th>Keterangan</th>
                  <th>Akun</th>
                  <th>Total</th>
                  <th>Aksi</th>
                </tr>
              </thead>
            </table>
          </div>

          <div class="row mt-2">
            <div class="col-sm-6">
              <div id="tabelkas_info" class="dataTables_info"></div>
            </div>
            <div class="col-sm-6 text-right">
              <div id="tabelkas_paginate" class="dataTables_paginate paging_simple_numbers"></div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

<?php $this->load->view('kas/_form_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>