<div class="modal fade" id="modalKonversi" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formKonversi">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Konversi</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="id">
          <input type="hidden" name="id_produk" id="id_produk">
          <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label>Satuan</label>
                  <select name="nama_satuan" id="nama_satuan" class="form-control" required>
                    <option value="">Pilih</option>
                    <?php foreach($list_satuan as $row){ ?>
                      <option value="<?= $row->nama_satuan ?>"><?= $row->nama_satuan ?></option>
                    <?php } ?>
                  </select>
                </div>

                <div class="form-group">
                  <label>Konversi</label>
                  <input type="text" name="konversi" id="konversi" class="form-control" required>
                </div>

                <div class="form-group">
                  <label>Harga Jual</label>
                  <input type="text" name="harga_jual" id="harga_jual" class="form-control" onkeyup="formatValue(this)" onkeypress="return hanyaAngka(event)" required>
                </div>
                
              </div>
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
