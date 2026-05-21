let table;

$(document).ready(function () {
  var id = $('#id_barang').val();;
  table = $('#tabelKKonversi').DataTable({
    page: false,
    responsive: true,
    processing: true,
    ajax: { 
      url: base_url + "konversi/ajax-list/"+id
    },
    "columnDefs": [{
      targets: -1,
      orderable: false,
    }]
  });

  $('#formKonversi').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "konversi/ajax_save",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modalKonversi').modal('hide');
          table.ajax.reload(null, false);

          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: $('#id').val() ? 'Data berhasil diperbarui!' : 'Data berhasil ditambahkan!',
            showConfirmButton: false,
            timer: 2000
          });

        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      },
      error: function () {
        Swal.fire('Error', 'Terjadi kesalahan saat menyimpan data', 'error');
      }
    });
  });

});

$(document).on("click","#addKonversi",function(){
  var id = $(this).attr("data-id");
  $('#formKonversi')[0].reset();
  $('#id').val('');
  $('#id_produk').val(id);
  $('#modalKonversi').modal('show');
});



function editKonversi(id) {
  $.get(base_url + "konversi/ajax_edit/" + id, function (data) {
    $('#id').val(data.id);
    $('#id_produk').val(data.id_produk);
    $('#formKonversi select[name="nama_satuan"]').val(data.nama_satuan).trigger('change'); // isi select
    $('#konversi').val(data.konversi);
    $('#harga_jual').val(format(data.harga_jual));
    $('#modalKonversi').modal('show');
  }, 'json');
}

function deleteKonversi(id) {
  Swal.fire({
    title: 'Hapus Data?',
    text: "Data akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "konversi/ajax_delete/" + id, function () {

        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Data Berhasil Dihapus',
            showConfirmButton: false,
            timer: 2000
          });

        table.ajax.reload();
      });
    }
  });
}

$("#harga_jual").keyup(function(e){
  $(this).val(format($(this).val()));
});

var format = function(num){
  var str = num.toString().replace("", ""), parts = false, output = [], i = 1, formatted = null;
  if(str.indexOf(".") > 0) {
    parts = str.split(".");
    str = parts[0];
  }
  str = str.split("").reverse();
  for(var j = 0, len = str.length; j < len; j++) {
    if(str[j] != ",") {
        output.push(str[j]);
        if(i%3 == 0 && j < (len - 1)) {
        output.push(",");
        }
        i++;
    }
  }
  formatted = output.reverse().join("");
  return("" + formatted + ((parts) ? "." + parts[1].substr(0, 2) : ""));
};
function hanyaAngka(event) {
  var angka = (event.which) ? event.which : event.keyCode
  if (angka != 46 && angka > 31 && (angka < 48 || angka > 57))
        return false;
  return true;
}
