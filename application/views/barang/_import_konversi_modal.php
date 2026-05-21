<div class="modal fade" id="modalImportKonversi" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formImportKonversi" method="POST" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-layer-group mr-2"></i> Import Konversi Satuan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="alert alert-info">
             <h6>Format Kolom Excel:</h6>
             <small>
               1. Barcode Barang (Induk)<br>
               2. Nama Satuan Alternatif (Contoh: Dus, Box)<br>
               3. Isi Konversi (Jumlah satuan dasar dalam 1 satuan ini)<br>
               4. Harga Jual Satuan Ini
             </small>
             <div class="mt-2 text-right">
                <a href="<?= base_url('barang/download_template_konversi') ?>" class="btn btn-outline-primary btn-sm">
                  <i class="fas fa-download mr-1"></i> Download Template Excel
                </a>
             </div>
          </div>
          <div class="form-group">
            <label>Pilih File Excel (.xlsx / .xls)</label>
            <input type="file" name="file_excel" id="file_excel_konversi" class="form-control" accept=".xlsx, .xls" required>
          </div>
          <div class="mt-3">
             <p class="small text-muted font-italic">
                <i class="fas fa-info-circle mr-1"></i> Sistem akan mencocokkan Barcode untuk menambahkan atau memperbarui satuan alternatif.
             </p>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" id="btnImportKonversiSubmit">Import Konversi</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
