/**
 * Pembelian Excel-Style JS
 * Handles dynamic row entry, multi-unit selection, and batch submission.
 */
let rowIndex = 0;

$(document).ready(function() {
    // Initialize Master Selects
    $('#id_supplier').select2({ theme: 'bootstrap4', placeholder: 'Pilih Supplier' });

    // Initial: Add 3 empty rows
    for(let i=0; i<3; i++) {
        addNewRow();
    }

    // Add Row Click
    $('#btnAddRow').click(function() {
        addNewRow();
    });

    // Toggle Jatuh Tempo
    $('#metode').change(function() {
        if($(this).val() === 'Kredit') {
            $('#box_jt').fadeIn();
        } else {
            $('#box_jt').fadeOut();
        }
    });

    // Form Submission
    let currentPayload = null; // Global-ish to this scope

    $('#formPembelianBatch').submit(function(e) {
        e.preventDefault();
        
        // Prepare payload
        let items = [];
        $('#tbodyBatch tr').each(function() {
            let rowId = $(this).data('row');
            let barangId = $(this).find('.select-barang').val();
            if(barangId) {
                let unitOpt = $(this).find('.select-satuan option:selected');
                items.push({
                    id_barang: barangId,
                    nama_satuan: unitOpt.data('nama'),
                    konversi: unitOpt.data('konv'),
                    qty: $(this).find('.input-qty').val(),
                    harga: $(this).find('.input-price').val().replace(/,/g, '')
                });
            }
        });

        if(items.length === 0) {
            Swal.fire('Oops', 'Silakan isi minimal satu barang.', 'warning');
            return;
        }

        let supplierName = $('#id_supplier option:selected').text();
        let totalDisplay = $('#displayGrandTotal').text();
        
        currentPayload = {
            id_supplier: $('#id_supplier').val(),
            no_faktur: $('#no_faktur').val(),
            tgl: $('#tgl').val(),
            metode: $('#metode').val(),
            tgl_jatuh_tempo: $('#tgl_jatuh_tempo').val(),
            memo: $('input[name="memo"]').val(),
            items: JSON.stringify(items)
        };

        // Populate Modal Confirmation
        $('#conf_no_faktur').text(currentPayload.no_faktur);
        $('#conf_tgl').text(currentPayload.tgl);
        $('#conf_supplier').text(supplierName);
        $('#conf_metode').text(currentPayload.metode);
        $('#conf_total').text(totalDisplay);

        if(currentPayload.metode === 'Kredit') {
            $('#row_conf_tempo').show();
            $('#conf_tempo').text(currentPayload.tgl_jatuh_tempo);
        } else {
            $('#row_conf_tempo').hide();
        }

        // Show Modal
        $('#modalKonfirmasiPembelian').modal('show');
    });

    // Final Submission from Modal
    $('#btnConfirmSubmit').click(function() {
        if(!currentPayload) return;

        let $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

        $.ajax({
            url: base_url + 'pembelian/bayarkasir_batch',
            type: 'POST',
            data: currentPayload,
            dataType: 'JSON',
            success: function(res) {
                if(res.status) {
                    $('#modalKonfirmasiPembelian').modal('hide');
                    Swal.fire('Berhasil!', res.message, 'success').then(() => {
                        window.location.href = base_url + 'pembelian';
                    });
                } else {
                    $btn.prop('disabled', false).html('<i class="fas fa-save mr-2"></i> SIMPAN SEKARANG');
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-save mr-2"></i> SIMPAN SEKARANG');
                Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
            }
        });
    });

    // Handle Input Changes (Price formatting & Calculations)
    $(document).on('keyup', '.input-price-format', function() {
        let val = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(val.replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        calculateTotal();
    });

    $(document).on('input', '.input-qty, .input-price-format', function() {
        let row = $(this).closest('tr');
        calculateRow(row);
        calculateTotal();
    });

    $(document).on('change', '.select-satuan', function() {
        let row = $(this).closest('tr');
        let harga = $(this).find('option:selected').data('harga');
        row.find('.input-price').val(harga).trigger('keyup');
        calculateRow(row);
        calculateTotal();
    });
});

function addNewRow() {
    rowIndex++;
    let html = `
    <tr data-row="${rowIndex}">
        <td class="text-center align-middle font-weight-bold text-muted small">${rowIndex}</td>
        <td>
            <select class="form-control select-barang" style="width:100%"></select>
        </td>
        <td class="align-middle">
            <select class="form-control select-satuan small"></select>
        </td>
        <td class="td-qty align-middle">
            <input type="number" step="any" class="form-control input-qty" value="1">
        </td>
        <td class="td-price align-middle">
            <input type="text" class="form-control input-price input-price-format" placeholder="0">
        </td>
        <td class="td-subtotal align-middle">
            <span class="subtotal-display">Rp 0</span>
        </td>
        <td class="text-center align-middle">
            <button type="button" class="btn text-danger btn-sm" onclick="removeRow(this)">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>`;
    
    $('#tbodyBatch').append(html);
    initSelect2('#tbodyBatch tr:last .select-barang');
}

function removeRow(btn) {
    if($('#tbodyBatch tr').length > 1) {
        $(btn).closest('tr').remove();
        calculateTotal();
    }
}

function initSelect2(element) {
    let $el = $(element);
    $el.select2({
        placeholder: 'Cari Nama / Barcode...',
        theme: 'bootstrap4',
        ajax: {
            url: base_url + 'pembelian/ajax_select2_barang',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data };
            },
            cache: true,
            error: function(xhr, status, error) {
                console.error("Select2 Search Error:", error);
            }
        }
    }).on('select2:select', function(e) {
        let data = e.params.data;
        let row = $(this).closest('tr');
        
        // 1. Check for Duplicate Product
        let isDuplicate = false;
        $('#tbodyBatch tr').each(function() {
            let otherRow = $(this);
            if (otherRow.data('row') !== row.data('row')) {
                let existingId = otherRow.find('.select-barang').val();
                if (existingId == data.id) {
                    isDuplicate = true;
                    return false; // break loop
                }
            }
        });

        if (isDuplicate) {
            Swal.fire({
                icon: 'warning',
                title: 'Barang Sudah Ada',
                text: 'Barang ini sudah ada di daftar. Silakan update Qty pada baris yang sudah ada.',
                timer: 2000,
                showConfirmButton: false
            });
            $(this).val(null).trigger('change');
            return;
        }

        // 2. Clear previous satuan
        let selectSatuan = row.find('.select-satuan');
        selectSatuan.html('<option>Loading...</option>').prop('disabled', true);

        // Fetch All Satuan for this Item
        $.getJSON(base_url + 'pembelian/ajax_get_satuan_item/' + data.id, function(res) {
            let htmlSatuan = '';
            res.forEach(s => {
                htmlSatuan += `<option value="${s.nama}" data-konv="${s.konversi}" data-nama="${s.nama}" data-harga="${s.harga_beli}">${s.nama} (${s.konversi})</option>`;
            });
            selectSatuan.html(htmlSatuan).prop('disabled', false);

            // Re-init Select2 for satuan
            if(selectSatuan.hasClass('select2-hidden-accessible')) {
                selectSatuan.select2('destroy');
            }
            selectSatuan.select2({ theme: 'bootstrap4', minimumResultsForSearch: -1 });
            
            // Set initial price
            let price = (data.harga_beli || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            row.find('.input-price').val(price).trigger('keyup');
            calculateRow(row);
            calculateTotal();
        });
    });
}

function calculateRow(row) {
    let qty = parseFloat(row.find('.input-qty').val()) || 0;
    let priceString = row.find('.input-price').val() || "0";
    let price = parseFloat(priceString.replace(/,/g, '')) || 0;
    let subtotal = qty * price;
    row.find('.subtotal-display').text('Rp ' + subtotal.toLocaleString('id-ID'));
}

function calculateTotal() {
    let grandTotal = 0;
    $('#tbodyBatch tr').each(function() {
        let subText = $(this).find('.subtotal-display').text().replace('Rp ', '').replace(/\./g, '').replace(/,/g, '');
        grandTotal += parseFloat(subText) || 0;
    });
    $('#displayGrandTotal').text('Rp ' + grandTotal.toLocaleString('id-ID'));
}

// Global Barcode Scanner Interceptor
let barcodeBuffer = '';
let barcodeTimer = null;

$(document).on('keypress', function(e) {
    // Ignore if typing in textareas, qty, or price inputs
    if ($(e.target).is('textarea') || $(e.target).hasClass('input-qty') || $(e.target).hasClass('input-price-format')) {
        return;
    }

    if (e.which === 13) {
        if (barcodeBuffer.length >= 3) {
            e.preventDefault(); // Stop default form sub or Select2 logic
            e.stopPropagation();
            
            let code = barcodeBuffer;
            barcodeBuffer = '';
            
            // Close select2 if it's open so it doesn't stay lingering
            if ($('.select2-container--open').length) {
                $('.select-barang').select2('close');
            }
            
            processScannedBarcode(code);
        } else {
            barcodeBuffer = '';
        }
    } else {
        barcodeBuffer += String.fromCharCode(e.which);
        clearTimeout(barcodeTimer);
        barcodeTimer = setTimeout(function() {
            barcodeBuffer = ''; // clear buffer if typing is too slow (human typing)
        }, 50); // 50ms per keystroke threshold is ideal for scanners
    }
});

function processScannedBarcode(barcode) {
    $.getJSON(base_url + 'pembelian/ajax_get_by_barcode?code=' + barcode, function(res) {
        if (res.status) {
            let data = res.data;
            // 1. Look for an existing row with this item
            let foundRow = null;
            $('#tbodyBatch tr').each(function() {
                if ($(this).find('.select-barang').val() == data.id) {
                    foundRow = $(this);
                }
            });
            
            if (foundRow) {
                // Increment Qty
                let qtyInput = foundRow.find('.input-qty');
                qtyInput.val(parseFloat(qtyInput.val()) + 1).trigger('input');
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Qty '+ data.nama_barang +' ditambahkan',
                    showConfirmButton: false,
                    timer: 1000
                });
            } else {
                // 2. Find empty row or create a new one
                let targetRow = null;
                $('#tbodyBatch tr').each(function() {
                    if (!$(this).find('.select-barang').val() && !targetRow) {
                        targetRow = $(this);
                    }
                });
                
                if (!targetRow) {
                    addNewRow();
                    targetRow = $('#tbodyBatch tr:last');
                }
                
                // 3. Set the item in the select2 box
                let select = targetRow.find('.select-barang');
                let option = new Option('[' + data.barcode + '] ' + data.nama_barang, data.id, true, true);
                select.append(option).trigger('change');
                
                // 4. Trigger the exact logic that normally runs when clicking an item
                select.trigger({
                    type: 'select2:select',
                    params: {
                        data: {
                            id: data.id,
                            harga_beli: data.harga_beli
                        }
                    }
                });
            }
        } else {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Barcode tidak terdaftar!',
                showConfirmButton: false,
                timer: 2000
            });
        }
    });
}
