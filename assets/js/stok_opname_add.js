let items = [];

$(document).ready(function () {
    if ($('.datepicker').length) {
        $('.datepicker').daterangepicker({ singleDatePicker: true, locale: { format: 'DD/MM/YYYY' } });
    }
});

$('#btnCariBarang').click(function () {
    $('#modalBarangOpname').modal('show');
    $('#listBarangTable').DataTable({
        "paging": true, "lengthChange": true, "searching": true,
        "ordering": true, "info": false, "autoWidth": false, "destroy": true,
        "ajax": { url: base_url + "stok_opname/ajax_barang" }
    });
});

function pilihBarang(id_barang, barcode, nama_barang, stok_sistem, hpp) {
    // Check if duplicate
    var found = items.find(i => i.id_barang == id_barang);
    if (found) { Swal.fire('Error', 'Barang sudah masuk list!', 'error'); return; }

    items.push({
        id_barang: id_barang,
        barcode: barcode,
        nama_barang: nama_barang,
        stok_sistem: stok_sistem,
        stok_fisik: stok_sistem, // default same
        hpp: hpp
    });
    $('#modalBarangOpname').modal('hide');
    renderTable();
}

function renderTable() {
    var html = '';
    items.forEach((item, index) => {
        var selisih = item.stok_fisik - item.stok_sistem;
        var badge = selisih > 0 ? 'badge-success' : (selisih < 0 ? 'badge-danger' : 'badge-light');
        var sign = selisih > 0 ? '+' : '';

        html += `
            <tr data-index="${index}">
                <td class="align-middle">
                    <b>${item.nama_barang}</b>
                    <small class="text-muted d-block">${item.barcode}</small>
                </td>
                <td class="text-center align-middle font-weight-bold">${item.stok_sistem}</td>
                <td class="text-center align-middle">
                    <input type="number" class="form-control text-center input-stok-fisik mx-auto" 
                           value="${item.stok_fisik}" style="width: 80px;" 
                           onchange="updateStokFisik(${index}, this.value)">
                </td>
                <td class="text-center align-middle">
                    <span class="badge ${badge} px-3 py-2" style="font-size: 0.9rem;">${sign}${selisih}</span>
                </td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeItem(${index})"><i class="fas fa-trash-alt"></i></button>
                </td>
            </tr>
        `;
    });
    if (items.length == 0) {
        html = '<tr><td colspan="5" class="text-center py-4 bg-white text-muted italic">Pilih produk menggunakan tombol di atas</td></tr>';
    }
    $('#tabelItemOpname tbody').html(html);
}

function updateStokFisik(index, val) {
    items[index].stok_fisik = parseInt(val) || 0;
    renderTable();
}

function removeItem(index) {
    items.splice(index, 1);
    renderTable();
}

$('#btnSimpanOpname').click(function () {
    if (items.length == 0) {
        Swal.fire('Peringatan', 'Detail barang opname belum diinputkan!', 'warning');
        return;
    }

    Swal.fire({
        title: 'Konfirmasi Simpan?',
        text: "Pastikan semua stok fisik sudah sesuai. Stok sistem akan otomatis di-adjust!",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Finalisasi!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: base_url + "stok_opname/save",
                type: "POST",
                data: {
                    tgl: $('#tgl_opname').val(),
                    keterangan: $('#keterangan').val(),
                    items_json: JSON.stringify(items)
                },
                dataType: "JSON",
                success: function (res) {
                    if (res.status) {
                        Swal.fire({ icon: 'success', title: 'Opname Disimpan', showConfirmButton: false, timer: 1500 })
                            .then(() => { window.location.href = base_url + "stok_opname"; });
                    } else {
                        Swal.fire('Gagal', res.message || 'Gagal menyimpan opname', 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error Server', 'Respons: ' + xhr.responseText.substring(0, 300), 'error');
                }
            });
        }
    });

});
