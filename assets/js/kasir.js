/**
 * kasir.js  —  POS Retail v2
 * Product grid + JSON cart + inline satuan select + qty ± controls
 */

'use strict';

/* ─── State ──────────────────────────────────────────── */
let allProducts   = [];
let currentCat    = 'all';
let cartSubtotal  = 0;
let grandTotal    = 0;

/* Chunk Rendering State */
let currentFilteredList = [];
let currentDisplayCount = 0;
const CHUNK_SIZE = 50;

/* ─── Boot ───────────────────────────────────────────── */
$(document).ready(function () {
    startClock();
    loadInvoiceNumber();
    loadCategories();
    loadProducts();
    renderCart();

    /* Ensure barcode field is focused on load (e.g. after Transaksi Baru) */
    setTimeout(() => $('#product-search').focus(), 150);

    /* Search / scan ----------------------------------- */
    let searchTimer;
    $('#product-search').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => filterProducts($(this).val().trim()), 280);
    });

    $('#product-search').on('keydown', function (e) {
        if (e.key === 'Enter') {
            const val = $(this).val().trim();
            if (val) scanBarcode(val);
        }
    });

    /* Diskon ----------------------------------------- */
    $('#diskon').on('input', function () {
        let raw = $(this).val().replace(/\D/g, '');
        $(this).val(fmtNum(raw));
        updateTotals();
    });

    /* Cart — satuan select change -------------------- */
    $(document).on('change', '.satuan-select', function () {
        const id        = $(this).data('id');
        const id_barang = $(this).data('idbarang');
        const satuan_id = $(this).val();
        updateCartSatuan(id, id_barang, satuan_id);
    });

    /* Cart — qty input change (blur) ----------------- */
    $(document).on('change', '.qty-inp', function () {
        const id  = $(this).data('id');
        const max = parseInt($(this).data('stok')) || 99999;
        let   qty = parseInt($(this).val()) || 1;
        if (qty < 1) { qty = 1; }
        if (qty > max) { qty = max; alertStok(max); }
        $(this).val(qty);
        doUpdateQty(id, qty);
    });

    /* Payment modal — metode tabs -------------------- */
    $(document).on('click', '.metode-tab-btn', function () {
        $('.metode-tab-btn').removeClass('active');
        $(this).addClass('active');
        const m = $(this).data('metode');
        $('#metode').val(m);
        $('#tunai-section').toggle(m === 'Tunai');
        $('#kredit-section').toggle(m === 'Kredit');
        
        if (m === 'Kredit' && !$('#tgl_jatuh_tempo').val()) {
            const days = window.CONFIG_JATUH_TEMPO || 30;
            let d = new Date();
            d.setDate(d.getDate() + days);
            const pad = v => String(v).padStart(2, '0');
            $('#tgl_jatuh_tempo').val(`${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`);
        }
    });

    /* Payment modal — uang diterima ----------------- */
    $(document).on('input', '#uang_diterima', function () {
        let raw = $(this).val().replace(/\D/g, '');
        $(this).val(fmtNum(raw));
        calcKembalian();
    });

    /* Payment modal — form submit ------------------- */
    $('#formBayarkasir').on('submit', submitBayar);

    /* Edit qty modal (legacy fallback) -------------- */
    $('#formEditbarang').on('submit', function (e) {
        e.preventDefault();
        const id  = $('#id_modal').val();
        const qty = $('#qty_modal').val();
        doUpdateQty(id, qty, true);
    });

    /* Keyboard shortcuts ---------------------------- */
    $(document).on('keydown', function (e) {
        if (e.key === 'F2') { e.preventDefault(); openBayar(); }
        if (e.key === 'Escape') {
            $('#doBayarKasir').modal('hide');
            $('#product-search').focus();
        }
    });
});

/* ═══════════════════════════════════════════════════════
   CLOCK
══════════════════════════════════════════════════════════ */
function startClock() {
    const tick = () => {
        const n = new Date();
        const pad = v => String(v).padStart(2, '0');
        $('#pos-clock').text(`${pad(n.getHours())}:${pad(n.getMinutes())}:${pad(n.getSeconds())}`);
    };
    tick();
    setInterval(tick, 1000);
}

/* ═══════════════════════════════════════════════════════
   INVOICE NUMBER
══════════════════════════════════════════════════════════ */
function loadInvoiceNumber() {
    $.getJSON(base_url + 'kasir/nofaktur_json', function (res) {
        $('#hdr-invoice').text(res.no_faktur);
        $('#no_faktur_hidden').val(res.no_faktur);
        $('#no_faktur').val(res.no_faktur);
    });
}

/* ═══════════════════════════════════════════════════════
   CATEGORIES
══════════════════════════════════════════════════════════ */
function loadCategories() {
    $.getJSON(base_url + 'kasir/ajax_categories_json', function (res) {
        if (!res.status) return;
        let html = '<button class="cat-tab active" data-cat="all">Semua</button>';
        res.data.forEach(c => {
            html += `<button class="cat-tab" data-cat="${c.id}">${htmlEsc(c.nama_kategori)}</button>`;
        });
        $('#cat-tabs').html(html);

        /* Category tab click */
        $('#cat-tabs').on('click', '.cat-tab', function () {
            $('.cat-tab').removeClass('active');
            $(this).addClass('active');
            currentCat = $(this).data('cat');
            filterProducts($('#product-search').val().trim());
        });
    });
}

/* ═══════════════════════════════════════════════════════
   PRODUCTS
══════════════════════════════════════════════════════════ */
function loadProducts() {
    if (typeof CONFIG_TAMPIL_PROD !== 'undefined' && CONFIG_TAMPIL_PROD == 0) return; // Skip loading if disabled globally
    $.getJSON(base_url + 'kasir/ajax_products_json', function (res) {
        if (!res.status) return;
        allProducts = res.data;
        currentCat = 'all';
        filterProducts('');
    });

    /* Infinite Scroll Load More Products ---------------- */
    $('#product-grid').on('scroll', function() {
        if ($(this).scrollTop() + $(this).innerHeight() >= this.scrollHeight - 60) {
            if (currentDisplayCount < currentFilteredList.length) {
                currentDisplayCount += CHUNK_SIZE;
                renderProductsChunk(false);
            }
        }
    });
}

function filterProducts(term) {
    let list = allProducts;
    if (currentCat !== 'all') {
        list = list.filter(p => String(p.id_kategori) === String(currentCat));
    }
    if (term) {
        const t = term.toLowerCase();
        list = list.filter(p =>
            p.nama_barang.toLowerCase().includes(t) ||
            (p.barcode && p.barcode.toLowerCase().includes(t))
        );
    }
    currentFilteredList = list;
    currentDisplayCount = CHUNK_SIZE;
    
    renderProductsChunk(true); // true means clear HTML
}

function renderProductsChunk(clearGrid = false) {
    const list = currentFilteredList;
    if (!list.length && clearGrid) {
        $('#product-grid').html('<div style="grid-column:1/-1;text-align:center;padding:50px 20px;color:#94a3b8;font-size:.85rem;">Produk tidak ditemukan</div>');
        return;
    }
    
    const start = clearGrid ? 0 : currentDisplayCount - CHUNK_SIZE;
    const end = currentDisplayCount;
    const chunk = list.slice(start, end);
    
    let html = '';
    chunk.forEach(p => {
        const stok = parseInt(p.stok) || 0;
        const sClass = stok > 10 ? 'stock-ok' : stok > 0 ? 'stock-low' : 'stock-gone';
        const sLabel = stok > 0 ? stok + ' unit' : 'Habis';
        const disabled = stok <= 0 ? 'out-of-stock' : '';
        const msBadge  = parseInt(p.has_multisatuan) > 0 ? '<span class="ms-badge">MS</span>' : '';
        html += `
        <div class="product-card ${disabled}" onclick="addToCart('${p.id}')" data-cat="${p.id_kategori}">
            ${msBadge}
            <div class="pc-icon"><i class="fas fa-box"></i></div>
            <div class="pc-name">${htmlEsc(p.nama_barang)}</div>
            <div class="pc-price">Rp ${fmtNum(p.harga_jual)}</div>
            <span class="pc-stock ${sClass}">${sLabel}</span>
        </div>`;
    });
    
    if (clearGrid) {
        $('#product-grid').html(html);
        $('#product-grid').scrollTop(0); // reset scroll
    } else {
        $('#product-grid').append(html);
    }
}

/* ═══════════════════════════════════════════════════════
   ADD TO CART
══════════════════════════════════════════════════════════ */
function addToCart(id_barang) {
    /* flash animation */
    const $card = $(`.product-card[onclick="addToCart('${id_barang}')"]`);
    $card.addClass('flash-add');
    setTimeout(() => $card.removeClass('flash-add'), 450);

    $.ajax({
        url: base_url + 'kasir/addcart',
        type: 'POST',
        data: { id_barang: id_barang, qty: 1 },
        dataType: 'JSON',
        success(res) {
            if (res.status) {
                renderCart();
                $('#product-search').val('').focus();
            } else {
                Swal.fire({ icon: 'warning', title: 'Peringatan', text: res.message, timer: 2200, showConfirmButton: false });
            }
        },
        error() {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal menambahkan ke keranjang', timer: 2000, showConfirmButton: false });
        }
    });
}

function scanBarcode(barcode) {
    if (!barcode) return;
    const url = base_url + 'kasir/ajax_get_satuan_by_barcode/' + encodeURIComponent(barcode);
    $.getJSON(url)
    .done(function (res) {
        if (res.status) {
            addToCart(res.id_barang);
        } else {
            Swal.fire({ 
                icon: 'warning', 
                title: 'Tidak ditemukan', 
                text: 'Produk dengan barcode "' + barcode + '" tidak terdaftar atau stok kosong.', 
                timer: 2500, 
                showConfirmButton: false 
            });
        }
    })
    .fail(function(jqXHR, textStatus, errorThrown) {
        console.error("Barcode scan error:", textStatus, errorThrown);
        Swal.fire({ icon: 'error', title: 'Network Error', text: 'Gagal menghubungi server.', timer: 2000, showConfirmButton: false });
    })
    .always(function() {
        $('#product-search').val('').focus();
    });
}

/* ═══════════════════════════════════════════════════════
   RENDER CART
══════════════════════════════════════════════════════════ */
function renderCart() {
    $.getJSON(base_url + 'kasir/ajax_detail_json', function (res) {
        if (!res.status) return;

        cartSubtotal = res.subtotal;

        if (!res.items.length) {
            $('#cart-body').html(`<tr><td colspan="6" class="cart-empty-state">
                <i class="fas fa-shopping-cart fa-2x"></i>
                <p>Keranjang kosong.<br>Klik produk untuk menambahkan item.</p>
            </td></tr>`);
            $('#bayar-btn').prop('disabled', true);
            updateTotals();
            return;
        }

        let rows = '';
        res.items.forEach(item => {
            /* Build satuan <select> options */
            let opts = '';
            item.satuan_options.forEach(o => {
                opts += `<option value="${o.value}"
                    data-harga="${o.harga}"
                    data-konversi="${o.konversi}"
                    ${o.selected ? 'selected' : ''}>${htmlEsc(o.label)}</option>`;
            });

            rows += `
            <tr data-id="${item.id}">
                <td><span class="ct-name">${htmlEsc(item.nama_barang)}</span></td>
                <td>
                    <select class="satuan-select"
                            data-id="${item.id}"
                            data-idbarang="${item.id_barang}">
                        ${opts}
                    </select>
                </td>
                <td>
                    <div class="qty-ctrl">
                        <button type="button" class="qty-btn del-qty" onclick="changeQty('${item.id}', -1)">−</button>
                        <input type="number" class="qty-inp"
                               value="${item.qty}"
                               data-id="${item.id}"
                               data-stok="${item.stok_tersedia}">
                        <button type="button" class="qty-btn" onclick="changeQty('${item.id}', 1)">+</button>
                    </div>
                </td>
                <td class="text-right"><span class="ct-price">Rp ${fmtNum(item.harga)}</span></td>
                <td class="text-right"><span class="ct-sub">Rp ${fmtNum(item.subtotal)}</span></td>
                <td class="text-center">
                    <button class="del-btn" onclick="deleteItem('${item.id}')">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>`;
        });

        $('#cart-body').html(rows);
        $('#bayar-btn').prop('disabled', false);
        updateTotals();
        
        /* Always return focus to barcode search */
        $('#product-search').focus();
    });
}

/* ═══════════════════════════════════════════════════════
   CART ACTIONS
══════════════════════════════════════════════════════════ */
function changeQty(id, delta) {
    const $inp = $(`.qty-inp[data-id="${id}"]`);
    let qty = parseInt($inp.val() || 1) + delta;
    const maxStok = parseInt($inp.data('stok')) || 99999;

    if (qty < 1) { deleteItem(id); return; }
    if (qty > maxStok) { qty = maxStok; alertStok(maxStok); }
    $inp.val(qty);
    doUpdateQty(id, qty);
}

function doUpdateQty(id, qty, closeModal = false) {
    $.ajax({
        url: base_url + 'kasir/update_cart_qty',
        type: 'POST',
        data: { id: id, qty: qty },
        dataType: 'JSON',
        success(res) {
            if (res.status) {
                renderCart();
                if (closeModal) { $('#modalEdit').modal('hide'); }
            }
        }
    });
}

function updateCartSatuan(id, id_barang, satuan_id) {
    $.ajax({
        url: base_url + 'kasir/update_cart_satuan',
        type: 'POST',
        data: { id: id, id_barang: id_barang, satuan_id: satuan_id },
        dataType: 'JSON',
        success(res) {
            if (res.status) renderCart();
        }
    });
}

function deleteItem(id) {
    $.post(base_url + 'kasir/ajax_delete_barang/' + id, function () {
        renderCart();
    });
}

function clearCart() {
    if (!$('#cart-body tr[data-id]').length) return;
    Swal.fire({
        title: 'Kosongkan Keranjang?',
        text: 'Semua item akan dihapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444',
        didClose: () => setTimeout(() => $('#product-search').focus(), 100)
    }).then(r => {
        if (r.isConfirmed) {
            $.post(base_url + 'kasir/clear_cart', function () { renderCart(); });
        }
    });
}

/* ═══════════════════════════════════════════════════════
   TOTALS
══════════════════════════════════════════════════════════ */
function updateTotals() {
    const diskon = parseInt($('#diskon').val().replace(/\D/g, '')) || 0;
    grandTotal   = Math.max(0, cartSubtotal - diskon);

    $('#disp-subtotal').text('Rp ' + fmtNum(cartSubtotal));
    $('#disp-grand').text('Rp ' + fmtNum(grandTotal));
    $('#btn-total-lbl').text('Rp ' + fmtNum(grandTotal));
}

/* ═══════════════════════════════════════════════════════
   OPEN PAYMENT MODAL
══════════════════════════════════════════════════════════ */
function openBayar() {
    if (grandTotal <= 0 && cartSubtotal <= 0) {
        Swal.fire({ icon: 'warning', title: 'Keranjang Kosong', text: 'Tambahkan produk terlebih dahulu.', timer: 2000, showConfirmButton: false });
        return;
    }

    const invoice    = $('#hdr-invoice').text();
    const pelanggan  = $('#id_pelanggan option:selected').text();
    const diskonRaw  = parseInt($('#diskon').val().replace(/\D/g, '')) || 0;

    $('#no_faktur').val(invoice);
    $('#diskon_clean').val(diskonRaw);
    $('#m-invoice').text(invoice);
    $('#m-pelanggan').text(pelanggan || '--- Umum ---');
    $('#m-grand-total').text('Rp ' + fmtNum(grandTotal));

    /* reset */
    $('#uang_diterima').val('');
    $('#m-kembalian').text('Rp 0').css('color', '#15803d');
    $('#tunai-section').show();
    $('#kredit-section').hide();
    $('#tgl_jatuh_tempo').val('');
    $('.metode-tab-btn').removeClass('active');
    $('.metode-tab-btn[data-metode="Tunai"]').addClass('active');
    $('#metode').val('Tunai');

    $('#doBayarKasir').modal('show');
    setTimeout(() => $('#uang_diterima').focus(), 400);
}

function calcKembalian() {
    const grand  = grandTotal;
    const uang   = parseInt($('#uang_diterima').val().replace(/\D/g, '')) || 0;
    const kembal = uang - grand;
    const $el    = $('#m-kembalian');

    if (kembal < 0) {
        $el.text('Kurang Rp ' + fmtNum(Math.abs(kembal))).css('color', '#dc2626');
    } else {
        $el.text('Rp ' + fmtNum(kembal)).css('color', '#15803d');
    }
}

/* ═══════════════════════════════════════════════════════
   SUBMIT PAYMENT
══════════════════════════════════════════════════════════ */
function submitBayar(e) {
    e.preventDefault();

    if (!$('#id_pelanggan').val()) {
        Swal.fire({ icon: 'warning', title: 'Pelanggan Belum Dipilih', text: 'Pilih pelanggan untuk melanjutkan.', timer: 2200, showConfirmButton: false });
        return;
    }

    const metode = $('#metode').val();
    const uang   = parseInt($('#uang_diterima').val().replace(/\D/g, '')) || 0;

    if (metode === 'Tunai' && uang < grandTotal) {
        Swal.fire({ icon: 'warning', title: 'Uang Tidak Cukup', html: `Uang diterima <strong>Rp ${fmtNum(uang)}</strong> kurang dari total <strong>Rp ${fmtNum(grandTotal)}</strong>.`, timer: 3000, showConfirmButton: false });
        return;
    }

    /* Convert tgl dd/mm/yyyy → yyyy-mm-dd */
    const tglRaw = new Date();
    const pad    = v => String(v).padStart(2, '0');
    const tglDB  = `${tglRaw.getFullYear()}-${pad(tglRaw.getMonth()+1)}-${pad(tglRaw.getDate())}`;

    $('#btn-submit-bayar').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

    $.ajax({
        url: base_url + 'kasir/bayarkasir',
        type: 'POST',
        data: {
            no_faktur:    $('#no_faktur').val(),
            id_pelanggan: $('#id_pelanggan').val(),
            tgl:          tglDB,
            metode:       metode,
            diskon_clean: $('#diskon_clean').val() || '0',
            tgl_jatuh_tempo: $('#tgl_jatuh_tempo').val(),
            dibayar:      uang,
            kembali:      metode === 'Tunai' ? uang - grandTotal : 0
        },
        dataType: 'JSON',
        success(res) {
            $('#btn-submit-bayar').prop('disabled', false).html('<i class="fas fa-check-circle mr-1"></i> Simpan Transaksi');
            if (res.status) {
                $('#doBayarKasir').modal('hide');
                const kembal = metode === 'Tunai' ? uang - grandTotal : 0;
                
                // Reset diskon input to 0 and customer select to default
                $('#diskon').val('0');
                $('#id_pelanggan option').each(function() {
                    const txt = $(this).text().toLowerCase().trim();
                    if (txt === 'pelanggan retail' || txt === 'umum') {
                        $('#id_pelanggan').val($(this).val());
                        return false;
                    }
                });

                // Clear cart UI and get new invoice number immediately
                renderCart();
                $.get(base_url + 'kasir/nofaktur_json', function(data) {
                    const nextNo = JSON.parse(data).no_faktur;
                    $('#no_faktur').val(nextNo);
                    $('#hdr-invoice').text(nextNo);
                });

                Swal.fire({
                    icon: 'success',
                    title: 'Transaksi Berhasil!',
                    html: `
                        <p class="mb-2">Faktur: <strong style="color:#2563eb">${res.no_faktur}</strong></p>
                        ${kembal > 0 ? `<p class="mb-3">Kembalian: <strong style="font-size:1.2rem;color:#059669">Rp ${fmtNum(kembal)}</strong></p>` : ''}
                        <div class="mt-3">
                            <button onclick="cetakFakturQZ('${res.no_faktur}', window.CONFIG_PRINTER_SIZE || '58')" class="btn btn-primary btn-sm m-1">
                                <i class="fas fa-print mr-1"></i> Cetak Struk (${window.CONFIG_PRINTER_SIZE || '58'}mm)
                            </button>
                        </div>`,
                    showConfirmButton: true,
                    confirmButtonText: 'Transaksi Baru <i class="fas fa-arrow-right ml-1"></i>',
                    confirmButtonColor: '#10b981',
                    allowOutsideClick: false
                }).then(() => { 
                    // Optional: force reload to be safe, or just stay on page since we cleared cart
                    window.location.reload(); 
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: res.message });
            }
        },
        error() {
            $('#btn-submit-bayar').prop('disabled', false).html('<i class="fas fa-check-circle mr-1"></i> Simpan Transaksi');
            Swal.fire({ icon: 'error', title: 'Error Server', text: 'Terjadi kesalahan, silakan coba lagi.' });
        }
    });
}

/* ═══════════════════════════════════════════════════════
   HELPERS
══════════════════════════════════════════════════════════ */
function fmtNum(num) {
    return String(parseInt(num) || 0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function htmlEsc(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function alertStok(max) {
    Swal.fire({ icon: 'warning', title: 'Stok Terbatas', text: `Stok tersedia hanya ${max} unit.`, timer: 2000, showConfirmButton: false });
}


/* ── Legacy compatibility for editBarangFromRow (called from old controller show()) ─ */
function editBarangFromRow(id, nama, satuan, harga, qty) {
    $('#id_modal').val(id);
    $('#edit-item-name').text(nama + ' — ' + satuan);
    $('#harga_jual_modal').val(harga);
    $('#qty_modal').val(qty);
    $('#modalEdit').modal('show');
}

/* ── Legacy compatibility for hapusBarangFromRow ─────────────────────────────────── */
function hapusBarangFromRow(id) {
    Swal.fire({
        title: 'Hapus Item?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        confirmButtonColor: '#ef4444'
    }).then(r => { if (r.isConfirmed) deleteItem(id); });
}

/* ── format (alias untuk compatibility dengan fungsi lain di sistem) ─────────────── */
var format = fmtNum;

function pilihBarangFromRow(id) {
    addToCart(id);
}
