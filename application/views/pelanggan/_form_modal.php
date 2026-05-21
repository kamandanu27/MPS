<div class="modal fade" id="modalPelanggan" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formPelanggan">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Pelanggan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_pelanggan" id="id_pelanggan">
          <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" required>
          </div>

          <div class="row">
            <div class="col-md-8">
              <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" id="alamat" class="form-control" required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Kota</label>
                <input type="text" name="kota" id="kota" class="form-control" placeholder="Contoh: Cirebon">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>No Telp</label>
                <input type="text" name="no_telp" id="no_telp" class="form-control" required>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Jenis Pelanggan</label>
            <select name="id_jenis_pelanggan" id="id_jenis_pelanggan" class="form-control">
              <option value="">-- Pilih Jenis --</option>
              <?php foreach ($list_jenis as $j): ?>
                <option value="<?= $j->id ?>"><?= htmlspecialchars($j->jenis) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label>Sales / Marketing</label>
            <select name="id_sales" id="id_sales" class="form-control">
              <option value="">-- Tidak ada --</option>
              <?php foreach ($list_sales as $s): ?>
                <option value="<?= $s->id ?>"><?= htmlspecialchars($s->nama) ?></option>
              <?php endforeach; ?>
            </select>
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
