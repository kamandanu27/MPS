<?php
$data['title'] = 'Data Akun';
$data['js'] = 'daftar_akun.js';
$this->load->view('layouts/header', $data);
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
            <i class="fas fa-tags"></i> Data Akun
          </h3>
          <div class="mt-3">
            <?php if (has_akses('daftar_akun', 'add')): ?>
              <button class="btn btn-success btn-sm" onclick="adddaftar_akun()">
                <i class="fas fa-plus"></i> Tambah
              </button>
            <?php endif; ?>
            <!-- <button class="btn btn-info btn-sm" onclick="importdaftar_akun()">
              <i class="fas fa-file-import"></i> Import
            </button> -->
            <button class="btn btn-warning btn-sm" onclick="reloadTable()">
              <i class="fas fa-sync-alt"></i> Refresh
            </button>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
          <table id="tabeldaftar_akun" class="table table-bordered">
            <thead>
              <tr>
                <th>Nomor</th>
                <th>Nama</th>
                <th>Kelompok</th>
                <th>Posisi</th>
                <th>Saldo Awal</th>
                <th>Aksi</th>
              </tr>
            </thead>
          </table>
          </div>

          <div class="row mt-2">
            <div class="col-sm-6">
              <div id="tabeldaftar_akun_info" class="dataTables_info"></div>
            </div>
            <div class="col-sm-6 text-right">
              <div id="tabeldaftar_akun_paginate" class="dataTables_paginate paging_simple_numbers"></div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

<?php $this->load->view('daftar_akun/_form_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>