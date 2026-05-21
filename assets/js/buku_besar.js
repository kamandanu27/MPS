let table;

$(document).ready(function () {
  
});

function load(){
  var tgl_awal      = $('#tgl_awal').val();
  var tgl_akhir     = $('#tgl_akhir').val();
  var id_akun        = $('#id_akun').val();
  var value = {
    tgl_awal: tgl_awal,
    tgl_akhir: tgl_akhir,
    id_akun: id_akun
  };
  if(id_akun == ''){
    Swal.fire({
      icon: 'error',
      title: 'Peringatan',
      text: 'Akun Belum Dipilih!!'
    });
    return;
  }
  $("#div_filter").load(base_url +"buku_besar/filter", {tgl_awal: tgl_awal, tgl_akhir: tgl_akhir, id_akun: id_akun});
}

function total_pembelian(){
  var tgl_awal      = $('#tgl_awal').val();
  var tgl_akhir     = $('#tgl_akhir').val();
  var metode        = $('#metode').val();
  $("#total_pembelian").load(base_url +"pembelian/total_pembelian/"+tgl_awal+"/"+tgl_akhir+"/"+metode);
}

$(document).on("click","#cariAkun",function(){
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
