$(document).ready(function () {
    $('#tabelPenjualanPelanggan').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": false,
        "order": [[0, "asc"]],
        "dom": 'Bfrtip',
        "buttons": [
            {
                extend: 'excelHtml5',
                title: 'Rincian Penjualan per Pelanggan',
                className: 'btn btn-success btn-sm font-weight-bold shadow-sm mb-2'
            }
        ]
    });
});
