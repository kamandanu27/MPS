let tableBarang, tableDetail;

$(document).ready(function () {
    load();
});

function load() {
    // DataTable Barang
    tableBarang = $('#tabelBarang').DataTable({
        paging: true, lengthChange: true, searching: true,
        ordering: true, info: false, responsive: false,
        autoWidth: false, destroy: true, pageLength: 10,
        ajax: { url: base_url + 'kasirdistributor/ajax_barang' },
        columnDefs: [{ targets: -1, orderable: false }]
    });

    // DataTable Detail Keranjang
    tableDetail = $('#tabelkasir').DataTable({
        paging: false, lengthChange: false, searching: false,
        ordering: false, info: false, responsive: false,
        autoWidth: false, destroy: true,
        ajax: { url: base_url + 'kasirdistributor/ajax_detail/' + $('#id_pelanggan').val() }
    });

    tableDetail.on('xhr.dt', function (e, settings, json, xhr) {
        if(json && json.sub_total !== undefined) {
            updateFooter(json.sub_total);
        }
    });

    // total_barang(); // Obsolete
    resetForm();
}

let currentSubTotal = 0;
function updateFooter(subTotal) {
    if(subTotal !== undefined) currentSubTotal = subTotal;
    
    let diskonPct = parseFloat($('#input_diskon_nota').val()) || 0;
    let diskonNominal = Math.round(currentSubTotal * (diskonPct / 100));
    let netTotal = currentSubTotal - diskonNominal;

    $('#footer_sub_total').text('Rp ' + formatRupiah(currentSubTotal));
    $('#footer_diskon_nominal').text('- Rp ' + formatRupiah(diskonNominal));
    $('#footer_net_total').text('Rp ' + formatRupiah(netTotal));
}

$('#input_diskon_nota').on('keyup change', function() {
    updateFooter();
});

function resetForm() {
    $('#id_barang').val('');
    $('#kodeBarang').val('');
    // Clear Select2
    $('#nama_barang').val(null).trigger('change');
    $('#satuan').val('');
    $('#harga_jual').val('');
    $('#qty').val(1);
    $('#diskon_item').val('');
    $('#total_input').val('');
    $('#no_batch').val('B001');
    $('#expired').val('2025-01-01');
}

function total_barang() {
    // Obsolete
}

// Select2 Nama Barang
$(function() {
    $('#nama_barang').select2({
        placeholder: 'Ketik nama barang...',
        minimumInputLength: 2,
        ajax: {
            url: base_url + "kasirdistributor/ajax_search_barang2",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data.results };
            },
            cache: true
        }
    }).on('select2:select', function (e) {
        var data = e.params.data;
        $('#id_barang').val(data.id);
        $('#kodeBarang').val(data.kode_barang);
        $('#satuan').val(data.satuan);
        $('#harga_jual').val(formatRupiah(data.harga_jual));
        $('#qty_stok').val(data.stok);
        
        // Auto-fill diskon from default
        let defaultDiscPct = $('#diskon_item_pct_default').val();
        $('#diskon_item').val(defaultDiscPct);

        setTimeout(function() { $('#qty').focus().select(); }, 100);
        calculateInputTotal();
    });
});

function calculateInputTotal() {
    let hargaStr = $('#harga_jual').val() || '0';
    let harga = parseFloat(hargaStr.replace(/\./g, '')) || 0;
    
    let diskonPct = parseFloat($('#diskon_item').val()) || 0;
    let qty = parseFloat($('#qty').val()) || 0;
    
    let total = (harga - (harga * diskonPct / 100)) * qty;
    $('#total_input').val(formatRupiah(Math.round(total)));
}

$('#harga_jual, #qty, #diskon_item').on('keyup change', function() {
    if ($(this).attr('id') === 'harga_jual') {
        $(this).val(formatRupiah($(this).val()));
    }
    calculateInputTotal();
});

// Pilih barang dari modal
function pilihBarangFromRow(id_barang, kode_barang, nama_barang, kategori, satuan, harga_jual, stok) {
    $('#kodeBarang').val(kode_barang);
    $('#id_barang').val(id_barang);
    $('#qty_stok').val(stok || 0);
    // Append and select the item in Select2
    var newOption = new Option(nama_barang, id_barang, true, true);
    $('#nama_barang').append(newOption).trigger('change');
    
    $('#satuan').val(satuan);
    $('#harga_jual').val(formatRupiah(harga_jual));
    $('#modalBarang').modal('hide');
    $('#qty').focus();
    calculateInputTotal();
}

// Tombol cari barang
$(document).on('click', '#showBarang', function () {
    $('#modalBarang').modal('show');
});

// Shortcut F1
$(document).on('keydown', function (e) {
    if (e.key === 'F1') {
        e.preventDefault();
        $('#modalBarang').modal('show');
    }
});

// Submit tambah item cart
$('#addCartForm').submit(function (e) {
    e.preventDefault();
    
    if (!$('#id_barang').val()) {
        Swal.fire('Peringatan', 'Silakan pilih barang terlebih dahulu!', 'warning');
        return;
    }

    let qtyJual = parseFloat($('#qty').val()) || 0;
    let qtyStok = parseFloat($('#qty_stok').val()) || 0;
    
    if (qtyJual > qtyStok) {
        Swal.fire('Stok Tidak Cukup', 'Qty jual ('+qtyJual+') melebihi sisa stok yang tersedia (' + qtyStok + ')', 'warning');
        return;
    }

    $.ajax({
        url: base_url + 'kasirdistributor/addcart',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'JSON',
        success: function (res) {
            if (res.status) {
                load();
                resetForm();
            } else {
                Swal.fire('Gagal', res.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'Terjadi kesalahan saat menambah barang', 'error');
        }
    });
});

// Inline Editing Logic
$(document).on('keypress', '.edit-qty, .edit-disc', function(e) {
    if(e.which == 13) {
        e.preventDefault();
        $(this).blur();
    }
});

$(document).on('change', '.edit-qty, .edit-disc', function() {
    let tr = $(this).closest('tr');
    let id = $(this).data('id');
    let qtyInput = tr.find('.edit-qty');
    let qty = parseFloat(qtyInput.val()) || 0;
    let limitStok = parseFloat(qtyInput.data('stok')) || 0;
    
    if (qty > limitStok) {
        Swal.fire('Stok Tidak Cukup', 'Qty tidak boleh melebihi sisa stok riil: ' + limitStok, 'warning');
        qtyInput.val(limitStok); // reset automatically to max
        qty = limitStok;
    }

    let harga = tr.find('.edit-harga').val(); // this is the hidden net value
    let disc = tr.find('.edit-disc').val();

    // Removed formatRupiah for edit-disc as it is %

    $.ajax({
        url: base_url + 'kasirdistributor/editcart_inline',
        type: 'POST',
        data: { id: id, qty: qty, harga: harga, disc: disc },
        dataType: 'JSON',
        success: function (res) {
            if (res.status) {
                // Reload datatable silently and update total
                tableDetail.ajax.reload(null, false);
            }
        }
    });
});

// Hapus barang
function hapusBarangFromRow(id) {
    Swal.fire({
        title: 'Hapus Data?',
        text: 'Data akan dihapus dari keranjang!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(base_url + 'kasirdistributor/ajax_delete_barang/' + id, function () {
                load();
            });
        }
    });
}

function updateJatuhTempo() {
    let tglTrans = $('#tgl_transaksi').val();
    let hari = parseInt($('#top_jatuh_tempo').val()) || 0;
    if (tglTrans) {
        let date = new Date(tglTrans);
        date.setDate(date.getDate() + hari);
        let d = date.getDate().toString().padStart(2, '0');
        let m = (date.getMonth() + 1).toString().padStart(2, '0');
        let y = date.getFullYear();
        $('#label_tgl_jatuh_tempo').text(d + '/' + m + '/' + y);
    }
}
$('#tgl_transaksi, #top_jatuh_tempo').on('change', updateJatuhTempo);
updateJatuhTempo(); // call on load

// Submit bayar footer
$('#btnSelesaiFooter').click(function () {
    if (currentSubTotal <= 0) {
        Swal.fire('Peringatan', 'Detail barang belum dimasukkan', 'warning');
        return;
    }

    let diskonPct = parseFloat($('#input_diskon_nota').val()) || 0;
    let diskonNominal = Math.round(currentSubTotal * (diskonPct / 100));
    
    let formData = {
        id_pelanggan: $('#id_pelanggan').val(),
        tgl: $('#tgl_transaksi').val(),
        top_jatuh_tempo: $('#top_jatuh_tempo').val(),
        diskon_clean: diskonNominal,
        no_faktur: '' 
    };

    $.ajax({
        url: base_url + 'kasirdistributor/bayarkasir',
        type: 'POST',
        data: formData,
        dataType: 'JSON',
        success: function (res) {
            if (res.status) {
                let invoice_number = res.no_faktur;
                Swal.fire({
                    title: 'Transaksi Berhasil!',
                    html: `
                        <p class="mb-3">Penjualan tersimpan dengan Faktur: <br><strong>${invoice_number}</strong></p>
                        <p class="text-muted small">Pilih format cetak di bawah ini:</p>
                        <div class="d-flex flex-wrap justify-content-center">
                            <button onclick="cetakFakturQZ('${invoice_number}', '58')" class="btn btn-primary m-1 shadow-sm"><i class="fas fa-bolt mr-1"></i> QZ 58mm (Rapi)</button>
                            <button onclick="cetakFakturQZ('${invoice_number}', '80')" class="btn btn-primary m-1 shadow-sm"><i class="fas fa-bolt mr-1"></i> QZ 80mm (Rapi)</button>
                            <button onclick="cetakFaktur('${invoice_number}', 'dotmetrix')" class="btn btn-outline-success m-1 shadow-sm"><i class="fas fa-print mr-1"></i> Dot Matrix</button>
                            <button onclick="cetakFaktur('${invoice_number}', 'pdf')" class="btn btn-outline-danger m-1 shadow-sm"><i class="fas fa-file-pdf mr-1"></i> Print PDF</button>
                        </div>
                    `,
                    icon: 'success',
                    showConfirmButton: true,
                    confirmButtonText: 'Selesai Transaksi <i class="fas fa-arrow-right ml-1"></i>',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = base_url + "kasirdistributor";
                });
            } else {
                Swal.fire('Gagal', res.message, 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'Terjadi kesalahan saat menyimpan transaksi', 'error');
        }
    });
});

// Format harga
$(function () {
    $('#harga_jual').keyup(function () {
        $(this).val(formatRupiah($(this).val()));
    });
    $('#harga_jual_modal').keyup(function () {
        $(this).val(formatRupiah($(this).val()));
    });
});

var formatRupiah = function(num) {
  var str = num.toString().replace(/[^,\d]/g, '');
  var split = str.split(',');
  var sisa = split[0].length % 3;
  var rupiah = split[0].substr(0, sisa);
  var ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  if (ribuan) {
    var separator = sisa ? '.' : '';
    rupiah += separator + ribuan.join('.');
  }

  rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
  return rupiah;
};

// Printing functions are now in common-print.js
