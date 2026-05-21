/**
 * Retur Pembelian Excel-Style JS
 * Ported from pembelian_excel.js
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

    // Form Submission
    let currentPayload = null;

    $('#formReturBatch').submit(function(e) {
        e.preventDefault();
        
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
            Swal.fire('Oops', 'Silakan isi minimal satu barang yang diretur.', 'warning');
            return;
        }

        let supplierName = $('#id_supplier option:selected').text();
        let totalDisplay = $('#displayGrandTotal').text();
        
        currentPayload = {
            id_supplier: $('#id_supplier').val(),
            no_faktur: $('#no_faktur').val(),
            tgl: $('#tgl').val(),
            metode: $('#metode').val(),
            memo: $('input[name="memo"]').val(),
            items: JSON.stringify(items)
        };

        // Populate Modal Confirmation
        $('#conf_no_faktur').text(currentPayload.no_faktur);
        $('#conf_tgl').text(currentPayload.tgl);
        $('#conf_supplier').text(supplierName);
        $('#conf_metode').text(currentPayload.metode === 'Kredit' ? 'Potong Hutang' : 'Tunai');
        $('#conf_total').text(totalDisplay);

        // Show Modal
        $('#modalKonfirmasiRetur').modal('show');
    });

    // Final Submission from Modal
    $('#btnConfirmSubmit').click(function() {
        if(!currentPayload) return;

        let $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

        $.ajax({
            url: base_url + 'retur_beli/bayarkasir_batch',
            type: 'POST',
            data: currentPayload,
            dataType: 'JSON',
            success: function(res) {
                if(res.status) {
                    $('#modalKonfirmasiRetur').modal('hide');
                    Swal.fire('Berhasil!', res.message, 'success').then(() => {
                        window.location.href = base_url + 'retur_beli';
                    });
                } else {
                    $btn.prop('disabled', false).html('<i class="fas fa-save mr-2"></i> SIMPAN RETUR');
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-save mr-2"></i> SIMPAN RETUR');
                Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
            }
        });
    });

    // Handle Input Changes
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
            url: base_url + 'retur_beli/ajax_select2_barang',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data };
            },
            cache: true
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
                text: 'Barang ini sudah ada di daftar retur. Silakan update Qty pada baris yang sudah ada.',
                timer: 2000,
                showConfirmButton: false
            });
            $(this).val(null).trigger('change');
            return;
        }
        
        let selectSatuan = row.find('.select-satuan');
        selectSatuan.html('<option>Loading...</option>').prop('disabled', true);

        $.getJSON(base_url + 'retur_beli/ajax_get_satuan_item/' + data.id, function(res) {
            let htmlSatuan = '';
            res.forEach(s => {
                htmlSatuan += `<option value="${s.nama}" data-konv="${s.konversi}" data-nama="${s.nama}" data-harga="${s.harga_beli}">${s.nama} (${s.konversi})</option>`;
            });
            selectSatuan.html(htmlSatuan).prop('disabled', false);

            if(selectSatuan.hasClass('select2-hidden-accessible')) {
                selectSatuan.select2('destroy');
            }
            selectSatuan.select2({ theme: 'bootstrap4', minimumResultsForSearch: -1 });
            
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
