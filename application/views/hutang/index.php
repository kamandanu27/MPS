<?php
$data['title'] = 'Hutang Supplier';
$data['js'] = 'hutang.js';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<style>
    :root {
        --primary: #1e293b;
        --accent: #3b82f6;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
    }

    .content-wrapper { background: #f8fafc; }
    
    .page-header {
        background: #fff;
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 2rem;
    }

    .widget-card {
        border-radius: 16px;
        padding: 20px;
        color: #fff;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        height: 100%;
    }

    .widget-card:hover { transform: translateY(-3px); }
    .widget-card i { position: absolute; right: 15px; bottom: 15px; font-size: 3rem; opacity: 0.15; }
    .widget-label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.9; margin-bottom: 8px; }
    .widget-val { font-size: 1.5rem; font-weight: 800; }
    .widget-sub { font-size: 0.85rem; margin-top: 8px; opacity: 0.85; }

    .bg-gradient-primary { background: linear-gradient(135deg, #1e293b, #334155); }
    .bg-gradient-success { background: linear-gradient(135deg, #059669, #10b981); }
    .bg-gradient-danger { background: linear-gradient(135deg, #b91c1c, #ef4444); }
    .bg-gradient-warning { background: linear-gradient(135deg, #b45309, #f59e0b); }

    .main-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.05);
        background: #fff;
    }

    .card-header {
        background: transparent !important;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.25rem 1.5rem;
    }

    .filter-group {
        display: flex;
        gap: 8px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
    }

    .btn-filter {
        border: none !important;
        border-radius: 10px !important;
        padding: 8px 16px !important;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s;
    }

    /* DataTable Overrides */
    #tabelHutang_wrapper .dataTables_filter input {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 8px 12px;
        margin-left: 10px;
    }

    #tabelHutang thead th {
        background: #f8fafc;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0;
        padding: 15px;
    }

    #tabelHutang tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .progress { border-radius: 10px; }
</style>

<div class="content-wrapper">
    <div class="page-header">
        <h4 class="m-0 font-weight-bold text-dark"><i class="fas fa-truck-loading mr-2 text-primary"></i> Hutang Supplier</h4>
        <p class="text-muted small m-0 mt-1">Kelola dan pantau seluruh tagihan pembelian kepada supplier.</p>
    </div>

    <section class="content px-4">
        <div class="container-fluid">
            <!-- Widgets -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="widget-card bg-gradient-primary">
                        <div class="widget-label">Total Hutang</div>
                        <div class="widget-val">Rp <?= number_format($stats['total_hutang'], 0, ',', '.') ?></div>
                        <div class="widget-sub">Total akumulasi pembelian kredit</div>
                        <i class="fas fa-file-invoice"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="widget-card bg-gradient-success">
                        <div class="widget-label">Total Terbayar</div>
                        <div class="widget-val">Rp <?= number_format($stats['total_lunas'], 0, ',', '.') ?></div>
                        <div class="widget-sub text-white-50"><?= round(($stats['total_lunas'] / ($stats['total_hutang'] ?: 1)) * 100) ?>% dari total hutang</div>
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="widget-card bg-gradient-warning">
                        <div class="widget-label">Sisa Tabungan</div>
                        <div class="widget-val">Rp <?= number_format($stats['total_sisa'], 0, ',', '.') ?></div>
                        <div class="widget-sub"><?= $stats['count_active'] ?> Tagihan Masih Aktif</div>
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="widget-card bg-gradient-danger">
                        <div class="widget-label">Jatuh Tempo</div>
                        <div class="widget-val"><?= $stats['count_overdue'] ?> Tagihan</div>
                        <div class="widget-sub text-white-50">Harap segera dilakukan pelunasan</div>
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>

            <!-- Main List -->
            <div class="card main-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0 font-weight-bold text-dark">Data Tagihan</h5>
                    <div class="filter-group">
                        <button class="btn btn-filter btn-primary active" data-filter="semua">Semua</button>
                        <button class="btn btn-filter btn-outline-primary" data-filter="belum_lunas">Belum Lunas</button>
                        <button class="btn btn-filter btn-outline-primary" data-filter="jatuh_tempo">Jatuh Tempo</button>
                        <button class="btn btn-filter btn-outline-primary" data-filter="lunas">Lunas</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabelHutang" class="table w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Faktur</th>
                                    <th>Supplier</th>
                                    <th>Tgl Faktur</th>
                                    <th>Jatuh Tempo</th>
                                    <th class="text-right">Total</th>
                                    <th class="text-right">Dibayar</th>
                                    <th class="text-right">Sisa</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php $this->load->view('layouts/footer'); ?>
