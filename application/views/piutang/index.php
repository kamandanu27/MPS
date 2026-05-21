<?php
$data['title'] = 'Data Piutang';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<style>
    .piutang-widget {
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        position: relative;
        overflow: hidden;
        transition: transform .2s, box-shadow .2s;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .12);
    }

    .piutang-widget:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, .18);
    }

    .piutang-widget .widget-icon {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 56px;
        opacity: .18;
    }

    .piutang-widget .widget-amount {
        font-size: 1.6rem;
        font-weight: 700;
    }

    .piutang-widget .widget-label {
        font-size: .78rem;
        opacity: .85;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: 4px;
    }

    .piutang-widget .widget-sub {
        font-size: .82rem;
        margin-top: 6px;
        opacity: .85;
    }

    .bg-grad-blue {
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
    }

    .bg-grad-green {
        background: linear-gradient(135deg, #065f46, #10b981);
    }

    .bg-grad-amber {
        background: linear-gradient(135deg, #92400e, #f59e0b);
    }

    .bg-grad-red {
        background: linear-gradient(135deg, #7f1d1d, #ef4444);
    }

    .piutang-card {
        border-radius: 14px;
        border: none;
        box-shadow: 0 2px 16px rgba(0, 0, 0, .07);
    }

    .piutang-card .card-header {
        border-radius: 14px 14px 0 0 !important;
        border-bottom: 1px solid #f0f0f0;
        background: #fff;
    }

    .badge-status-belum {
        background: #fee2e2;
        color: #dc2626;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: .75rem;
        font-weight: 600;
    }

    .badge-status-sebagian {
        background: #fef3c7;
        color: #d97706;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: .75rem;
        font-weight: 600;
    }

    .badge-status-lunas {
        background: #d1fae5;
        color: #059669;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: .75rem;
        font-weight: 600;
    }

    .badge-overdue {
        background: #fee2e2;
        color: #dc2626;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 600;
    }

    .badge-ok {
        background: #d1fae5;
        color: #059669;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 600;
    }

    .progress-piutang {
        height: 6px;
        border-radius: 4px;
        background-color: #e5e7eb;
    }

    .progress-piutang .progress-bar {
        border-radius: 4px;
        background: linear-gradient(90deg, #10b981, #059669);
    }

    /* Modal upgrade */
    .modal-piutang .modal-content {
        border-radius: 20px;
        border: none;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
    }

    .modal-piutang .modal-header-custom {
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
        color: #fff;
        padding: 20px 24px;
    }

    .modal-piutang .modal-header-custom .badge-faktur {
        background: rgba(255, 255, 255, .2);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: .8rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #6b7280;
        font-size: .83rem;
    }

    .info-value {
        font-weight: 600;
        color: #111827;
        font-size: .9rem;
    }

    .summary-box {
        background: #f0fdf4;
        border-radius: 12px;
        padding: 16px;
    }

    .summary-box.danger {
        background: #fff1f2;
    }

    .form-bayar-input {
        border-radius: 10px;
        padding: 12px;
        border: 1px solid #e5e7eb;
        height: auto;
    }

    select.form-bayar-input {
        padding: 8px 12px;
        height: 48px;
    }

    .form-bayar-input {
        border-radius: 10px;
        border: 2px solid #e5e7eb;
        padding: 10px 14px;
        font-size: 1rem;
        transition: border-color .2s;
    }

    .form-bayar-input:focus {
        border-color: #2563eb;
        box-shadow: none;
    }
</style>

<div class="content-wrapper" style="background: #f8fafc;">
    <section class="content-header" style="padding: 24px 24px 0;">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col">
                    <h1 class="font-weight-bold text-dark mb-0" style="font-size: 1.6rem;">
                        <i class="fas fa-file-invoice-dollar mr-2 text-primary"></i> Data Piutang Pelanggan
                    </h1>
                    <p class="text-muted mb-0" style="font-size: .85rem;">Kelola tagihan dan pembayaran piutang dari
                        pelanggan</p>
                </div>
                <div class="col-auto">
                    <span class="text-muted" style="font-size: .83rem;"><i class="far fa-calendar-alt mr-1"></i>
                        <?= date('d F Y') ?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="content" style="padding: 20px 24px;">
        <div class="container-fluid">

            <!-- WIDGETS -->
            <div class="row mb-4">
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="piutang-widget bg-grad-blue">
                        <div class="widget-label">Total Invoice Piutang</div>
                        <div class="widget-amount"><?= $count_invoice ?> Faktur</div>
                        <div class="widget-sub"><i class="fas fa-file-alt mr-1"></i> Menunggu pembayaran</div>
                        <i class="fas fa-receipt widget-icon"></i>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="piutang-widget bg-grad-amber">
                        <div class="widget-label">Total Piutang</div>
                        <div class="widget-amount">Rp <?= number_format($total_piutang, 0, ',', '.') ?></div>
                        <div class="widget-sub"><i class="fas fa-arrow-up mr-1"></i> Nilai tagihan keseluruhan</div>
                        <i class="fas fa-hand-holding-usd widget-icon"></i>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="piutang-widget bg-grad-green">
                        <div class="widget-label">Sudah Terbayar</div>
                        <div class="widget-amount">Rp <?= number_format($total_dibayar, 0, ',', '.') ?></div>
                        <div class="widget-sub"><i class="fas fa-check-circle mr-1"></i> Total pembayaran diterima</div>
                        <i class="fas fa-check-double widget-icon"></i>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="piutang-widget bg-grad-red">
                        <div class="widget-label">Sisa Piutang</div>
                        <div class="widget-amount">Rp <?= number_format($total_sisa, 0, ',', '.') ?></div>
                        <div class="widget-sub"><i class="fas fa-exclamation-circle mr-1"></i>
                            <?= $total_overdue ?> faktur jatuh tempo
                        </div>
                        <i class="fas fa-clock widget-icon"></i>
                    </div>
                </div>
            </div>

            <!-- TABEL PIUTANG -->
            <div class="card piutang-card">
                <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                    <div>
                        <h5 class="font-weight-bold mb-0 text-dark">Data Semua Piutang</h5>
                        <small class="text-muted">Kelola seluruh riwayat piutang pelanggan</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <select id="filterPelanggan" class="form-control form-control-sm mr-2"
                            style="width:200px; border-radius:10px;">
                            <option value="">Semua Pelanggan</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= $c->id ?>"><?= htmlspecialchars($c->nama_pelanggan) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select id="filterStatus" class="form-control form-control-sm mr-2"
                            style="width:150px; border-radius:10px;">
                            <option value="">Semua Status</option>
                            <option value="overdue">Jatuh Tempo</option>
                            <option value="belum">Belum Bayar</option>
                            <option value="sebagian">Bayar Sebagian</option>
                            <option value="lunas">Lunas</option>
                        </select>
                        <button class="btn btn-sm btn-outline-secondary" onclick="reload_table()"
                            style="border-radius:10px;">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="tabelPiutang" class="table table-hover mb-0" style="font-size: .88rem; width: 100%;">
                            <thead style="background: #f8fafc; border-top: 2px solid #e5e7eb;">
                                <tr>
                                    <th class="pl-4" style="width:45px;">#</th>
                                    <th>No Faktur</th>
                                    <th>Pelanggan</th>
                                    <th>Tgl Transaksi</th>
                                    <th>Jatuh Tempo</th>
                                    <th class="text-right">Total Piutang</th>
                                    <th class="text-right">Sudah Bayar</th>
                                    <th class="text-right">Sisa</th>
                                    <th>Progres</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data ditransfer via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- MODAL DETAIL & BAYAR -->
<div class="modal fade modal-piutang" id="modalBayarPiutang" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header-custom">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:.8rem; opacity:.8; margin-bottom:4px;"><i
                                class="fas fa-file-invoice mr-1"></i> Detail Piutang</div>
                        <h5 class="mb-0 font-weight-bold" id="modalFakturTitle">-</h5>
                    </div>
                    <div class="d-flex align-items-center">
                        <span id="modalStatusBadge" class="badge-faktur mr-3"></span>
                        <button type="button" class="close text-white" data-dismiss="modal"
                            style="opacity:1; font-size:1.3rem;">&times;</button>
                    </div>
                </div>
            </div>
            <div class="modal-body p-0" id="modalBody">
                <div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>