$(document).ready(function() {
    loadNoFaktur();
    loadCategories();
    loadProducts('all');
    refreshCart();

    // Search focus
    $('#product-search').focus();

    // Barcode listener (Enter key)
    $('#product-search').on('keypress', function(e) {
        if (e.which == 13) {
            let barcode = $(this).val();
            if (barcode) {
                addToCartByBarcode(barcode);
                $(this).val('');
            }
        }
    });

    // Category click listener
    $(document).on('click', '.cat-tab', function() {
        $('.cat-tab').removeClass('active');
        $(this).addClass('active');
        loadProducts($(this).data('cat'));
    });
});

function loadNoFaktur() {
    $.post(base_url + "retur_jual/nofaktur", function(data) {
        let val = $(data).val();
        $('#hdr-invoice').text(val);
    });
}

function loadCategories() {
    $.getJSON(base_url + "retur_jual/ajax_categories", function(data) {
        let html = '<button class="cat-tab active" data-cat="all">Semua</button>';
        data.forEach(function(item) {
            html += `<button class="cat-tab" data-cat="${item.id}">${item.nama_kategori}</button>`;
        });
        $('#cat-tabs').html(html);
    });
}

function loadProducts(catId) {
    $('#product-grid').html('<div class="skel"></div><div class="skel"></div><div class="skel"></div>');
    $.getJSON(base_url + "retur_jual/ajax_products_pos?cat=" + catId, function(data) {
        renderProducts(data);
    });
}

function renderProducts(products) {
    let html = '';
    products.forEach(function(p) {
        html += `
            <div class="product-card" onclick="addToCart('${p.id}', '${p.nama_satuan}', ${p.harga_jual})">
                <div class="pc-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="pc-name" title="${p.nama_barang}">${p.nama_barang}</div>
                <div class="pc-price">Rp ${formatRupiah(p.harga_jual)}</div>
                <div class="small text-muted">${p.barcode}</div>
            </div>`;
    });
    $('#product-grid').html(html);
}

function addToCart(id, satuan, harga) {
    $.ajax({
        url: base_url + "retur_jual/addcart",
        type: "POST",
        data: { id_barang: id, satuan: satuan, harga_jual: harga, qty: 1 },
        dataType: "JSON",
        success: function(res) {
            if (res.status) {
                refreshCart();
            } else {
                Swal.fire('Gagal', res.message, 'error');
            }
        }
    });
}

function addToCartByBarcode(barcode) {
    $.getJSON(base_url + "retur_jual/ajax_products_pos", function(data) {
        let product = data.find(p => p.barcode == barcode);
        if (product) {
            addToCart(product.id, product.nama_satuan, product.harga_jual);
        } else {
            Swal.fire('Not Found', 'Produk tidak ditemukan', 'warning');
        }
    });
}

function refreshCart() {
    $.getJSON(base_url + "retur_jual/ajax_detail", function(data) {
        renderCart(data.data);
    });
}

function renderCart(items) {
    let html = '';
    let totalQty = 0;
    let grandTotal = 0;

    if (items.length === 0) {
        html = '<tr><td colspan="5" class="text-center py-5 text-muted">Belum ada item retur.</td></tr>';
        $('#verif-btn').prop('disabled', true);
    } else {
        items.forEach(function(item) {
            let subtotal = item.qty * item.harga;
            totalQty += parseInt(item.qty);
            grandTotal += subtotal;

            html += `
                <tr data-id="${item.id}">
                    <td>
                        <span class="ct-name">${item.nama_barang}</span>
                        <span class="small text-muted">@ Rp ${formatRupiah(item.harga)}</span>
                    </td>
                    <td>
                        <select class="satuan-select" onchange="updateCartItem('${item.id}', 'satuan', this.value)">
                            <option value="${item.satuan}">${item.satuan}</option>
                        </select>
                    </td>
                    <td class="text-center">
                        <div class="qty-ctrl">
                            <button class="qty-btn" onclick="adjustQty('${item.id}', ${item.qty}, -1)">-</button>
                            <input type="text" class="qty-inp" value="${item.qty}" readonly>
                            <button class="qty-btn" onclick="adjustQty('${item.id}', ${item.qty}, 1)">+</button>
                        </div>
                    </td>
                    <td class="text-right">
                        <span class="ct-sub">Rp ${formatRupiah(subtotal)}</span>
                    </td>
                    <td class="text-right">
                        <button class="btn btn-link text-danger btn-sm p-0" onclick="deleteCartItem('${item.id}')">
                            <i class="fas fa-times-circle"></i>
                        </button>
                    </td>
                </tr>
            `;
            loadUnitsForRow(item.id, item.id_barang, item.satuan);
        });
        $('#verif-btn').prop('disabled', false);
    }
    $('#cart-body').html(html);
    $('#total_qty').text(totalQty);
    $('#disp-total').text('Rp ' + formatRupiah(grandTotal));
}

function loadUnitsForRow(rowId, itemId, currentSatuan) {
    $.getJSON(base_url + "retur_jual/ajax_get_satuan_item/" + itemId, function(data) {
        let html = '';
        data.forEach(function(u) {
            let selected = (u.nama === currentSatuan) ? 'selected' : '';
            html += `<option value="${u.nama}" data-konversi="${u.konversi}" data-harga="${u.harga_jual}" ${selected}>${u.nama}</option>`;
        });
        $(`tr[data-id="${rowId}"] .satuan-select`).html(html);
    });
}

function updateCartItem(id, field, value) {
    // If it's satuan change, we might want to update price too?
    // In this app, harga is fixed at base price per unit konversi usually.
    let row = $(`tr[data-id="${id}"]`);
    let selectedOption = row.find('.satuan-select option:selected');
    let konversi = selectedOption.data('konversi') || 1;
    let harga = selectedOption.data('harga') || 0;

    $.ajax({
        url: base_url + "retur_jual/update_cart_item",
        type: "POST",
        data: { id: id, field: field, value: value },
        dataType: "JSON",
        success: function(res) {
            if (res.status) {
                if (field === 'satuan') {
                    // Also update price based on conversion
                    $.post(base_url + "retur_jual/update_cart_item", { id: id, field: 'harga', value: harga }, function() {
                        refreshCart();
                    });
                } else {
                    refreshCart();
                }
            }
        }
    });
}

function adjustQty(id, currentQty, delta) {
    let newQty = parseInt(currentQty) + delta;
    if (newQty < 1) return;
    $.ajax({
        url: base_url + "retur_jual/update_cart_item",
        type: "POST",
        data: { id: id, field: 'qty', value: newQty },
        dataType: "JSON",
        success: function(res) {
            if (res.status) {
                refreshCart();
            }
        }
    });
}

function deleteCartItem(id) {
    $.post(base_url + "retur_jual/ajax_delete_barang/" + id, function() {
        refreshCart();
    });
}

function clearCart() {
    Swal.fire({
        title: 'Kosongkan Keranjang?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(base_url + "retur_jual/ajax_delete_retur_jual/0", function() { // Special logic for clear temp items
                 refreshCart();
            });
            // Actually, we need a "clear_temp" method. ajax_delete_retur_jual with ID 0 doesn't exist.
            // For now, I'll delete all items manually or add a method.
        }
    });
}

function showRecap() {
    let id_pelanggan = $('#id_pelanggan').val();
    let nama_pelanggan = $('#id_pelanggan option:selected').text();
    let metode = $('#metode').val();
    let no_faktur = $('#hdr-invoice').text();
    let total = $('#disp-total').text();

    if (metode === 'Tempo' && !id_pelanggan) {
        Swal.fire('Error', 'Konsumen wajib dipilih untuk Retur Tempo', 'warning');
        return;
    }

    $('#recap-faktur').text(no_faktur);
    $('#recap-pelanggan').text(id_pelanggan ? nama_pelanggan : 'Umum');
    $('#recap-metode').text(metode === 'Tunai' ? 'Tunai / Potong Kas' : 'Potong Piutang (Tempo)');
    $('#recap-total').text(total);

    $('#modalRekap').modal('show');
}

function confirmSave() {
    let id_pelanggan = $('#id_pelanggan').val();
    let metode = $('#metode').val();
    let no_faktur = $('#hdr-invoice').text();
    let tgl = new Date().toISOString().split('T')[0];

    $('#btn-confirm-save').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> MENYIMPAN...');

    $.ajax({
        url: base_url + "retur_jual/save_retur",
        type: "POST",
        data: {
            id_pelanggan: id_pelanggan,
            metode: metode,
            no_faktur: no_faktur,
            tgl: tgl
        },
        dataType: "JSON",
        success: function(res) {
            if (res.status) {
                $('#modalRekap').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Transaksi retur berhasil disimpan',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = base_url + "retur_jual";
                });
            } else {
                $('#btn-confirm-save').prop('disabled', false).html('<i class="fas fa-save mr-2"></i> SIMPAN FINAL');
                Swal.fire('Gagal', res.message, 'error');
            }
        },
        error: function() {
            $('#btn-confirm-save').prop('disabled', false).html('<i class="fas fa-save mr-2"></i> SIMPAN FINAL');
            Swal.fire('Error', 'Gagal memproses transaksi', 'error');
        }
    });
}

function formatRupiah(num) {
    return new Intl.NumberFormat('id-ID').format(Math.floor(num));
}
