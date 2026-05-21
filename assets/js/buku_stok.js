$(document).ready(function () {
    if ($('.js-example-basic-single').length) {
        $('.js-example-basic-single').select2();
    }
    if ($('.datepicker').length) {
        $('.datepicker').daterangepicker({ singleDatePicker: true, locale: { format: 'DD/MM/YYYY' } });
    }
});

$('#btnFilterStok').click(function () {
    var id_barang = $('#id_barang').val();
    if (!id_barang) {
        Swal.fire('Error', 'Pilih barang terlebih dahulu!', 'error');
        return;
    }

    var tgl_awal = $('#tgl_awal').val();
    var tgl_akhir = $('#tgl_akhir').val();

    $('#tabelBukuStok').DataTable({
        "paging": false, "lengthChange": false, "searching": false,
        "ordering": false, "info": false, "autoWidth": false, "destroy": true,
        "ajax": {
            url: base_url + "buku_stok/ajax_list",
            type: "POST",
            data: function(d) {
                d.id_barang = $('#id_barang').val();
                d.tgl_awal = $('#tgl_awal').val();
                d.tgl_akhir = $('#tgl_akhir').val();
            }
        },
        "columnDefs": [
            { targets: [4, 5, 6], className: "text-right font-weight-bold" }
        ],
        "dom": "Bfrtip",
        "buttons": ['print', 'excel', 'pdf', 'csv', 'copy']
    });
});
