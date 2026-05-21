<?php
$data['title'] = 'Kasir Retail - POS';
$data['js'] = 'kasir.js';
$this->load->view('layouts/header', $data);
// Intentionally NOT loading sidebar — POS uses fullscreen layout
?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">
<style>
    /* ============================================================
   POS LAYOUT OVERRIDE — strips AdminLTE chrome
   ============================================================ */
    .main-sidebar,
    .main-header {
        display: none !important;
    }

    .content-wrapper {
        margin-left: 0 !important;
        min-height: 100vh;
        padding: 0 !important;
        background: #0f172a !important;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    body,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .pc-name,
    .pc-price,
    .ch-invoice,
    .ch-date,
    .ct-name,
    .sum-lbl,
    .sum-val,
    .grand-lbl,
    .grand-val,
    #bayar-btn,
    #product-search,
    .cat-tab,
    .satuan-select,
    .qty-inp {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    }

    /* Ensure FA icons use their own font */
    .fas,
    .far,
    .fab,
    .fa {
        font-family: inherit !important;
        font-family: "Font Awesome 5 Free" !important;
    }

    .fas,
    .fa {
        font-weight: 900 !important;
    }

    .far {
        font-weight: 400 !important;
    }

    .fab {
        font-family: "Font Awesome 5 Brands" !important;
    }

    /* ============================================================
   POS APP WRAPPER
   ============================================================ */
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
        z-index: 20;
    }

    .pos-brand {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: .95rem;
        font-weight: 700;
        color: #f1f5f9;
    }

    .pos-live-dot {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        animation: livePulse 2s infinite;
    }

    @keyframes livePulse {

        0%,
        100% {
            opacity: 1
        }

        50% {
            opacity: .3
        }
    }

    .pos-meta {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: .8rem;
        color: #64748b;
    }

    #pos-clock {
        font-weight: 700;
        font-size: .95rem;
        color: #e2e8f0;
        font-variant-numeric: tabular-nums;
        letter-spacing: .5px;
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

    .pos-back:hover {
        background: #334155;
        color: #f1f5f9;
        text-decoration: none;
    }

    /* ---- BODY ---- */
    #pos-body {
        display: flex;
        flex: 1;
        overflow: hidden;
    }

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

    /* Search */
    .search-zone {
        padding: 12px 14px 10px;
        background: #e8e8e8;
        border-bottom: 1px solid #d0d0d0;
        flex-shrink: 0;
    }

    .search-wrap {
        position: relative;
    }

    .search-wrap i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: .9rem;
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
        transition: all .2s;
    }

    #product-search:focus {
        border-color: #3b82f6;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, .1);
    }

    /* Category Tabs */
    #cat-tabs {
        display: flex;
        gap: 6px;
        padding: 8px 14px;
        background: #e8e8e8;
        border-bottom: 1px solid #d0d0d0;
        overflow-x: auto;
        flex-shrink: 0;
        scrollbar-width: none;
    }

    #cat-tabs::-webkit-scrollbar {
        display: none;
    }

    .cat-tab {
        padding: 5px 14px;
        border-radius: 20px;
        font-size: .75rem;
        font-weight: 600;
        background: #d4d4d4;
        color: #555;
        cursor: pointer;
        white-space: nowrap;
        border: 1.5px solid transparent;
        transition: all .2s;
        flex-shrink: 0;
    }

    .cat-tab:hover {
        background: #c8c8c8;
    }

    .cat-tab.active {
        background: #3b82f6;
        color: #fff;
        border-color: #3b82f6;
    }

    /* Product Grid */
    #product-grid {
        flex: 1;
        overflow-y: auto;
        padding: 12px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(128px, 1fr));
        gap: 10px;
        align-content: start;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    #product-grid::-webkit-scrollbar {
        width: 4px;
    }

    #product-grid::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 2px;
    }

    .product-card {
        background: #fff;
        border-radius: 12px;
        padding: 12px 10px 10px;
        cursor: pointer;
        transition: all .2s;
        border: 2px solid transparent;
        box-shadow: 0 1px 4px rgba(0, 0, 0, .07);
        position: relative;
        text-align: center;
        user-select: none;
    }

    .product-card:hover {
        border-color: #3b82f6;
        box-shadow: 0 4px 18px rgba(59, 130, 246, .18);
        transform: translateY(-2px);
    }

    .product-card:active {
        transform: translateY(0);
        box-shadow: 0 1px 4px rgba(0, 0, 0, .07);
    }

    .product-card.out-of-stock {
        opacity: .45;
        pointer-events: none;
        filter: grayscale(.5);
    }

    .product-card.flash-add {
        animation: flashAdd .4s ease;
    }

    @keyframes flashAdd {

        0%,
        100% {
            border-color: transparent
        }

        50% {
            border-color: #10b981;
            background: #f0fdf4
        }
    }

    .pc-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        font-size: 1.35rem;
        color: #3b82f6;
    }

    .pc-name {
        font-size: .72rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.3;
        margin-bottom: 5px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2em;
    }

    .pc-price {
        font-size: .78rem;
        font-weight: 800;
        color: #2563eb;
        margin-bottom: 5px;
    }

    .pc-stock {
        font-size: .67rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        display: inline-block;
    }

    .stock-ok {
        background: #dcfce7;
        color: #15803d;
    }

    .stock-low {
        background: #fef3c7;
        color: #b45309;
    }

    .stock-gone {
        background: #fee2e2;
        color: #b91c1c;
    }

    .ms-badge {
        position: absolute;
        top: 7px;
        right: 7px;
        background: #7c3aed;
        color: #fff;
        border-radius: 5px;
        font-size: .58rem;
        font-weight: 800;
        padding: 1px 5px;
        letter-spacing: .03em;
    }

    /* Skeleton */
    .skel {
        background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.4s infinite;
        border-radius: 12px;
        height: 130px;
    }

    @keyframes shimmer {
        0% {
            background-position: 200% 0
        }

        100% {
            background-position: -200% 0
        }
    }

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

    /* Cart Header */
    #cart-header {
        padding: 8px 16px;
        background: #e0e0e0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #c8c8c8;
        flex-shrink: 0;
    }

    .ch-invoice {
        font-size: .82rem;
        color: #6c757d;
    }

    .ch-invoice strong {
        color: #1d4ed8;
        letter-spacing: .3px;
    }

    .ch-date {
        font-size: .78rem;
        color: #6c757d;
    }

    .ch-clear {
        background: rgba(220, 53, 69, .1);
        border: 1px solid rgba(220, 53, 69, .3);
        border-radius: 6px;
        color: #dc3545;
        font-size: .73rem;
        font-weight: 600;
        padding: 4px 10px;
        cursor: pointer;
        transition: all .2s;
    }

    .ch-clear:hover {
        background: rgba(220, 53, 69, .2);
    }

    /* Cart Table */
    #cart-container {
        flex: 1;
        overflow-y: auto;
        background: #fff;
        scrollbar-width: thin;
        scrollbar-color: #ccc transparent;
    }

    #cart-container::-webkit-scrollbar {
        width: 5px;
    }

    #cart-container::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 3px;
    }

    #cart-table {
        width: 100%;
        border-collapse: collapse;
    }

    #cart-table thead th {
        position: sticky;
        top: 0;
        background: #e0e0e0;
        color: #6c757d;
        font-size: .68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        padding: 8px 10px;
        border-bottom: 2px solid #c8c8c8;
        z-index: 5;
    }

    #cart-table tbody tr {
        border-bottom: 1px solid #e8e8e8;
        transition: background .15s;
        background: #fff;
    }

    #cart-table tbody tr:hover {
        background: #fafafa;
    }

    #cart-table td {
        padding: 8px 10px;
        vertical-align: middle;
        font-size: .82rem;
        color: #333;
    }

    .ct-name {
        font-weight: 700;
        color: #1e293b;
        display: block;
        max-width: 190px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Satuan Select */
    .satuan-select {
        background: #fff;
        border: 1px solid #ced4da;
        border-radius: 7px;
        color: #1d4ed8;
        font-size: .77rem;
        font-weight: 600;
        padding: 5px 7px;
        width: 100%;
        cursor: pointer;
        transition: border-color .2s;
        outline: none;
    }

    .satuan-select:focus {
        border-color: #3b82f6;
    }

    /* Qty Controls */
    .qty-ctrl {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .qty-btn {
        width: 27px;
        height: 27px;
        border-radius: 7px;
        border: 1px solid #ced4da;
        background: #f0f0f0;
        color: #6c757d;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all .15s;
        padding: 0;
        line-height: 1;
    }

    .qty-btn:hover {
        background: #3b82f6;
        color: #fff;
        border-color: #3b82f6;
    }

    .qty-btn.del-qty:hover {
        background: #dc3545;
        border-color: #dc3545;
        color: #fff;
    }

    .qty-inp {
        width: 42px;
        text-align: center;
        background: #fff;
        border: 1px solid #ced4da;
        border-radius: 6px;
        color: #333;
        font-size: .85rem;
        font-weight: 700;
        padding: 4px 2px;
        outline: none;
        -moz-appearance: textfield;
    }

    .qty-inp:focus {
        border-color: #3b82f6;
    }

    .qty-inp::-webkit-inner-spin-button {
        display: none;
    }

    .ct-price {
        color: #868e96;
        font-size: .77rem;
        white-space: nowrap;
    }

    .ct-sub {
        color: #059669;
        font-weight: 700;
        white-space: nowrap;
        font-size: .85rem;
    }

    .del-btn {
        background: transparent;
        border: none;
        color: #adb5bd;
        font-size: .85rem;
        cursor: pointer;
        padding: 5px 7px;
        border-radius: 6px;
        transition: all .15s;
    }

    .del-btn:hover {
        background: rgba(220, 53, 69, .1);
        color: #dc3545;
    }

    /* Cart empty state */
    .cart-empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #adb5bd;
    }

    .cart-empty-state i {
        font-size: 2.8rem;
        display: block;
        margin-bottom: 14px;
    }

    .cart-empty-state p {
        font-size: .85rem;
        line-height: 1.6;
    }

    /* ============================================================
   ORDER SUMMARY
   ============================================================ */
    #order-summary {
        background: #e8e8e8;
        border-top: 1px solid #c8c8c8;
        flex-shrink: 0;
    }

    .sum-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 16px;
        border-bottom: 1px solid #d0d0d0;
    }

    .sum-lbl {
        color: #6c757d;
        font-size: .8rem;
        font-weight: 500;
    }

    .sum-val {
        color: #333;
        font-size: .85rem;
        font-weight: 700;
    }

    /* Diskon row */
    .diskon-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 16px;
        border-bottom: 1px solid #d0d0d0;
    }

    #diskon {
        background: #fff;
        border: 1px solid #ced4da;
        border-radius: 7px;
        color: #d97706;
        font-size: .82rem;
        font-weight: 700;
        padding: 4px 9px;
        text-align: right;
        width: 140px;
        outline: none;
        transition: border-color .2s;
    }

    #diskon:focus {
        border-color: #f59e0b;
    }

    /* Grand Total — warna TETAP (dark) */
    .grand-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 16px;
        background: #0f172a;
    }

    .grand-lbl {
        color: #94a3b8;
        font-weight: 700;
        font-size: .82rem;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .grand-val {
        color: #10b981;
        font-size: 1.55rem;
        font-weight: 900;
        font-variant-numeric: tabular-nums;
    }

    /* ============================================================
   PAYMENT BAR
   ============================================================ */
    #payment-bar {
        padding: 10px 16px 12px;
        background: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
        border-top: 1px solid #1e293b;
        flex-shrink: 0;
    }

    #id_pelanggan {
        flex: 1;
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 8px;
        color: #e2e8f0;
        font-size: .8rem;
        padding: 8px 10px;
        min-width: 0;
        outline: none;
        transition: border-color .2s;
    }

    #id_pelanggan:focus {
        border-color: #3b82f6;
    }

    #bayar-btn {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        border-radius: 10px;
        color: #fff;
        font-weight: 800;
        font-size: .9rem;
        padding: 10px 20px;
        cursor: pointer;
        transition: all .2s;
        box-shadow: 0 4px 15px rgba(16, 185, 129, .3);
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    #bayar-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 6px 22px rgba(16, 185, 129, .45);
    }

    #bayar-btn:active:not(:disabled) {
        transform: translateY(0);
    }

    #bayar-btn:disabled {
        background: #334155;
        cursor: not-allowed;
        box-shadow: none;
    }

    #bayar-btn .btn-total {
        font-size: .95rem;
        font-variant-numeric: tabular-nums;
    }
</style>

<?php
$show_pos = isset($pengaturan->tampil_produk_pos) ? $pengaturan->tampil_produk_pos : 1;
$jatuh_tempo = isset($pengaturan->jatuh_tempo) ? (int) $pengaturan->jatuh_tempo : 30;
?>
<script>
    window.CONFIG_TAMPIL_PROD = <?= $show_pos ?>;
    window.CONFIG_JATUH_TEMPO = <?= $jatuh_tempo ?>;
    window.CONFIG_PRINTER_SIZE = '<?= $pengaturan->ukuran_printer ?? "58" ?>';
</script>

<div id="pos-app">

    <!-- ═══════════════════════ HEADER ═══════════════════════ -->
    <div id="pos-header">
        <div class="pos-brand">
            <i class="fas fa-desktop text-success"></i>
            <?= htmlspecialchars($pengaturan->nama_toko ?? 'POS Retail') ?>
            <span class="pos-live-dot"></span>
        </div>
        <div class="pos-meta">
            <span><i class="fas fa-user-circle mr-1"></i><?= $this->session->userdata('username') ?? 'Kasir' ?></span>
            <span id="pos-clock">--:--:--</span>
            <a href="<?= site_url('dashboard') ?>" class="pos-back"><i class="fas fa-th-large mr-1"></i>Menu</a>
        </div>
    </div>

    <!-- ═══════════════════════ BODY ════════════════════════ -->
    <div id="pos-body">

        <!-- ─────────── LEFT: PRODUCT PANEL ─────────── -->
        <div id="pos-left">
            <div class="search-zone">
                <div class="search-wrap">
                    <i class="fas fa-barcode"></i>
                    <input type="text" id="product-search" autocomplete="off"
                        placeholder="Scan barcode atau cari produk..." autofocus>
                </div>
            </div>

            <div id="cat-tabs" style="<?= $show_pos == 0 ? 'display:none;' : '' ?>">
                <button class="cat-tab active" data-cat="all">Semua</button>
            </div>
            <div id="product-grid" style="<?= $show_pos == 0 ? 'display:none;' : '' ?>">
                <?php for ($i = 0; $i < 12; $i++): ?>
                    <div class="skel"></div><?php endfor; ?>
            </div>

            <?php if ($show_pos == 0): ?>
                <div
                    style="flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#adb5bd; text-align:center; padding:20px;">
                    <i class="fas fa-barcode fa-4x mb-3" style="opacity:0.3"></i>
                    <h5 class="font-weight-bold" style="color:#6c757d;">Mode Scanner Aktif</h5>
                    <p class="small">Tampilan grid produk dinonaktifkan untuk meningkatkan performa.<br>Silakan arahkan
                        kursor ke kolom pencarian di atas lalu scan barcode produk.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- ─────────── RIGHT: CART PANEL ─────────── -->
        <div id="pos-right">
            <!-- Cart Header -->
            <div id="cart-header">
                <div class="ch-invoice">
                    Faktur: <strong id="hdr-invoice">---</strong>
                    <input type="hidden" id="no_faktur_hidden">
                </div>
                <div class="ch-date"><i class="far fa-calendar-alt mr-1"></i><?= date('d M Y') ?></div>
                <button class="ch-clear" onclick="clearCart()"><i class="fas fa-trash mr-1"></i>Kosongkan</button>
            </div>

            <!-- Cart Table -->
            <div id="cart-container">
                <table id="cart-table">
                    <thead>
                        <tr>
                            <th style="width:33%">Nama Barang</th>
                            <th style="width:21%">Satuan</th>
                            <th style="width:17%;text-align:center">Qty</th>
                            <th style="width:15%;text-align:right">Harga</th>
                            <th style="width:11%;text-align:right">Sub-Total</th>
                            <th style="width:3%"></th>
                        </tr>
                    </thead>
                    <tbody id="cart-body">
                        <tr>
                            <td colspan="6" class="cart-empty-state">
                                <i class="fas fa-shopping-cart fa-2x"></i>
                                <p>Keranjang kosong.<br>Klik produk untuk menambahkan item.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Order Summary -->
            <div id="order-summary">
                <div class="sum-row">
                    <span class="sum-lbl"><i class="fas fa-list-ul mr-1"></i>Sub Total</span>
                    <span class="sum-val" id="disp-subtotal">Rp 0</span>
                </div>
                <div class="diskon-row">
                    <span class="sum-lbl"><i class="fas fa-tags mr-1" style="color:#f59e0b"></i>Diskon (Rp)</span>
                    <input type="text" id="diskon" value="0" placeholder="0">
                </div>
                <div class="grand-row">
                    <span class="grand-lbl">Grand Total</span>
                    <span class="grand-val" id="disp-grand">Rp 0</span>
                </div>
            </div>

            <!-- Payment Bar -->
            <div id="payment-bar">
                <select id="id_pelanggan">
                    <?php foreach ($list_pelanggan as $p): ?>
                        <?php
                        $nama_lower = strtolower(trim($p->nama_pelanggan));
                        $is_default = ($nama_lower === 'pelanggan retail' || $nama_lower === 'umum');
                        ?>
                        <option value="<?= $p->id ?>" <?= $is_default ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p->nama_pelanggan) ?></option>
                    <?php endforeach; ?>
                </select>
                <button id="bayar-btn" onclick="openBayar()" disabled>
                    <i class="fas fa-check-circle"></i>
                    <span>BAYAR</span>
                    <span class="btn-total" id="btn-total-lbl">Rp 0</span>
                </button>
            </div>
        </div><!-- /#pos-right -->

    </div><!-- /#pos-body -->
</div><!-- /#pos-app -->

<?php $this->load->view('kasir/_form_modal'); ?>
<?php $this->load->view('layouts/footer'); ?>