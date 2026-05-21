<div class="modal fade" id="modalPengeluaran" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formPengeluaran">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title"><i class="fas fa-minus-circle mr-1"></i> Form Pengeluaran Kas/Bank</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_jurnal" id="id_jurnal">
          <input type="hidden" name="no_faktur_label" id="no_faktur_label">
          <div class="form-group">
            <label>Asal (Kas/Bank)</label>
            <select class="form-control select2" id="asal" name="asal" style="width: 100%;" required>
              <option value="">Pilih Sumber Dana</option>
              <?php foreach($list_kas_bank as $row){ ?>
                <option value="<?= $row->id ?>"><?= $row->nama_akun ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label>Tanggal</label>
            <input type="text" name="tgl" id="tgl" class="form-control datepicker" value="<?= date('d/m/Y') ?>" required>
          </div>
          <div class="form-group">
            <label>Beban / Biaya</label>
            <select name="jenis" id="jenis" class="form-control select2" style="width: 100%; text-transform: uppercase;" required>
              <option value="">Pilih Jenis Pengeluaran</option>
              <?php foreach($list_akun_beban as $row){ ?>
                <option value="<?= $row->id ?>"><?= $row->nama_akun ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="memo" id="memo" class="form-control" placeholder="Contoh: Bayar Listrik April" required>
          </div>
          <div class="form-group">
            <label>Jumlah (Rp)</label>
            <input type="text" name="jumlah" id="jumlah" class="form-control rupiah" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger"><i class="fa fa-save"></i> Simpan Pengeluaran</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalPemasukan" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formPemasukan">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title"><i class="fas fa-plus-circle mr-1"></i> Form Pemasukan Jasa / Lainnya</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_jurnal_pm" id="id_jurnal_pm">
          <input type="hidden" name="no_faktur_label_pm" id="no_faktur_label_pm">
          <div class="form-group">
            <label>Tujuan Setor (Kas/Bank)</label>
            <select class="form-control select2" id="tujuan_pm" name="tujuan_pm" style="width: 100%;" required>
              <option value="">Pilih Penampung Dana</option>
              <?php foreach($list_kas_bank as $row){ ?>
                <option value="<?= $row->id ?>"><?= $row->nama_akun ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label>Tanggal</label>
            <input type="text" name="tgl_pm" id="tgl_pm" class="form-control datepicker" value="<?= date('d/m/Y') ?>" required>
          </div>
          <div class="form-group">
            <label>Jenis Pendapatan</label>
            <select name="jenis_pm" id="jenis_pm" class="form-control select2" style="width: 100%; text-transform: uppercase;" required>
              <option value="">Pilih Jenis Pemasukan</option>
              <?php foreach($list_akun_pendapatan as $row){ ?>
                <option value="<?= $row->id ?>"><?= $row->nama_akun ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="memo_pm" id="memo_pm" class="form-control" placeholder="Contoh: Pendapatan Parkir" required>
          </div>
          <div class="form-group">
            <label>Jumlah (Rp)</label>
            <input type="text" name="jumlah_pm" id="jumlah_pm" class="form-control rupiah" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Pemasukan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalTransfer" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formTransfer">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title"><i class="fas fa-exchange-alt mr-1"></i> Form Mutasi Dana (Kas <-> Bank)</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_jurnal_tf" id="id_jurnal_tf">
          <input type="hidden" name="no_faktur_label_tf" id="no_faktur_label_tf">
          <div class="form-group">
            <label>Dari (Sumber)</label>
            <select class="form-control select2" id="asal_tf" name="asal_tf" style="width: 100%;" required>
              <option value="">Pilih Akun Asal</option>
              <?php foreach($list_kas_bank as $row){ ?>
                <option value="<?= $row->id ?>"><?= $row->nama_akun ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label>Ke (Tujuan)</label>
            <select class="form-control" id="tujuan_tf" name="tujuan_tf" style="width: 100%; pointer-events: none; background-color: #e9ecef;" required>
              <option value="">Otomatis Terisi</option>
              <?php foreach($list_kas_bank as $row){ ?>
                <option value="<?= $row->id ?>"><?= $row->nama_akun ?></option>
              <?php } ?>
            </select>
            <small class="text-muted">*Tujuan otomatis berlawanan dengan sumber (Kas <-> Bank)</small>
          </div>
          <div class="form-group">
            <label>Tanggal</label>
            <input type="text" name="tgl_tf" id="tgl_tf" class="form-control datepicker" value="<?= date('d/m/Y') ?>" required>
          </div>
          <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="memo_tf" id="memo_tf" class="form-control" placeholder="Contoh: Setor Tunai" required>
          </div>
          <div class="form-group">
            <label>Jumlah (Rp)</label>
            <input type="text" name="jumlah_tf" id="jumlah_tf" class="form-control rupiah" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-info"><i class="fa fa-save"></i> Proses Mutasi</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
