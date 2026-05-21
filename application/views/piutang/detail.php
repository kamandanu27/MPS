<div class="modal-header">
    <h5 class="modal-title">Detail & Bayar Piutang #<?= $piutang->no_faktur ?></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span>&times;</span>
    </button>
</div>
<div class="modal-body">
    <div class="row">
        <div class="col-md-6 border-right">
            <h6>Informasi Piutang</h6>
            <table class="table table-sm">
                <tr><td>No Faktur</td><td>: <?= $piutang->no_faktur ?></td></tr>
                <tr><td>Tanggal</td><td>: <?= $piutang->tgl ?></td></tr>
                <tr><td>Pelanggan</td><td>: <?= $piutang->nama_pelanggan ?></td></tr>
                <tr><td>Total Piutang</td><td>: <?= rupiah($piutang->hutang_total) ?></td></tr>
                <tr><td>Sudah Bayar</td><td>: <?= rupiah($piutang->hutang_dibayar) ?></td></tr>
                <tr><td>Sisa Piutang</td><td><b class="text-danger">: <?= rupiah($piutang->hutang_sisa) ?></b></td></tr>
            </table>

            <hr>
            <h6>Input Pembayaran</h6>
            <form id="formBayarPiutang">
                <input type="hidden" name="id_penjualan" value="<?= $piutang->id ?>">
                <div class="form-group row">
                    <label class="col-sm-4">Tgl Bayar</label>
                    <div class="col-sm-8">
                        <input type="text" name="tgl" class="form-control datepicker" value="<?= date('d/m/Y') ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Jumlah Bayar</label>
                    <div class="col-sm-8">
                        <input type="number" name="bayar" class="form-control" max="<?= $piutang->hutang_sisa ?>" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-block btn-primary"><i class="fa fa-save"></i> Simpan Pembayaran</button>
            </form>
        </div>
        <div class="col-md-6">
            <h6>Riwayat Pembayaran</h6>
            <table class="table table-sm table-bordered">
                <thead>
                    <tr><th>Tanggal</th><th>Jumlah Bayar</th></tr>
                </thead>
                <tbody>
                    <?php if (!$history): ?>
                    <tr><td colspan="2" class="text-center">Belum ada pembayaran</td></tr>
                    <?php else: ?>
                        <?php foreach ($history as $h): ?>
                        <tr><td><?= $h->tgl ?></td><td><?= rupiah($h->bayar) ?></td></tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$('#formBayarPiutang').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: '<?= site_url('piutang/proses_bayar') ?>',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'JSON',
        success: function(res) {
            if (res.status) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Pembayaran berhasil disimpan',
                    timer: 1500
                }).then(() => {
                    location.reload();
                });
            }
        }
    });
});
</script>
