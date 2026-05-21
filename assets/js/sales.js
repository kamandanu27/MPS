$(document).ready(function() {
    $('#tableSales').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "language": {
            "url": base_url + "assets/datatables/Indonesian.json"
        },
        "dom": "<'row mb-3'<'col-sm-6'l><'col-sm-6'f>>" +
               "<'row'<'col-sm-12'tr>>" +
               "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
    });
});
