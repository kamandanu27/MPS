<?php
$data['title'] = 'Buku Besar';
$data['js'] = 'buku_besar.js';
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
                  <input type="text" class="form-control datepicker" id="tgl_awal" name="tgl_awal" value="<?= date('01/m/Y') ?>">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-5">Tanggal Akhir</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control datepicker" id="tgl_akhir" name="tgl_akhir" value="<?= date('t/m/Y') ?>">
                </div>
              </div>

            </div>
            <div class="col-md-3">
              <div class="form-group row">
                <div class="col-sm-12">
                  <select type="date" class="form-control" id="id_akun" name="id_akun">
                    <option value="">Pilih Akun</option>
                    <?php foreach($list_akun as $row){ ?>
                      <option value="<?= $row->id ?>"><?= $row->nama_akun ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>

              <div class="form-group row">
                <button class="btn btn-success btn-block" id="cariAkun">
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
      <div class="card" id="div_filter">
        <div class="card-header d-flex flex-column text-center">
          <h3 class="card-title font-weight-bold">
             Laporan Buku Besar
          </h3>
          <div class="mt-3">
            
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php $this->load->view('buku_besar/_form_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>