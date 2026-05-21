<?php
$data['title'] = 'POS Retur Penjualan';
$data['js']    = 'retur_jual_pos.js'; // Menggunakan JS POS baru
$this->load->view('layouts/header', $data);
// POS uses fullscreen layout - No Sidebar
?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
/* ============================================================
   POS LAYOUT OVERRIDE — strips AdminLTE chrome
   ============================================================ */
.main-sidebar, .main-header { display: none !important; }
.content-wrapper {
    margin-left: 0 !important;
    min-height: 100vh;
    padding: 0 !important;
    background: #0f172a !important;
}
body, h1, h2, h3, h4, h5, h6, .pc-name, .pc-price, .ch-invoice, .ch-date, .ct-name, .sum-lbl, .sum-val, .grand-lbl, .grand-val, #bayar-btn, #product-search, .cat-tab, .satuan-select, .qty-inp { 
    font-family: 'Inter', sans-serif !important; 
}

#pos-app {
    height: 100vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #0f172a;
}

/* ---- HEADER BAR ---- */
#pos-header {
    height: 52px;
    background: #0f172a;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 18px;
    border-bottom: 1px solid #1e293b;
    flex-shrink: 0;
}
.pos-brand {
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: .95rem;
    font-weight: 700;
    color: #f1f5f9;
}
.pos-brand i { color: #f43f5e; } /* Red for Retur */
.pos-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    font-size: .8rem;
    color: #64748b;
}
.pos-back {
    background: #1e293b;
    border: 1px solid #334155;
    border-radius: 7px;
    color: #94a3b8;
    font-size: .78rem;
    font-weight: 600;
    padding: 5px 12px;
    text-decoration: none;
    transition: all .2s;
}
.pos-back:hover { background: #334155; color: #f1f5f9; text-decoration: none; }

/* ---- BODY ---- */
#pos-body { display: flex; flex: 1; overflow: hidden; }

/* ============================================================
   LEFT PANEL — Products
   ============================================================ */
#pos-left {
    width: 38%;
    min-width: 320px;
    display: flex;
    flex-direction: column;
    background: #e8e8e8;
    border-right: 2px solid #d0d0d0;
    overflow: hidden;
}
.search-zone {
    padding: 12px 14px 10px;
    background: #e8e8e8;
    border-bottom: 1px solid #d0d0d0;
    flex-shrink: 0;
}
.search-wrap { position: relative; }
.search-wrap i {
    position: absolute;
    left: 13px; top: 50%;
    transform: translateY(-50%);
    color: #888; font-size: .9rem;
}
#product-search {
    width: 100%;
    border: 2px solid #cfcfcf;
    border-radius: 10px;
    padding: 10px 14px 10px 40px;
    font-size: .92rem;
    font-weight: 500;
    background: #f5f5f5;
    outline: none;
}
#cat-tabs {
    display: flex; gap: 6px; padding: 8px 14px;
    background: #e8e8e8; border-bottom: 1px solid #d0d0d0;
    overflow-x: auto; flex-shrink: 0;
    scrollbar-width: none;
}
.cat-tab {
    padding: 5px 14px; border-radius: 20px; font-size: .75rem; font-weight: 600;
    background: #d4d4d4; color: #555; cursor: pointer; white-space: nowrap; border: 1.5px solid transparent;
}
.cat-tab.active { background: #f43f5e; color: #fff; border-color: #f43f5e; }

#product-grid {
    flex: 1; overflow-y: auto; padding: 12px;
    display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 10px; align-content: start;
}
.product-card {
    background: #fff; border-radius: 12px; padding: 12px 10px 10px;
    cursor: pointer; transition: all .2s; border: 2px solid transparent;
    box-shadow: 0 1px 4px rgba(0,0,0,.07); text-align: center;
}
.product-card:hover { border-color: #f43f5e; transform: translateY(-2px); }

.pc-icon {
    width: 45px; height: 45px;
    background: linear-gradient(135deg, #fff1f2, #ffe4e6);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 8px;
    font-size: 1.2rem;
    color: #f43f5e;
}
.pc-name { font-size: .72rem; font-weight: 700; color: #1e293b; line-height: 1.3; margin-bottom: 5px; min-height: 2.6em; }
.pc-price { font-size: .78rem; font-weight: 800; color: #e11d48; }

/* ============================================================
   RIGHT PANEL — Cart
   ============================================================ */
#pos-right {
    width: 62%;
    display: flex;
    flex-direction: column;
    background: #f0f0f0;
    overflow: hidden;
}
#cart-header {
    padding: 8px 16px; background: #e0e0e0;
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid #c8c8c8; flex-shrink: 0;
}
.ch-invoice { font-size: .82rem; color: #6c757d; }
.ch-invoice strong { color: #e11d48; }

#cart-container { flex: 1; overflow-y: auto; background: #fff; }
#cart-table { width: 100%; border-collapse: collapse; }
#cart-table thead th {
    position: sticky; top: 0; background: #e0e0e0; color: #6c757d;
    font-size: .68rem; font-weight: 700; text-transform: uppercase;
    padding: 8px 10px; border-bottom: 2px solid #c8c8c8; z-index: 5;
}
#cart-table td { padding: 8px 10px; vertical-align: middle; font-size: .82rem; border-bottom: 1px solid #e8e8e8; }

.ct-name { font-weight: 700; color: #1e293b; max-width: 200px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* In-Cart Controls */
.satuan-select {
    background: #fff; border: 1px solid #ced4da; border-radius: 7px;
    color: #e11d48; font-size: .77rem; font-weight: 600; padding: 4px 7px;
    width: 100%; cursor: pointer; outline: none;
}
.qty-ctrl { display: flex; align-items: center; gap: 4px; }
.qty-btn {
    width: 27px; height: 27px; border-radius: 7px; border: 1px solid #ced4da;
    background: #f0f0f0; color: #6c757d; font-weight: 700; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
}
.qty-btn:hover { background: #f43f5e; color: #fff; border-color: #f43f5e; }
.qty-inp {
    width: 42px; text-align: center; background: #fff; border: 1px solid #ced4da;
    border-radius: 6px; color: #333; font-size: .85rem; font-weight: 700; padding: 3px 2px;
}
.ct-sub { color: #e11d48; font-weight: 700; }

/* SUMMARY & PAYMENT */
#order-summary { background: #e8e8e8; border-top: 1px solid #c8c8c8; flex-shrink: 0; }
.sum-row { display: flex; justify-content: space-between; padding: 8px 16px; border-bottom: 1px solid #d0d0d0; }
.sum-lbl { color: #64748b; font-size: .8rem; font-weight: 600; }
.sum-val { color: #1e293b; font-size: .85rem; font-weight: 700; }
.grand-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: #0f172a; }
.grand-lbl { color: #94a3b8; font-weight: 700; font-size: .82rem; text-transform: uppercase; }
.grand-val { color: #f43f5e; font-size: 1.6rem; font-weight: 900; }

#payment-bar { padding: 12px 16px; background: #0f172a; display: flex; gap: 10px; border-top: 1px solid #1e293b; }
#id_pelanggan, #metode {
    flex: 1; background: #1e293b; border: 1px solid #334155; border-radius: 8px;
    color: #e2e8f0; font-size: .8rem; padding: 8px 10px; outline: none;
}
#verif-btn {
    background: linear-gradient(135deg, #f43f5e, #be123c);
    border: none; border-radius: 10px; color: #fff; font-weight: 800;
    padding: 10px 24px; cursor: pointer; transition: all .2s;
}
#verif-btn:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 4px 15px rgba(244,63,94,.4); }
#verif-btn:disabled { opacity: .5; cursor: not-allowed; }

/* Skeleton */
.skel { background: #eee; border-radius: 12px; height: 120px; animation: pulse 1.5s infinite; }
@keyframes pulse { 0% {opacity:1} 50%{opacity:.5} 100%{opacity:1} }
</style>

<div id="pos-app">
    <div id="pos-header">
        <div class="pos-brand"><i class="fas fa-undo-alt"></i> POS RETUR PENJUALAN</div>
        <div class="pos-meta">
            <span><i class="fas fa-user-circle mr-1"></i><?= $this->session->userdata('username') ?? 'Kasir' ?></span>
            <a href="<?= site_url('retur_jual') ?>" class="pos-back"><i class="fas fa-history mr-1"></i>Riwayat</a>
        </div>
    </div>

    <div id="pos-body">
        <div id="pos-left">
            <div class="search-zone">
                <div class="search-wrap">
                    <i class="fas fa-barcode"></i>
                    <input type="text" id="product-search" placeholder="Scan barcode atau cari produk..." autofocus autocomplete="off">
                </div>
            </div>
            <div id="cat-tabs"><button class="cat-tab active" data-cat="all">Semua</button></div>
            <div id="product-grid"></div>
        </div>

        <div id="pos-right">
            <div id="cart-header">
                <div class="ch-invoice">Faktur: <strong id="hdr-invoice">---</strong></div>
                <div class="ch-date"><?= date('d M Y') ?></div>
                <button class="btn btn-xs btn-outline-secondary" onclick="clearCart()">Kosongkan</button>
            </div>
            <div id="cart-container">
                <table id="cart-table">
                    <thead>
                        <tr>
                            <th style="width:35%">Item</th>
                            <th style="width:20%">Satuan</th>
                            <th style="width:15%">Qty</th>
                            <th style="width:25%;text-align:right">Subtotal</th>
                            <th style="width:5%"></th>
                        </tr>
                    </thead>
                    <tbody id="cart-body"></tbody>
                </table>
            </div>
            
            <div id="order-summary">
                <div class="sum-row">
                    <span class="sum-lbl">Item Terpilih</span>
                    <span class="sum-val" id="total_qty">0</span>
                </div>
                <div class="grand-row">
                    <span class="grand-lbl">Total Nilai Retur</span>
                    <span class="grand-val" id="disp-total">Rp 0</span>
                </div>
            </div>

            <div id="payment-bar">
                <select id="id_pelanggan">
                    <option value="">-- Pilih Konsumen --</option>
                    <?php foreach ($list_pelanggan as $p): ?>
                    <option value="<?= $p->id ?>"><?= htmlspecialchars($p->nama_pelanggan) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="metode">
                    <option value="Tunai">Tunai / Potong Kas</option>
                    <option value="Tempo">Potong Piutang (Tempo)</option>
                </select>
                <button id="verif-btn" disabled onclick="showRecap()">
                    <i class="fas fa-check-circle mr-1"></i> VERIFIKASI
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Rekap Retur -->
<div class="modal fade" id="modalRekap" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-gradient-danger text-white border-bottom-0 py-3">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-receipt mr-2"></i> Rekap Retur Penjualan</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="recap-info mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">No. Faktur</span>
                        <span class="font-weight-bold text-dark" id="recap-faktur">---</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Konsumen</span>
                        <span class="font-weight-bold text-dark" id="recap-pelanggan">---</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Metode</span>
                        <span class="badge badge-danger text-uppercase p-2" id="recap-metode" style="font-size: 0.75rem;">---</span>
                    </div>
                </div>
                
                <div class="text-center p-4 bg-light rounded-lg">
                    <div class="text-muted small text-uppercase font-weight-bold mb-1">Total Nilai Retur</div>
                    <div class="h2 font-weight-bold text-danger mb-0" id="recap-total">Rp 0</div>
                </div>
            </div>
            <div class="modal-footer border-top-0 p-4">
                <button type="button" class="btn btn-light btn-lg px-4 font-weight-bold" data-dismiss="modal" style="border-radius: 10px;">BATAL</button>
                <button type="button" class="btn btn-danger btn-lg px-5 font-weight-bold shadow" id="btn-confirm-save" onclick="confirmSave()" style="border-radius: 10px;">
                    <i class="fas fa-save mr-2"></i> SIMPAN FINAL
                </button>
            </div>
        </div>
    </div>
</div>

<?php 
// Form modales or other requirements
$this->load->view('layouts/footer'); 
?>
