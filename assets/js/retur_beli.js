let table;

$(document).ready(function () {
  load();
});

function load(){
  var tgl_awal      = $('#tgl_awal').val();
  var tgl_akhir     = $('#tgl_akhir').val();
  var metode        = $('#metode').val();
  var value = {
    tgl_awal: tgl_awal,
    tgl_akhir: tgl_akhir,
    metode: metode
  };
  table = $('#tabelretur_beli').DataTable({
    "paging": true,
    "lengthChange": true,
    "searching": true,
    "ordering": true,
    "info": false,
    "responsive": false,
    "autoWidth": false,
    "destroy": true,
    "pageLength": 10,
    ajax: {
      url: base_url + "retur_beli/ajax_list",
      type: "POST",
      data: value,
    },
    "columnDefs": [{
      targets: -1,
      orderable: false,
    }],
    "dom": "Bfrtip",
    "buttons": [
        {
            extend: 'print',
            exportOptions: {
            orthogonal: 'export',
            columns: [0,1,2,3,4,5]
            }
        },
        {
            extend: 'excel',
            exportOptions: {
            orthogonal: 'export',
            columns: [0,1,2,3,4,5]
            }
        },
        {
            extend: 'pdf',
            exportOptions: {
            columns: [0,1,2,3,4,5]
            }
        },
        {
            extend: 'csv',
            exportOptions: {
            columns: [0,1,2,3,4,5]
            }
        },
        {
            extend: 'copy',
            exportOptions: {
            columns: [0,1,2,3,4,5]
            }
        }
    ]
  });
  total_retur_beli();
}

function total_retur_beli(){
  var tgl_awal      = $('#tgl_awal').val();
  var tgl_akhir     = $('#tgl_akhir').val();
  var metode        = $('#metode').val();
  $("#total_retur_beli").load(base_url +"retur_beli/total_retur_beli", {tgl_awal: tgl_awal, tgl_akhir: tgl_akhir, metode: metode});
}

$(document).on("click","#cariretur_beli",function(){
  load();
});

function detailretur_beli(id) {
  $('#modalDetail').modal('show');
  $("#dataShow").load(base_url +"retur_beli/show/"+id);
}

function deleteretur_beli(id) {
  Swal.fire({
    title: 'Hapus Data Ini?',
    text: "Jika Anda Ingin Menghapus retur_beli, bisa terjadi kesalahan stok!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "retur_beli/ajax_delete_retur_beli/" + id, function () {
        $('#modalDetail').modal('hide');
         Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Data Berhasil Dihapus',
            showConfirmButton: false,
            timer: 2000
          });
        load();
      });
    }
  });
}
