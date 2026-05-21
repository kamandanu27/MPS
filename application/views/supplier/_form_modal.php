<div class="modal fade" id="modalSupplier" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formSupplier">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Supplier</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_supplier" id="id_supplier">
          <div class="form-group">
            <label>Nama Supplier</label>
            <input type="text" name="nama_supplier" id="nama_supplier" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" id="alamat" class="form-control" required>
          </div>


          <div class="form-group">
            <label>No Telp</label>
            <input type="text" name="no_telp" id="no_telp" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
