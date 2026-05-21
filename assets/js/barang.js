let table;

$(document).ready(function () {
  table = $('#tabelBarang').DataTable({
    responsive: true,
    processing: true,
    ajax: { 
      url: base_url + "barang/ajax_list/",
      type: "POST"
    },
    "columnDefs": [{
      targets: -1,
      orderable: false,
    },{
      targets: '.dt-right',
      className: "dt-body-right"
    }],
    "drawCallback": function(settings) {
      // Get stats from JSON response
      let json = settings.json;
      if (json && json.stats) {
        $('#stat-total-barang').text(json.stats.total);
        $('#stat-stok-limit').text(json.stats.low);
      }
    }
  });

  $('#formBarang').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "barang/ajax_save",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modalBarang').modal('hide');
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


function addBarang() {
  $('#formBarang')[0].reset();
  $('#id').val('');
  $('#modalBarang').modal('show');
}



function editBarang(id) {
  $.get(base_url + "barang/ajax_edit/" + id, function (data) {
    $('#id').val(data.id);
    $('#kode_barang').val(data.kode_barang);
    $('#nama_barang').val(data.nama_barang);
    $('#barcode').val(data.barcode);
    $('#formBarang select[name="id_kategori"]').val(data.id_kategori).trigger('change'); // isi select
    $('#formBarang select[name="id_satuan"]').val(data.id_satuan).trigger('change'); // isi select
    $('#harga_beli').val(format(data.harga_beli));
    $('#hpp').val(format(data.hpp));
    $('#harga_jual').val(format(data.harga_jual));
    $('#stok_limit').val(data.stok_limit);
    $('#modalBarang').modal('show');
  }, 'json');
}

function importBarang() {
  $('#formImportBarang')[0].reset();
  $('#modalImportBarang').modal('show');
}

function importKonversi() {
  $('#formImportKonversi')[0].reset();
  $('#modalImportKonversi').modal('show');
}

$(document).on('submit', '#formImportBarang', function (e) {
  e.preventDefault();
  let formData = new FormData(this);
  $('#btnImportSubmit').prop('disabled', true).text('Sedang Memproses...');

  $.ajax({
    url: base_url + "barang/import_excel",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    dataType: "JSON",
    success: function (res) {
      $('#btnImportSubmit').prop('disabled', false).text('Import Data');
      if (res.status) {
        $('#modalImportBarang').modal('hide');
        table.ajax.reload(null, false);
        Swal.fire('Berhasil', res.message, 'success');
      } else {
        Swal.fire('Gagal', res.message, 'error');
      }
    },
    error: function () {
      $('#btnImportSubmit').prop('disabled', false).text('Import Data');
      Swal.fire('Error', 'Terjadi kesalahan saat mengimport data', 'error');
    }
  });
});

$(document).on('submit', '#formImportKonversi', function (e) {
  e.preventDefault();
  let formData = new FormData(this);
  $('#btnImportKonversiSubmit').prop('disabled', true).text('Sedang Memproses...');

  $.ajax({
    url: base_url + "barang/import_konversi_excel",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    dataType: "JSON",
    success: function (res) {
      $('#btnImportKonversiSubmit').prop('disabled', false).text('Import Konversi');
      if (res.status) {
        $('#modalImportKonversi').modal('hide');
        table.ajax.reload(null, false);
        Swal.fire('Berhasil', res.message, 'success');
      } else {
        Swal.fire('Gagal', res.message, 'error');
      }
    },
    error: function () {
      $('#btnImportKonversiSubmit').prop('disabled', false).text('Import Konversi');
      Swal.fire('Error', 'Terjadi kesalahan saat mengimport data konversi', 'error');
    }
  });
});


function reloadTable() {
   table.ajax.url(base_url +"barang/ajax_list").load();
}
function limitBarang() {
   table.ajax.url(base_url +"barang/limit_list").load();
}
function expiredBarang() {
  table.ajax.url(base_url +"barang/expired_list").load();
}

function deleteBarang(id) {
  Swal.fire({
    title: 'Hapus Data?',
    text: "Data akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "barang/ajax_delete/" + id, function () {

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

$("#harga_beli").keyup(function(e){
  $(this).val(format($(this).val()));
});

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
