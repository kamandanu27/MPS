<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark font-weight-bold">
                        <i class="fas fa-lightbulb text-warning mr-2"></i> Rekomendasi Order
                    </h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Summary Widgets -->
            <div class="row">
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box shadow-sm border-0" style="border-radius:12px;">
                        <span class="info-box-icon bg-info elevation-1" style="border-radius:10px;"><i class="fas fa-boxes"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted small font-weight-bold">Total Rekomendasi</span>
                            <span class="info-box-number h4 mb-0"><?= $summary['total_rekomendasi'] ?> <small>Item</small></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box shadow-sm border-0" style="border-radius:12px;">
                        <span class="info-box-icon bg-danger elevation-1" style="border-radius:10px;"><i class="fas fa-exclamation-triangle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted small font-weight-bold">Item Urgent</span>
                            <span class="info-box-number h4 mb-0"><?= $summary['total_urgent'] ?> <small>Item</small></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box shadow-sm border-0" style="border-radius:12px;">
                        <span class="info-box-icon bg-warning elevation-1" style="border-radius:10px;"><i class="fas fa-clock"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted small font-weight-bold">Item Warning</span>
                            <span class="info-box-number h4 mb-0"><?= $summary['total_warning'] ?> <small>Item</small></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box shadow-sm border-0 bg-gradient-success" style="border-radius:12px;">
                        <span class="info-box-icon elevation-0 bg-transparent"><i class="fas fa-hand-holding-usd"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text small font-weight-bold opacity-75">Estimasi Investasi</span>
                            <span class="info-box-number h4 mb-0">Rp <?= rupiah($summary['estimasi_investasi']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formula Explanation -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0 mb-4" style="border-radius:12px; background: #eef2f7;">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <div class="small text-muted py-1">
                                    <i class="fas fa-info-circle text-info mr-1"></i> <strong>Rumus Perhitungan:</strong>
                                </div>
                                <div class="d-flex flex-wrap" style="gap: 15px;">
                                    <div class="small"><span class="badge badge-secondary p-1">ADS</span> = <span class="text-dark">Total Jual (30hr) / 30</span></div>
                                    <div class="small"><span class="badge badge-secondary p-1">Sisa Hari</span> = <span class="text-dark">Stok / ADS</span></div>
                                    <div class="small"><span class="badge badge-secondary p-1">Saran Order</span> = <span class="text-dark">(ADS &times; 30) - Stok</span></div>
                                </div>
                                <div class="small py-1">
                                    <span class="badge badge-danger">Urgent</span> < <span class="text-dark">3 Hari</span> &nbsp;|&nbsp; 
                                    <span class="badge badge-warning">Warning</span> < <span class="text-dark">7 Hari</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Card -->
            <div class="card shadow-sm border-0" style="border-radius:15px;">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-list mr-1"></i> Daftar Saran Re-Order Produk</h3>
                        
                        <!-- Supplier Filter -->
                        <div class="card-tools">
                            <form action="<?= current_url() ?>" method="GET" class="form-inline">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0"><i class="fas fa-truck"></i></span>
                                    </div>
                                    <select name="supplier" class="form-control form-control-sm border-left-0" onchange="this.form.submit()" style="min-width: 200px; border-radius: 0 4px 4px 0;">
                                        <option value="">-- Semua Supplier --</option>
                                        <?php foreach($list_supplier as $s): ?>
                                            <option value="<?= $s->id ?>" <?= $selected_supplier == $s->id ? 'selected' : '' ?>><?= $s->nama_supplier ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0" id="tableRecommend">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Produk</th>
                                    <th class="text-center">Stok Sisa</th>
                                    <th class="text-center">ADS (30hr)</th>
                                    <th class="text-center">Sisa Hari</th>
                                    <th class="text-center">Saran Order</th>
                                    <th>Last Supplier</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($recommendations)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fas fa-check-circle fa-3x mb-3 text-success d-block"></i>
                                            Semua stok aman atau tidak ada data yang memenuhi kriteria.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach($recommendations as $r): ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td>
                                                <div class="font-weight-bold text-dark"><?= $r['nama_barang'] ?></div>
                                                <div class="small text-muted"><?= $r['barcode'] ?> | <?= $r['kategori'] ?></div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-light border"><?= $r['stok'] ?> <?= $r['satuan'] ?></span>
                                                <div class="small text-muted mt-1">Limit: <?= $r['stok_limit'] ?></div>
                                            </td>
                                            <td class="text-center">
                                                <div class="font-weight-bold text-primary"><?= number_format($r['ads'], 2) ?></div>
                                                <div class="small text-muted">unit/hari</div>
                                            </td>
                                            <td class="text-center">
                                                <?php 
                                                    $days_class = 'text-success';
                                                    if ($r['days_left'] < 3) $days_class = 'text-danger font-weight-bold';
                                                    elseif ($r['days_left'] < 7) $days_class = 'text-warning font-weight-bold';
                                                ?>
                                                <div class="<?= $days_class ?> h5 mb-0">
                                                    <?= ($r['days_left'] >= 999) ? '∞' : round($r['days_left']) ?>
                                                </div>
                                                <div class="small text-muted">Hari lagi</div>
                                            </td>
                                            <td class="text-center">
                                                <div class="h5 mb-0 text-success font-weight-bold"><?= $r['saran_order'] ?></div>
                                                <div class="small text-muted"><?= $r['satuan'] ?></div>
                                            </td>
                                            <td class="vertical-middle">
                                                <span class="small"><i class="fas fa-truck-loading mr-1 text-muted"></i> <?= $r['last_supplier_name'] ?></span>
                                            </td>
                                            <td class="text-center vertical-middle">
                                                <?php 
                                                    $badge_class = 'badge-success';
                                                    if ($r['status'] === 'Urgent') $badge_class = 'badge-danger animate-pulse';
                                                    elseif ($r['status'] === 'Warning') $badge_class = 'badge-warning';
                                                ?>
                                                <span class="badge <?= $badge_class ?> px-3 py-2 text-uppercase" style="letter-spacing: 0.5px; font-size: 0.7rem;">
                                                    <?= $r['status'] ?>
                                                </span>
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
    </section>
</div>

<style>
.vertical-middle { vertical-align: middle !important; }
.animate-pulse {
    animation: pulse-red 2s infinite;
}
@keyframes pulse-red {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(220, 53, 69, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
}
</style>

<script>
$(function(){
    $('#tableRecommend').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "pageLength": 25
    });
});
</script>

<?php $this->load->view('layouts/footer'); ?>
