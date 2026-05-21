<div class="modal-header bg-gradient-info text-white">
    <h5 class="modal-title font-weight-bold"><i class="fas fa-eye mr-2"></i> Detail Stok Opname</h5>
    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
</div>
<div class="modal-body pb-4">
    <div class="row mb-4">
        <div class="col-6">
            <label class="text-muted small font-weight-bold text-uppercase mb-0">No Faktur</label>
            <p class="font-weight-bold text-dark mb-0"><?= $opname['no_faktur'] ?></p>
        </div>
        <div class="col-6 text-right">
            <label class="text-muted small font-weight-bold text-uppercase mb-0">Tanggal</label>
            <p class="font-weight-bold text-dark mb-0"><?= date_indo($opname['tgl']) ?></p>
        </div>
        <div class="col-12 mt-2">
            <label class="text-muted small font-weight-bold text-uppercase mb-0">Keterangan</label>
            <p class="text-dark mb-0"><?= $opname['keterangan'] ?: '-' ?></p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped" width="100%">
            <thead class="bg-light text-muted small text-uppercase">
                <tr>
                    <th>Nama Barang</th>
                    <th class="text-center">Sistem</th>
                    <th class="text-center">Fisik</th>
                    <th class="text-center">Selisih</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($details as $d): ?>
                <tr>
                    <td><?= $d->nama_barang ?> <small class="text-muted d-block"><?= $d->barcode ?></small></td>
                    <td class="text-center"><?= $d->stok_sistem ?></td>
                    <td class="text-center"><?= $d->stok_fisik ?></td>
                    <td class="text-center">
                        <?php if ($d->selisih > 0): ?>
                            <span class="badge badge-success font-weight-bold">+<?= $d->selisih ?></span>
                        <?php elseif ($d->selisih < 0): ?>
                            <span class="badge badge-danger font-weight-bold"><?= $d->selisih ?></span>
                        <?php else: ?>
                            <span class="text-muted">0</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="modal-footer bg-light">
    <button type="button" class="btn btn-secondary font-weight-bold px-4" data-dismiss="modal text-uppercase small">Tutup</button>
</div>
