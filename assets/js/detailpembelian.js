let table;

$(document).ready(function () {
  load();

  // Listener untuk Metode Pembayaran di Modal Pembelian
  $(document).on('change', 'input[name="metode"]', function() {
    if ($(this).val() == 'Kredit') {
      $('#div_jatuh_tempo').fadeIn();
      $('#tgl_jatuh_tempo_input').attr('required', true);
      
      // Set default 30 hari jika belum diisi
      if($('#tgl_jatuh_tempo_input').val() == ''){
         let thirtyDaysLater = moment().add(30, 'days').format('DD/MM/YYYY');
         $('#tgl_jatuh_tempo_input').val(thirtyDaysLater);
         
         // Initialize datepicker if not already done or to refresh it
         $('#tgl_jatuh_tempo_input').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            autoApply: true,
            startDate: thirtyDaysLater,
            locale: {
              format: 'DD/MM/YYYY'
            }
         });
      }
    } else {
      $('#div_jatuh_tempo').fadeOut();
      $('#tgl_jatuh_tempo_input').removeAttr('required');
    }
  });
});

function load(){
  $('.js-example-basic-single').select2();
  
  table = $('#tabelBarang').DataTable({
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
      url: base_url + "pembelian/ajax_barang",
    },
    "columnDefs": [{
      targets: -1,
      orderable: false,
    }],
  });

  tableDetail = $('#tabelDetailPembelian').DataTable({
    "paging": false,
    "lengthChange": true,
    "searching": true,
    "ordering": false,
    "info": false,
    "responsive": false,
    "autoWidth": false,
    "destroy": true,
    "pageLength": 10,
    ajax: {
      url: base_url + "pembelian/ajax_detail",
    }
  });

  total_barang();

  $('#kodeBarang').val('');
	$('#id_barang').val('');
  $('#barcode').val('');
  $('#nama_barang').val('');
  $('#satuan').val('');
  $('#harga_beli').val('');
  $('#qty').val(1);
  $('#kodeBarang').focus();
}

function pilihBarangFromRow(id_barang, barcode, nama_barang, kategori, satuan, harga_beli, stok) {
  $('#kodeBarang').val(barcode);
	$('#id_barang').val(id_barang);
  $('#barcode').val(barcode);
  $('#nama_barang').val(nama_barang);
  $('#satuan').val(satuan);
  $('#harga_beli').val(harga_beli);
  $('#modalBarang').modal('hide');
  $('#qty').focus();
};

$('#addCartForm').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "pembelian/addcart",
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
      error: function () {
        Swal.fire('Error', 'Terjadi kesalahan saat menyimpan data', 'error');
      }
    });
});

function total_barang(){
  $("#total_barang").load(base_url +"pembelian/total_barang/");
}

$(document).on("click","#showBarang",function(){
  $('#modalBarang').modal('show');
});

function editBarangFromRow(id, nama_barang, satuan, harga_beli, qty) {
  $('#modalEdit').modal('show');
  $('#id_modal').val(id);
  $('#nama_barang_modal').val(nama_barang);
  $('#satuan_modal').val(satuan);
  $('#harga_beli_modal').val(harga_beli);
  $('#qty_modal').val(qty);
}

$('#formEditbarang').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "pembelian/editcart",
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
      error: function () {
        Swal.fire('Error', 'Terjadi kesalahan saat menyimpan data', 'error');
      }
    });
});


function hapusBarangFromRow(id) {
  Swal.fire({
    title: 'Hapus Data?',
    text: "Data akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "pembelian/ajax_delete_barang/" + id, function () {
        load();
      });
    }
  });
}

$( "#bayarKasir" ).click(bayarKasir);

function bayarKasir(){
  var totalGrandKasir = $('#totalGrandKasir').val();
  if(totalGrandKasir < 1){
    Swal.fire('Peringatan', 'Detail Barang Belum Dimasukan', 'warning');
    return;
  }
	$('#doBayarKasir').modal('show');
  $("#divfaktur_beli").load(base_url + "pembelian/nofaktur/");
  $("#hitungTotal").html('<b>Rp.'+totalGrandKasir+'</b>');

  // Reset state modal
  $('#metode1').prop('checked', true).trigger('change');
  $('#div_jatuh_tempo').hide();
  $('#tgl_jatuh_tempo_input').val('').removeAttr('required');
}

$('#formBayarkasir').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "pembelian/bayarkasir",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          Swal.fire({
              title: 'Berhasil!',
              text: 'Data Pembelian Berhasil Disimpan',
              icon: 'success',
              timer: 2000,
              showConfirmButton: false,
              allowOutsideClick: false
          }).then(() => {
              window.location.href = base_url + "pembelian"; // sesuaikan dengan halaman tujuan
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



    $(function(){
      $("#harga_beli").keyup(function(e){
        $(this).val(format($(this).val()));
      });

      $("#harga_beli_modal").keyup(function(e){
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
