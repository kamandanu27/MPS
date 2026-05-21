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
  table = $('#tabelPembelian').DataTable({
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
      url: base_url + "pembelian/ajax_list",
      type: "POST",
      data: value,
    },
    "columnDefs": [{
      targets: -1,
      orderable: false,
    }]
  });
  total_pembelian();
}

function total_pembelian(){
  var tgl_awal      = $('#tgl_awal').val();
  var tgl_akhir     = $('#tgl_akhir').val();
  var metode        = $('#metode').val();
  $("#total_pembelian").load(base_url +"pembelian/total_pembelian", {tgl_awal: tgl_awal, tgl_akhir: tgl_akhir, metode: metode});
}

$(document).on("click","#cariPembelian",function(){
  load();
});

function detailPembelian(id) {
  $('#modalDetail').modal('show');
  $("#dataShow").load(base_url +"pembelian/show/"+id);
}

function deletepembelian(id) {
  Swal.fire({
    title: 'Hapus Data Ini?',
    text: "Jika Anda Ingin Menghapus Pembelian, bisa terjadi kesalahan stok!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "pembelian/ajax_delete_pembelian/" + id, function () {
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
