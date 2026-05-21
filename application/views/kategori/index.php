<?php
$data['title'] = 'Kategori';
$data['js'] = 'kategori.js';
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
            <i class="fas fa-tags"></i> Data kategori
          </h3>
          <div class="mt-3">
            <?php if (has_akses('kategori', 'add')) : ?>
              <button class="btn btn-success btn-sm" onclick="addKategori()">
                <i class="fas fa-plus"></i> Tambah
              </button>
            <?php endif; ?>
            <!-- <button class="btn btn-info btn-sm" onclick="importkategori()">
              <i class="fas fa-file-import"></i> Import
            </button> -->
            <button class="btn btn-warning btn-sm" onclick="reloadTable()">
              <i class="fas fa-sync-alt"></i> Refresh
            </button>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
          <table id="tabelkategori" class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama kategori</th>
                <th>Aksi</th>
              </tr>
            </thead>
          </table>
          </div>

          <div class="row mt-2">
            <div class="col-sm-6">
              <div id="tabelkategori_info" class="dataTables_info"></div>
            </div>
            <div class="col-sm-6 text-right">
              <div id="tabelkategori_paginate" class="dataTables_paginate paging_simple_numbers"></div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

<?php $this->load->view('kategori/_form_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>