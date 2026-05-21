<div class="modal-header">
    <h5 class="modal-title">Detail & Bayar Hutang #<?= $hutang->no_faktur ?></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span>&times;</span>
    </button>
</div>
<div class="modal-body">
    <div class="row">
        <div class="col-md-6 border-right">
            <h6>Informasi Hutang</h6>
            <table class="table table-sm">
                <tr><td>No Faktur</td><td>: <?= $hutang->no_faktur ?></td></tr>
                <tr><td>Tanggal</td><td>: <?= $hutang->tgl ?></td></tr>
                <tr><td>Jatuh Tempo</td><td>: <?= $hutang->tgl_jatuh_tempo ? $hutang->tgl_jatuh_tempo : '-' ?></td></tr>
                <tr><td>Supplier</td><td>: <?= $hutang->nama_supplier ?></td></tr>
                <tr><td>Total Hutang</td><td>: <?= rupiah($hutang->hutang_total) ?></td></tr>
                <tr><td>Sudah Bayar</td><td>: <?= rupiah($hutang->hutang_dibayar) ?></td></tr>
                <tr><td>Sisa Hutang</td><td><b class="text-danger">: <?= rupiah($hutang->hutang_sisa) ?></b></td></tr>
            </table>

            <hr>
            <h6>Input Pembayaran</h6>
            <form id="formBayarHutang">
                <input type="hidden" name="id_pembelian" value="<?= $hutang->id ?>">
                <div class="form-group row">
                    <label class="col-sm-4 text-sm">Tgl Bayar</label>
                    <div class="col-sm-8">
                        <input type="date" name="tgl" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 text-sm">Jumlah Bayar</label>
                    <div class="col-sm-8">
                        <input type="number" name="bayar" class="form-control form-control-sm" max="<?= $hutang->hutang_sisa ?>" required>
                    </div>
                </div>
                <div class="alert alert-info py-2" style="font-size: 13px;">
                    <i class="fa fa-info-circle"></i> Pembayaran menggunakan sistem <strong>Transfer</strong> dan akan mengurangi <strong>Saldo Bank</strong>.
                </div>
                <button type="submit" class="btn btn-block btn-success btn-sm"><i class="fa fa-save"></i> Simpan Pembayaran</button>
            </form>
        </div>
        <div class="col-md-6">
            <h6>Riwayat Pembayaran</h6>
            <div class="table-responsive">
                <table class="table table-sm table-bordered" style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th>No Faktur</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$history): ?>
                        <tr><td colspan="4" class="text-center">Belum ada pembayaran</td></tr>
                        <?php else: ?>
                            <?php foreach ($history as $h): ?>
                            <tr>
                                <td><?= $h->no_faktur ?></td>
                                <td><?= $h->tgl ?></td>
                                <td><?= rupiah($h->bayar) ?></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button class="btn btn-xs btn-warning" onclick="editHistory(<?= $h->id ?>)"><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-xs btn-danger" onclick="hapusHistory(<?= $h->id ?>)"><i class="fa fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Pembayaran -->
<div class="modal fade" id="modalEditBayar" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Edit Pembayaran</h6>
                <button type="button" class="close" onclick="$('#modalEditBayar').modal('hide')"><span>&times;</span></button>
            </div>
            <form id="formEditBayarHutang">
                <div class="modal-body">
                    <input type="hidden" name="id_bayar" id="edit_id_bayar">
                    <div class="form-group">
                        <label>Tgl</label>
                        <input type="date" name="tgl" id="edit_tgl" class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group">
                        <label>Bayar</label>
                        <input type="number" name="bayar" id="edit_bayar" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm btn-block">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$('#formBayarHutang').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: '<?= site_url('hutang/proses_bayar') ?>',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'JSON',
        success: function(res) {
            if (res.status) {
                Swal.fire({icon: 'success', title: 'Berhasil', text: 'Pembayaran disimpan.', timer: 1000, showConfirmButton: false});
                showDetail(<?= $hutang->id ?>);
            }
        }
    });
});

$('#formEditBayarHutang').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: '<?= site_url('hutang/update_bayar') ?>',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'JSON',
        success: function(res) {
            if (res.status) {
                $('#modalEditBayar').modal('hide');
                Swal.fire({icon: 'success', title: 'Berhasil', text: 'Pembayaran diperbarui.', timer: 1000, showConfirmButton: false});
                showDetail(<?= $hutang->id ?>);
            }
        }
    });
});

function editHistory(id) {
    $.get('<?= site_url('hutang/get_bayar/') ?>' + id, function(data) {
        $('#edit_id_bayar').val(data.id);
        $('#edit_tgl').val(data.tgl);
        $('#edit_bayar').val(data.bayar);
        $('#modalEditBayar').modal('show');
    }, 'json');
}

function hapusHistory(id) {
    Swal.fire({
        title: 'Hapus Pembayaran?',
        text: "Saldo hutang akan kembali seperti semula. Lanjutkan?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            $.get('<?= site_url('hutang/hapus_bayar/') ?>' + id, function(res) {
                Swal.fire({icon: 'success', title: 'Terhapus', text: 'Pembayaran dihapus.', timer: 1000, showConfirmButton: false});
                showDetail(<?= $hutang->id ?>);
            }, 'json');
        }
    });
}
</script>
