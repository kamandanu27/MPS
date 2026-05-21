let table;

$(document).ready(function () {
  table = $('#tabeldaftar_akun').DataTable({
    responsive: true,
    processing: true,
    paging: false,
    ordering: false,
    ajax: { 
      url: base_url + "daftar_akun/ajax_list",
      type: "POST"
    }
  });

  $('#formdaftar_akun').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "daftar_akun/ajax_save",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modaldaftar_akun').modal('hide');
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

function adddaftar_akun() {
  $('#formdaftar_akun')[0].reset();
  $('#id').val('');
  $('#modaldaftar_akun').modal('show');
}



function editdaftar_akun(id) {
  $.get(base_url + "daftar_akun/ajax_edit/" + id, function (data) {
    $('#id').val(data.id);
    $('#nomor_akun').val(data.nomor_akun);
    $('#nama_akun').val(data.nama_akun);
    $('#formdaftar_akun select[name="id_kategori_akun"]').val(data.id_kategori_akun).trigger('change'); // isi select
    $('#formdaftar_akun select[name="kelompok"]').val(data.kelompok).trigger('change'); // isi select
    $('#formdaftar_akun select[name="posisi"]').val(data.posisi).trigger('change'); // isi select
    $('#saldo_awal').val(data.saldo_awal);
    $('#modaldaftar_akun').modal('show');
  }, 'json');
}

function reloadTable() {
   table.ajax.reload();
}

function deletedaftar_akun(id) {
  Swal.fire({
    title: 'Hapus Data?',
    text: "Data akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "daftar_akun/ajax_delete/" + id, function () {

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


    $(function(){
      $("#saldo_awal").keyup(function(e){
        $(this).val(format($(this).val()));
      });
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

