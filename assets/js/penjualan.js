let table;

$(document).ready(function () {
    $('.select2').select2({ theme: 'bootstrap4' });
    initTable();
});

function initTable() {
    table = $('#tabelPenjualan').DataTable({
        paging: true, lengthChange: true, searching: true,
        ordering: true, info: true, responsive: true,
        autoWidth: false, destroy: true, pageLength: 15,
        ajax: {
            url: base_url + 'penjualan/ajax_list',
            type: 'POST',
            data: function (d) {
                d.type = $('#type').val();
                d.tgl_awal = $('#tgl_awal').val().split('/').reverse().join('-');
                d.tgl_akhir = $('#tgl_akhir').val().split('/').reverse().join('-');
                d.id_pelanggan = $('#id_pelanggan').val();
                d.id_sales = $('#id_sales').val();
                d.metode = $('#metode').val();
            },
            dataSrc: function (json) {
                $('#totalWidget').text(json.total_transaksi);
                return json.data;
            }
        },
        order: [[0, 'desc'], [1, 'desc']],
        language: {
            url: base_url + 'assets/datatables/Indonesian.json'
        }
    });
}

function applyFilter() {
    table.ajax.reload();
}

function resetFilter() {
    let now = new Date();
    let isRetail = $('#type').val() === 'Retail';
    let firstDay = isRetail ? 
                   ('0' + now.getDate()).slice(-2) + '/' + ('0' + (now.getMonth() + 1)).slice(-2) + '/' + now.getFullYear() : 
                   '01/' + ('0' + (now.getMonth() + 1)).slice(-2) + '/' + now.getFullYear();
    let today = ('0' + now.getDate()).slice(-2) + '/' + ('0' + (now.getMonth() + 1)).slice(-2) + '/' + now.getFullYear();
    
    $('#tgl_awal').val(firstDay).trigger('change');
    $('#tgl_akhir').val(today).trigger('change');
    $('#id_pelanggan').val('').trigger('change');
    $('#id_sales').val('').trigger('change');
    $('#metode').val('').trigger('change');
    table.ajax.reload();
}

window.cetakFaktur = function (nofaktur, jenis) {
    window.open(base_url + "cetak/faktur/" + nofaktur + "/" + jenis, "_blank", "width=800,height=600");
};

window.viewTransaction = function(id) {
    $('#dataShow').html('<div class="p-5 text-center"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Memuat data...</p></div>');
    $('#modalDetail').modal('show');
    
    $.ajax({
        url: base_url + 'penjualan/show/' + id,
        type: 'GET',
        success: function(res) {
            $('#dataShow').html(res);
        },
        error: function() {
            $('#dataShow').html('<div class="alert alert-danger m-3">Gagal mengambil data. Silakan coba lagi.</div>');
        }
    });
};
