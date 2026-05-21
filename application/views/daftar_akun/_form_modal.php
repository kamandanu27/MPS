<div class="modal fade" id="modaldaftar_akun" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formdaftar_akun">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Daftar Akun</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="id">

          <div class="form-group">
            <label>Kategori</label>
            <select name="id_kategori_akun" id="id_kategori_akun" class="form-control" required>
              <option value="">Pilih</option>
              <?php foreach($list_kategori as $row){ ?>
                <option value="<?= $row->id ?>"><?= $row->kategori_akun ?></option>
              <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label>Nomor Akun</label>
            <input type="text" name="nomor_akun" id="nomor_akun" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Nama Akun</label>
            <input type="text" name="nama_akun" id="nama_akun" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Kelompok</label>
            <select name="kelompok" id="kelompok" class="form-control" required>
              <option value="">Pilih</option>
              <option value="Neraca">Neraca</option>
              <option value="Laba/Rugi">Laba/Rugi</option>
            </select>
          </div>

          <div class="form-group">
            <label>Posisi</label>
            <select name="posisi" id="posisi" class="form-control" required>
              <option value="">Pilih</option>
              <option value="Debit">Debit</option>
              <option value="Kredit">Kredit</option>
            </select>
          </div>

          <div class="form-group">
            <label>Saldo Awal</label>
            <input type="text" name="saldo_awal" id="saldo_awal" onkeyup="formatValue(this)" onkeypress="return hanyaAngka(event)" class="form-control" required>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
