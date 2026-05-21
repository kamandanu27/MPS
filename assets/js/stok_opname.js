let table;

$(document).ready(function () {
  load();

  if ($('.datepicker').length) {
    $('.datepicker').daterangepicker({ singleDatePicker: true, locale: { format: 'DD/MM/YYYY' } });
  }
});

function load(){
  var tgl_awal = $('#tgl_awal').val();
  var tgl_akhir = $('#tgl_akhir').val();
  
  table = $('#tabelStokOpname').DataTable({
    "paging": true, "lengthChange": true, "searching": true,
    "ordering": true, "info": false, "autoWidth": false, "destroy": true,
    "ajax": {
      url: base_url + "stok_opname/ajax_list",
      type: "POST",
      data: { tgl_awal: tgl_awal, tgl_akhir: tgl_akhir },
    },
    "columnDefs": [{ targets: -1, orderable: false, className: "text-center" }]
  });
}

$('#btnFilterOpname').click(function(){ load(); });

function showOpname(id) {
    $('#modalDetailOpname').modal('show');
    $('#dataDetailOpname').load(base_url + 'stok_opname/show/' + id);
}

function deleteOpname(id) {
    Swal.fire({
        title: 'Hapus Opname?',
        text: "Peringatan: Menghapus opname tidak akan mengembalikan stok yang sudah terlanjur di-adjust!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(base_url + "stok_opname/delete/" + id, function () {
                Swal.fire({ icon: 'success', title: 'Dihapus', showConfirmButton: false, timer: 1500 });
                load();
            });
        }
    });
}

// Logic Cetak Sheet
$('#btnCetakSheet').click(function() {
    $('#modalCetakSheet').modal('show');
    
    // Load Kategori for Select
    if ($('#id_kategori_cetak option').length <= 1) { // only load once
        $.getJSON(base_url + 'stok_opname/get_kategori', function(res) {
            let html = '<option value="">-- Semua Kategori --</option>';
            res.forEach(item => {
                html += `<option value="${item.id}">${item.nama_kategori}</option>`;
            });
            $('#id_kategori_cetak').html(html);
        });
    }
});

$('#btnProsesCetak').click(function() {
    const id_kat = $('#id_kategori_cetak').val();
    const url = base_url + 'stok_opname/print_sheet?id_kategori=' + id_kat;
    window.open(url, '_blank');
    $('#modalCetakSheet').modal('hide');
});
