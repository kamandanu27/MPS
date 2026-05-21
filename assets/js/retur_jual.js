let table;
let tableDetail;

$(document).ready(function () {
  load();

  if ($('.datepicker').length) {
    $('.datepicker').daterangepicker({ singleDatePicker: true, locale: { format: 'DD/MM/YYYY' } });
  }
});

function load(){
  if ($('#tabelretur_jual').length) {
      var tgl_awal      = $('#tgl_awal').val();
      if(tgl_awal && tgl_awal.includes('/')) tgl_awal = tgl_awal.split('/').reverse().join('-');
      var tgl_akhir     = $('#tgl_akhir').val();
      if(tgl_akhir && tgl_akhir.includes('/')) tgl_akhir = tgl_akhir.split('/').reverse().join('-');
      var metode        = $('#metode').val();
      
      var value = {
        tgl_awal: tgl_awal,
        tgl_akhir: tgl_akhir,
        metode: metode
      };

      table = $('#tabelretur_jual').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": false,
        "responsive": false,
        "autoWidth": false,
        "destroy": true,
        "pageLength": 10,
        "ajax": {
          url: base_url + "retur_jual/ajax_list",
          type: "POST",
          data: value,
        },
        "columnDefs": [{ targets: -1, orderable: false }],
        "dom": "Bfrtip",
        "buttons": ['print', 'excel', 'pdf', 'csv', 'copy']
      });
      total_retur_jual();
  }

  if ($('#tabeldetail_retur_jual').length) {
      if ($('.js-example-basic-single').length) {
          $('.js-example-basic-single').select2();
      }
      
      tableBarang = $('#tabelBarang').DataTable({
        "paging": true, "lengthChange": true, "searching": true,
        "ordering": true, "info": false, "autoWidth": false, "destroy": true,
        "ajax": { url: base_url + "retur_jual/ajax_barang" },
        "columnDefs": [{ targets: -1, orderable: false }]
      });

      tableDetail = $('#tabeldetail_retur_jual').DataTable({
        "paging": false, "lengthChange": true, "searching": true,
        "ordering": false, "info": false, "autoWidth": false, "destroy": true,
        "ajax": { url: base_url + "retur_jual/ajax_detail" }
      });

      total_barang();
      resetForm();
  }
}

function resetForm() {
    $('#kodeBarang').val('').focus();
    $('#id_barang').val('');
    $('#barcode').val('');
    $('#nama_barang').val('');
    $('#satuan').val('');
    $('#harga_jual').val('');
    $('#qty').val(1);
}

function total_retur_jual(){
  var tgl_awal = $('#tgl_awal').val();
  var tgl_akhir = $('#tgl_akhir').val();
  var metode = $('#metode').val();
  $.post(base_url +"retur_jual/total_retur_jual", {tgl_awal: tgl_awal, tgl_akhir: tgl_akhir, metode: metode}, function(data){
      $("#total_retur_jual").html(data);
  });
}

$(document).on("click","#cariretur_jual",function(){
  load();
});

function detailretur_jual(id) {
  $('#modalDetail').modal('show');
  $("#dataShow").load(base_url +"retur_jual/show/"+id);
}

function deleteretur_jual(id) {
  Swal.fire({
    title: 'Hapus Data Ini?',
    text: "Peringatan: Menghapus retur penjualan akan mempengaruhi laporan keuangan tanpa membalikkan stok yang sudah dimasukkan!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "retur_jual/ajax_delete_retur_jual/" + id, function () {
        $('#modalDetail').modal('hide');
        Swal.fire({ icon: 'success', title: 'Berhasil', showConfirmButton: false, timer: 1500 });
        load();
      });
    }
  });
}

// ======================= ADD CART =======================
function pilihBarangFromRow(id_barang, barcode, nama_barang, kategori, satuan, harga_jual, stok) {
  $('#kodeBarang').val(barcode);
  $('#id_barang').val(id_barang);
  $('#nama_barang').val(nama_barang);
  $('#satuan').val(satuan);
  $('#harga_jual').val(formatRupiah(harga_jual));
  $('#modalBarang').modal('hide');
  $('#qty').focus();
}

$(document).on("click","#showBarang",function(){
  $('#modalBarang').modal('show');
});

$('#addCartForm').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "retur_jual/addcart",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          load();
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      },
      error: function() {
        Swal.fire('Error', 'Terjadi kesalahan pada sistem saat menambah barang.', 'error');
      }
    });
});

function total_barang(){
  $("#total_barang").load(base_url +"retur_jual/total_barang/");
}

function editBarangFromRow(id, nama_barang, satuan, harga_jual, qty) {
  $('#modalEdit').modal('show');
  $('#id_modal').val(id);
  $('#nama_barang_modal').val(nama_barang);
  $('#satuan_modal').val(satuan);
  $('#harga_jual_modal').val(formatRupiah(harga_jual));
  $('#qty_modal').val(qty);
}

$('#formEditbarang').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "retur_jual/editcart",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          load();
          $('#modalEdit').modal('hide');
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      },
      error: function() {
        Swal.fire('Error', 'Terjadi kesalahan pada sistem saat mengedit barang.', 'error');
      }
    });
});

function hapusBarangFromRow(id) {
  Swal.fire({
    title: 'Hapus Item?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "retur_jual/ajax_delete_barang/" + id, function () { load(); });
    }
  });
}

$('#bayarKasir').click(function(){
  var totalGrandKasir = $('#totalGrandKasir').val() || 0;
  if(totalGrandKasir < 1){
    Swal.fire('Peringatan', 'Detail Barang Belum Dimasukan', 'warning');
    return;
  }
  $('#doBayarKasir').modal('show');
  $("#divfaktur").load(base_url + "retur_jual/nofaktur/");
  $("#hitungTotal").html('<b class="text-danger" style="font-size: 1.5rem;">Rp. ' + formatRupiah(totalGrandKasir) + '</b>');
});

$('#formBayarkasir').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "retur_jual/save_retur",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          Swal.fire({
              title: 'Retur Berhasil!', icon: 'success', timer: 1500, showConfirmButton: false
          }).then(() => {
              window.location.href = base_url + "retur_jual"; 
          });
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      },
      error: function() {
        Swal.fire('Error', 'Terjadi kesalahan pada sistem saat memproses transaksi retur.', 'error');
      }
    });
});

$(function(){
    $('#harga_jual').keyup(function(){ $(this).val(formatRupiah($(this).val())); });
    $('#harga_jual_modal').keyup(function(){ $(this).val(formatRupiah($(this).val())); });
});

var formatRupiah = function(num) {
  // Ambil angka bulat saja jika input berupa decimal/float string
  var cleanNum = Math.floor(parseFloat(num) || 0);
  var str = cleanNum.toString().replace(/[^,\d]/g, '');
  var split = str.split(',');
  var sisa = split[0].length % 3;
  var rupiah = split[0].substr(0, sisa);
  var ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  if (ribuan) {
    var separator = sisa ? '.' : '';
    rupiah += separator + ribuan.join('.');
  }

  rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
  return rupiah;
};
