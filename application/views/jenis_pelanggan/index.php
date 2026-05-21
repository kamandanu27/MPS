<?php
$data['title'] = 'Jenis Pelanggan';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold">Jenis Pelanggan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Jenis Pelanggan</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card card-outline card-primary">
            <div class="card-header">
              <?php if (has_akses('jenis_pelanggan', 'add')) : ?>
                <button class="btn btn-primary btn-sm" onclick="addJenis()">
                  <i class="fas fa-plus"></i> Tambah Jenis Pelanggan
                </button>
              <?php endif; ?>
            </div>
            <div class="card-body">
              <table id="tabelJenis" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th width="50">No</th>
                    <th>Jenis Pelanggan</th>
                    <th>Diskon Item Barang (%)</th>
                    <th>Diskon Nota (%)</th>
                    <th width="100">Aksi</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalForm" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Tambah Jenis Pelanggan</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form id="formJenis">
        <div class="modal-body">
          <input type="hidden" name="id_jenis" id="id_jenis">
          <div class="form-group">
            <label>Nama Jenis Pelanggan</label>
            <input type="text" name="jenis" id="jenis" class="form-control" required placeholder="Contoh: Toko Grosir">
          </div>
          <div class="form-group">
            <label>Diskon Item Barang (%)</label>
            <input type="number" step="0.01" name="diskon_item_barang" id="diskon_item_barang" class="form-control" value="0">
          </div>
          <div class="form-group">
            <label>Diskon Nota (%)</label>
            <input type="number" step="0.01" name="diskon_nota" id="diskon_nota" class="form-control" value="0">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>

<script>
  var table;
  $(document).ready(function() {
    table = $('#tabelJenis').DataTable({
      "processing": true,
      "serverSide": false,
      "ajax": {
        "url": "<?= site_url('jenis_pelanggan/ajax_list') ?>",
        "type": "POST"
      },
      "columnDefs": [{
        "targets": [-1],
        "orderable": false,
      }, ],
    });

    $('#formJenis').submit(function(e) {
      e.preventDefault();
      $.ajax({
        url: "<?= site_url('jenis_pelanggan/ajax_save') ?>",
        type: "POST",
        data: $(this).serialize(),
        dataType: "JSON",
        success: function(data) {
          if (data.status) {
            $('#modalForm').modal('hide');
            table.ajax.reload();
          } else {
            Swal.fire('Gagal', data.message, 'error');
          }
        }
      });
    });
  });

  function addJenis() {
    $('#formJenis')[0].reset();
    $('#id_jenis').val('');
    $('#modalTitle').text('Tambah Jenis Pelanggan');
    $('#modalForm').modal('show');
  }

  function editJenis(id) {
    $('#formJenis')[0].reset();
    $.ajax({
      url: "<?= site_url('jenis_pelanggan/ajax_edit/') ?>" + id,
      type: "GET",
      dataType: "JSON",
      success: function(data) {
        $('#id_jenis').val(data.id);
        $('#jenis').val(data.jenis);
        $('#diskon_item_barang').val(data.diskon_item_barang);
        $('#diskon_nota').val(data.diskon_nota);
        $('#modalTitle').text('Edit Jenis Pelanggan');
        $('#modalForm').modal('show');
      }
    });
  }

  function deleteJenis(id) {
    Swal.fire({
      title: 'Hapus Data?',
      text: "Data yang dihapus tidak dapat dikembalikan!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?= site_url('jenis_pelanggan/ajax_delete/') ?>" + id,
          type: "POST",
          dataType: "JSON",
          success: function(data) {
            table.ajax.reload();
          }
        });
      }
    });
  }
</script>
