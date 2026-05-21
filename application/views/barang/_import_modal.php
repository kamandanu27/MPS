<div class="modal fade" id="modalImportBarang" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formImportBarang" method="POST" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Import Data Barang</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="alert alert-info">
             <h6>Format Kolom Excel:</h6>
             <small>
               1. Barcode<br>
               2. Kode Barang<br>
               3. Nama Barang<br>
               4. Kategori<br>
               5. Satuan<br>
               6. Harga Beli<br>
               7. HPP<br>
               8. Harga Jual<br>
               9. Stok
             </small>
             <div class="mt-2 text-right">
                <a href="<?= base_url('barang/download_template_barang') ?>" class="btn btn-outline-primary btn-sm">
                  <i class="fas fa-download mr-1"></i> Download Template Excel
                </a>
             </div>
          </div>
          <div class="form-group">
            <label>Pilih File Excel (.xlsx / .xls)</label>
            <input type="file" name="file_excel" id="file_excel" class="form-control" accept=".xlsx, .xls" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success" id="btnImportSubmit">Import Data</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
