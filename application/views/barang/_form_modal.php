<div class="modal fade" id="modalBarang" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form id="formBarang">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Barang</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="id">
          <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Barcode</label>
                  <input type="text" name="barcode" id="barcode" class="form-control">
                </div>

                <div class="form-group">
                  <label>Kode Barang</label>
                  <input type="text" name="kode_barang" id="kode_barang" class="form-control">
                </div>

                <div class="form-group">
                  <label>Nama Barang</label>
                  <input type="text" name="nama_barang" id="nama_barang" class="form-control" required>
                </div>

                <div class="form-group">
                  <label>Kategori</label>
                  <select name="id_kategori" id="id_kategori" class="form-control" required>
                    <option value="">Pilih</option>
                    <?php foreach($list_kategori as $row){ ?>
                      <option value="<?= $row->id ?>"><?= $row->nama_kategori ?></option>
                    <?php } ?>
                  </select>
                </div>

                <div class="form-group">
                  <label>Satuan</label>
                  <select name="id_satuan" id="id_satuan" class="form-control" required>
                    <option value="">Pilih</option>
                    <?php foreach($list_satuan as $row){ ?>
                      <option value="<?= $row->id ?>"><?= $row->nama_satuan ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <?php if ($this->session->userdata('role') !== 'kasir'): ?>
                  <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="text" name="harga_beli" id="harga_beli" class="form-control" onkeyup="formatValue(this)" onkeypress="return hanyaAngka(event)" required>
                  </div>

                  <div class="form-group">
                    <label>HPP (Otomatis)</label>
                    <input type="text" name="hpp" id="hpp" class="form-control" readonly>
                  </div>
                <?php endif; ?>

                <div class="form-group">
                  <label>Harga Jual</label>
                  <input type="text" name="harga_jual" id="harga_jual" class="form-control" onkeyup="formatValue(this)" onkeypress="return hanyaAngka(event)" required>
                </div>

                <div class="form-group">
                  <label>Limit Stok</label>
                  <input type="text" name="stok_limit" id="stok_limit" onkeypress="return hanyaAngka(event)" class="form-control" required>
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
