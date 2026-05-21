$(document).ready(function () {
    $('#tabelUmurPiutang').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "order": [[4, "desc"]] // Order by Age descending
    });
});
