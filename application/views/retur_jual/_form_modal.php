<!-- Modal Detail (From List) -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" id="dataShow"></div>
  </div>
</div>

<!-- Modal Search Barang -->
<div class="modal fade" id="modalBarang" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold">Data Barang</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table id="tabelBarang" class="table table-bordered table-hover" width="100%">
            <thead class="bg-light">
              <tr>
                <th>No</th>
                <th>Barcode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Cart Item -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md" role="document">
    <form id="formEditbarang">
      <div class="modal-content">
        <div class="modal-header bg-gradient-warning mb-2">
          <h5 class="modal-title font-weight-bold text-dark">Edit Item Retur</h5>
          <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
              <label class="text-muted small font-weight-bold">Nama Barang</label>
              <input type="hidden" name="id_modal" id="id_modal" class="form-control" readonly>
              <input type="text" name="nama_barang_modal" id="nama_barang_modal" class="form-control bg-light" readonly>
            </div>
            <div class="form-group">
              <label class="text-muted small font-weight-bold">Satuan</label>
              <input type="text" name="satuan_modal" id="satuan_modal" class="form-control bg-light" readonly>
            </div>
            <div class="form-group">
              <label class="text-muted small font-weight-bold">Harga Retur</label>
              <input type="text" name="harga_jual_modal" id="harga_jual_modal" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="text-muted small font-weight-bold">Qty Retur</label>
              <input type="number" name="qty_modal" id="qty_modal" class="form-control" required min="1">
            </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="submit" class="btn btn-warning font-weight-bold"><i class="fa fa-save"></i> Perbarui</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Finalisasi Retur -->
<div class="modal fade" id="doBayarKasir" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-gradient-danger text-white">
        <h5 class="modal-title font-weight-bold">
            <i class="fas fa-undo-alt mr-2"></i> Verifikasi Retur Penjualan
        </h5>
      </div>
      <form id="formBayarkasir">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 border-right">
              <div class="form-group row align-items-center">
                <span class="col-sm-4 font-weight-bold text-muted small text-uppercase">No Faktur</span>
                <div class="col-sm-8" id="divfaktur"></div>
              </div>

              <div class="form-group row align-items-center">
                <span class="col-sm-4 font-weight-bold text-muted small text-uppercase">Tanggal</span>
                <div class="col-sm-8">
                  <input class="form-control datepicker" type="text" id="tgl" name="tgl" value="<?= date('d/m/Y') ?>" required>
                </div>
              </div>

              <div class="form-group row align-items-center">
                  <span class="col-sm-4 font-weight-bold text-muted small text-uppercase">Tipe Kasir</span>
                  <div class="col-sm-8">
                      <select name="metode" id="metodeVerifikasi" class="form-control" required>
                          <option value="Retail">Retail (Tunai / Kas)</option>
                          <option value="Tempo">Tempo (Kredit / Piutang)</option>
                      </select>
                  </div>
              </div>

              <div class="form-group row align-items-center">
                <span class="col-sm-4 font-weight-bold text-muted small text-uppercase">Pelanggan</span>
                <div class="col-sm-8">
                  <select id="id_pelanggan" name="id_pelanggan" class="form-control js-example-basic-single" style="width:100%">
                    <option value="">-- Pilih Jika Tempo --</option>
                    <?php if(isset($list_pelanggan)): foreach ($list_pelanggan as $row): ?>
                      <option value="<?= $row->id ?>"><?= $row->nama_pelanggan ?></option>
                    <?php endforeach; endif; ?>
                  </select>
                  <small class="text-danger italic d-none mt-1" id="pelangganError">Konsumen wajib dipilih untuk Retur Tempo</small>
                </div>
              </div>
            </div>

            <div class="col-md-6 pl-4">
              <div class="alert alert-info py-2 px-3 mb-4" style="background-color: #f1fcff; border-left: 4px solid #17a2b8;">
                  <ul class="mb-0 pl-3 small">
                      <li class="mb-1"><strong>Retail:</strong> Mengurangi saldo Kas</li>
                      <li><strong>Tempo:</strong> Mengurangi Hutang (Piutang Usaha) konsumen</li>
                  </ul>
              </div>

              <table class="table table-borderless">
                <tr class="table-danger">
                  <td class="font-weight-bold align-middle" style="border-radius: 5px 0 0 5px;">Total Retur</td>
                  <td class="text-right" style="border-radius: 0 5px 5px 0;">
                    <div id="hitungTotal"></div>
                  </td>
                </tr>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="submit" class="btn btn-danger font-weight-bold px-4" id="btnSimpanRetur">
              <i class="fa fa-save mr-1"></i> Simpan Retur
          </button>
          <button type="button" class="btn btn-secondary px-3" data-dismiss="modal">
              <i class="fa fa-times mr-1"></i> Batal
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    $('#metodeVerifikasi').change(function() {
        if ($(this).val() === 'Tempo') {
            $('#id_pelanggan').prop('required', true);
            $('#pelangganError').removeClass('d-none');
        } else {
            $('#id_pelanggan').prop('required', false);
            $('#pelangganError').addClass('d-none');
        }
    });
});
</script>
