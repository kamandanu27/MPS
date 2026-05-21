<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">

    <div class="modal-content" id="dataShow">

    </div>

  </div>
</div>

<div class="modal fade" id="modalBarang" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">

    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Data Barang</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table id="tabelBarang" class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Barcode</th>
                <th>Nama barang</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md" role="document">
    <form id="formEditbarang">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Data Barang</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="table-responsive">
            <div class="form-group">
              <label>Nama Barang</label>
              <input type="hidden" name="id_modal" id="id_modal" class="form-control" readonly>
              <input type="text" name="nama_barang_modal" id="nama_barang_modal" class="form-control" readonly>
            </div>

            <div class="form-group">
              <label>Satuan</label>
              <input type="text" name="satuan_modal" id="satuan_modal" class="form-control" readonly>
            </div>

            <div class="form-group">
              <label>Harga</label>
              <input type="text" name="harga_beli_modal" id="harga_beli_modal" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Qty</label>
              <input type="number" name="qty_modal" id="qty_modal" class="form-control" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i>
            Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="modal " id="doBayarKasir" tabindex="-1" role="dialog" aria-labelledby="EditPostLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content ">
      <div class="modal-header modal-header-primary">
        <h5 class="modal-title" id="EditPostLabel"><i class="fa fa-check-square-o" aria-hidden="true"></i> Bayar
        </h5>
      </div>
      <form id="formBayarkasir">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <span class="col-sm-4">No Faktur</span>
                <div class="col-sm-8" id="divfaktur_beli">

                </div>
              </div>

              <div class="form-group row">
                <span class="col-sm-4">Tanggal</span>
                <div class="col-sm-8">
                  <input title="tanggal transaksi" class="form-control datepicker-here" type="date" id="tgl" name="tgl"
                    data-language="en" value="<?= date('Y-m-d') ?>">
                </div>
              </div>

              <div class="form-group row">
                <span class="col-sm-4">Supplier</span>
                <div class="col-sm-8">
                  <select id="id_supplier" name="id_supplier" class="form-control js-example-basic-single" width="100%">
                    <option value="">Pilih</option>
                    <?php foreach ($list_supplier as $row) { ?>
                      <option value="<?= $row->id ?>"><?= $row->nama_supplier ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <span class="col-sm-4">Memo</span>
                <div class="col-sm-8">
                  <textarea name="memo" id="memo" class="form-control" rows="2" placeholder="Catatan pembelian..."></textarea>
                </div>
              </div>
            </div>
            <div class="col-md-6">

              <table class="table">
                <tr class="grandTotal">
                  <td class="grandTotal">Grand Total</td>
                  <td class="grandTotal">
                    <div id="hitungTotal"></div>
                  </td>
                </tr>
                <tr>
                  <td style="width:100px">Metode Pembayaran</td>
                  <td>
                    <div class="radio">
                      <label>
                        <input type="radio" name="metode" id="metode2" value="Transfer" checked>
                        Tunai Transfer
                      </label>
                    </div>
                    <div class="radio">
                      <label>
                        <input type="radio" name="metode" id="metode3" value="Kredit">
                        Tempo / Kredit
                      </label>
                    </div>
                    <div id="div_jatuh_tempo" style="display:none;">
                      <label class="text-sm mt-2">Tgl Jatuh Tempo</label>
                      <input type="text" name="tgl_jatuh_tempo" id="tgl_jatuh_tempo_input"
                        class="form-control form-control-sm datepicker" autocomplete="off">
                    </div>
                  </td>
                  </td>
                </tr>

              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i>
            Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>