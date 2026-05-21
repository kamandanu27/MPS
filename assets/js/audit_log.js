var table;
$(document).ready(function() {
    table = $('#tableAudit').DataTable({
        "processing": true,
        "serverSide": true,
        "order": [[4, "desc"]], // Default order by timestamp column
        "ajax": {
            "url": base_url + "audit_log/ajax_list",
            "type": "POST"
        },
        "columnDefs": [
            { "targets": [0], "orderable": false },
            { "targets": [4], "className": "text-muted small" }
        ],
        "language": {
            "url": base_url + "assets/datatables/Indonesian.json"
        }
    });
});

function reload_table() {
    table.ajax.reload(null, false);
}
