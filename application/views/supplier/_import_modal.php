<div class="modal fade" id="modalImportSupplier" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-file-excel mr-1"></i> Impor Supplier dari Excel</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form id="formImportSupplier" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="alert alert-info py-2">
            <small>
              <i class="fas fa-info-circle mr-1"></i> Format Excel:
              <br>Kolom: <b>Nama Supplier, Alamat, No Telp</b> (Dimulai dari baris ke-2 / Index 1)
            </small>
          </div>
          <div class="form-group">
            <label>Pilih File Excel (.xlsx / .xls)</label>
            <input type="file" name="file_excel" class="form-control-file" accept=".xlsx, .xls" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm" id="btnImportSupplierSubmit">
            <i class="fas fa-upload mr-1"></i> Impor Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
