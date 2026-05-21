let table;

$(document).ready(function () {
  load();

  // Auto-toggle Mutasi Target
  $('#asal_tf').change(function() {
    let asal = $(this).val();
    if (asal == ID_KAS) {
        $('#tujuan_tf').val(ID_BANK).trigger('change');
    } else if (asal == ID_BANK) {
        $('#tujuan_tf').val(ID_KAS).trigger('change');
    } else {
        $('#tujuan_tf').val('').trigger('change');
    }
  });

  // Submit Pengeluaran
  $('#formPengeluaran').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "kas/savepengeluaran",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modalPengeluaran').modal('hide');
          table.ajax.reload(null, false);
          updateTotal();
          Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Data Pengeluaran berhasil disimpan!', showConfirmButton: false, timer: 1500 });
        } else {
          Swal.fire({ icon: 'error', title: 'Gagal', text: res.message });
        }
      }
    });
  });

  // Submit Pemasukan
  $('#formPemasukan').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "kas/savepemasukan",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modalPemasukan').modal('hide');
          table.ajax.reload(null, false);
          updateTotal();
          Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Data Pemasukan berhasil disimpan!', showConfirmButton: false, timer: 1500 });
        } else {
          Swal.fire({ icon: 'error', title: 'Gagal', text: res.message });
        }
      }
    });
  });

  // Submit Mutasi
  $('#formTransfer').submit(function (e) {
    e.preventDefault();
    // Enable tujuan_tf temporarily to ensure value is sent
    $('#tujuan_tf').css('pointer-events', 'auto'); 
    $.ajax({
      url: base_url + "kas/savetransfer",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        $('#tujuan_tf').css('pointer-events', 'none');
        if (res.status) {
          $('#modalTransfer').modal('hide');
          table.ajax.reload(null, false);
          updateTotal();
          Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Mutasi Dana berhasil diproses!', showConfirmButton: false, timer: 1500 });
        } else {
          Swal.fire({ icon: 'error', title: 'Gagal', text: res.message });
        }
      }
    });
  });
});

function load(){
  var tgl_awal  = $('#tgl_awal').val();
  var tgl_akhir = $('#tgl_akhir').val();
  var mode      = $('#mode_aktif').val();

  table = $('#tabelkas').DataTable({
    "processing": true,
    "ajax": {
      url: base_url + "kas/ajax_list",
      type: "POST",
      data: { tgl_awal: tgl_awal, tgl_akhir: tgl_akhir, mode: mode },
    },
    "columnDefs": [{ targets: -1, orderable: false }],
    "language": { "url": base_url + "assets/datatables/Indonesian.json" },
    "destroy": true 
  });

  updateTotal();
}

function updateTotal() {
  var tgl_awal  = $('#tgl_awal').val();
  var tgl_akhir = $('#tgl_akhir').val();
  var mode      = $('#mode_aktif').val();
  
  $("#total_kas").load(base_url + "kas/total_kas", { tgl_awal: tgl_awal, tgl_akhir: tgl_akhir, mode: mode });
}

function addPengeluaran() {
  $('#formPengeluaran')[0].reset();
  $('#id_jurnal').val('');
  $('#no_faktur_label').val('');
  $('.select2').trigger('change');
  $('#modalPengeluaran .modal-title').text('Form Tambah Pengeluaran');
  $('#modalPengeluaran').modal('show');
}

function addPemasukan() {
  $('#formPemasukan')[0].reset();
  $('#id_jurnal_pm').val('');
  $('#no_faktur_label_pm').val('');
  $('.select2').trigger('change');
  $('#modalPemasukan .modal-title').text('Form Tambah Pemasukan');
  $('#modalPemasukan').modal('show');
}

function addTransfer() {
  $('#formTransfer')[0].reset();
  $('#id_jurnal_tf').val('');
  $('#no_faktur_label_tf').val('');
  $('.select2').trigger('change');
  $('#modalTransfer .modal-title').text('Form Mutasi Dana (Kas <-> Bank)');
  $('#modalTransfer').modal('show');
}

function editkas(id, mode) {
  $.get(base_url + "kas/ajax_edit/" + id, function (res) {
    if (res.status) {
        let primary = res.primary;
        let all = res.all;
        
        // Helper to format numeric strings to ID standard (dots)
        const formatRupiah = (val) => {
            if (val === null || val === undefined) return "0";
            let numeric = Math.round(parseFloat(val)).toString();
            return numeric.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        };

        if (mode == 'Pengeluaran') {
            $('#formPengeluaran')[0].reset();
            $('#id_jurnal').val(primary.id);
            $('#no_faktur_label').val(primary.no_faktur);
            $('#tgl').val(primary.tgl);
            $('#memo').val(primary.memo);
            $('#jumlah').val(formatRupiah(primary.kredit));
            
            let beban = all.find(x => (x.mode == "" || x.mode == null) && x.id != primary.id);
            $('#asal').val(primary.id_akun).trigger('change');
            if(beban) $('#jenis').val(beban.id_akun).trigger('change');
            
            $('#modalPengeluaran .modal-title').html('<i class="fas fa-edit mr-1"></i> Edit Pengeluaran: ' + primary.no_faktur);
            $('#modalPengeluaran').modal('show');

        } else if (mode == 'Pemasukan') {
            $('#formPemasukan')[0].reset();
            $('#id_jurnal_pm').val(primary.id);
            $('#no_faktur_label_pm').val(primary.no_faktur);
            $('#tgl_pm').val(primary.tgl);
            $('#memo_pm').val(primary.memo);
            $('#jumlah_pm').val(formatRupiah(primary.debit));

            let pendapatan = all.find(x => (x.mode == "" || x.mode == null) && x.id != primary.id);
            $('#tujuan_pm').val(primary.id_akun).trigger('change');
            if(pendapatan) $('#jenis_pm').val(pendapatan.id_akun).trigger('change');

            $('#modalPemasukan .modal-title').html('<i class="fas fa-edit mr-1"></i> Edit Pemasukan: ' + primary.no_faktur);
            $('#modalPemasukan').modal('show');

        } else if (mode == 'Transfer') {
            $('#formTransfer')[0].reset();
            $('#id_jurnal_tf').val(primary.id);
            $('#no_faktur_label_tf').val(primary.no_faktur);
            $('#tgl_tf').val(primary.tgl);
            $('#memo_tf').val(primary.memo);
            $('#jumlah_tf').val(formatRupiah(primary.kredit));

            $('#asal_tf').val(primary.id_akun).trigger('change');
            // tujuan_tf terisi otomatis oleh listener
            
            $('#modalTransfer .modal-title').html('<i class="fas fa-edit mr-1"></i> Edit Mutasi: ' + primary.no_faktur);
            $('#modalTransfer').modal('show');
        }
    }
  }, 'json');
}

function reloadTable() {
   table.ajax.reload();
   updateTotal();
}

function deleteKas(id) {
  Swal.fire({
    title: 'Hapus Transaksi?',
    text: "Jurnal terkait akan ikut dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "kas/delete/" + id, function (res) {
         Swal.fire({ icon: 'success', title: 'Dihapus!', text: 'Data berhasil dihapus', showConfirmButton: false, timer: 1500 });
         table.ajax.reload();
         updateTotal();
      }, 'json');
    }
  });
}

// Format Rupiah Input
$(document).on('keyup', '.rupiah', function() {
    let val = $(this).val().replace(/[^0-9]/g, '');
    $(this).val(val.replace(/\B(?=(\d{3})+(?!\d))/g, "."));
});

$(document).on("click","#carikas",function(){
  load();
});
