let table;

$(document).ready(function () {
  table = $('#tabelPelanggan').DataTable({
    responsive: true,
    processing: true,
    ajax: {
      url: base_url + "pelanggan/ajax_list",
      type: "POST"
    },
    "columnDefs": [{
      targets: -1,
      orderable: false,
    }, {
      targets: 5, // kolom Piutang
      orderable: false,
    }]
  });

  $('#formPelanggan').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "pelanggan/ajax_save",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modalPelanggan').modal('hide');
          table.ajax.reload(null, false);

          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: $('#id_pelanggan').val() ? 'Data berhasil diperbarui!' : 'Data berhasil ditambahkan!',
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

  $('#formImportPelanggan').submit(function (e) {
    e.preventDefault();
    let formData = new FormData(this);
    $.ajax({
      url: base_url + "pelanggan/import_excel",
      type: "POST",
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "JSON",
      beforeSend: function() {
        Swal.fire({
          title: 'Memproses...',
          text: 'Harap tunggu sebentar',
          allowOutsideClick: false,
          didOpen: () => { Swal.showLoading(); }
        });
      },
      success: function (res) {
        if (res.status) {
          $('#modalImportPelanggan').modal('hide');
          table.ajax.reload(null, false);
          Swal.fire('Berhasil', res.message, 'success');
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      },
      error: function () {
        Swal.fire('Error', 'Terjadi kesalahan saat meng-impor data', 'error');
      }
    });
  });
});

function addPelanggan() {
  $('#formPelanggan')[0].reset();
  $('#id_pelanggan').val('');
  $('#id_sales').val('');
  $('#id_jenis_pelanggan').val('');
  $('#kota').val('');
  $('#modalPelanggan').modal('show');
}

function importPelanggan() {
  $('#formImportPelanggan')[0].reset();
  $('#modalImportPelanggan').modal('show');
}


function editPelanggan(id) {
  $.get(base_url + "pelanggan/ajax_edit/" + id, function (data) {
    $('#id_pelanggan').val(data.id);
    $('#nama_pelanggan').val(data.nama_pelanggan);
    $('#alamat').val(data.alamat);
    $('#kota').val(data.kota);
    $('#no_telp').val(data.no_telp);
    $('#id_sales').val(data.id_sales).trigger('change');
    $('#id_jenis_pelanggan').val(data.id_jenis_pelanggan).trigger('change');
    $('#modalPelanggan').modal('show');
  }, 'json');
}

function detailPiutang(id, nama) {
  $('#piutangPelangganTitle').text(nama);
  $('#piutangSummaryStrip').hide();
  $('#piutangPelangganBody').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>');
  $('#modalPiutangPelanggan').modal('show');

  $.getJSON(base_url + 'pelanggan/ajax_piutang/' + id, function (res) {
    if (!res.status || res.rows.length === 0) {
      $('#piutangPelangganBody').html(
        '<div class="text-center py-5 text-muted">' +
        '<i class="fas fa-check-circle fa-3x text-success mb-3 d-block"></i>' +
        '<strong>Tidak ada piutang aktif</strong><br>' +
        '<small>Pelanggan ini tidak memiliki tagihan kredit.</small>' +
        '</div>'
      );
      return;
    }

    // Tampilkan summary strip
    $('#stripTotalTagihan').text(res.total_tagihan);
    $('#stripTotalSisa').text(res.total_sisa);
    $('#piutangSummaryStrip').show();

    // Bangun tabel
    var rows = '';
    res.rows.forEach(function(r) {
      rows += '<tr class="' + (r.is_lunas ? 'table-light text-muted' : '') + '">' +
        '<td class="font-weight-bold text-primary">' + r.no_faktur + '</td>' +
        '<td>' + r.tgl + '</td>' +
        '<td>' + r.jatuh_tempo + '</td>' +
        '<td class="text-right">' + r.hutang_total + '</td>' +
        '<td class="text-right text-success">' + r.hutang_dibayar + '</td>' +
        '<td class="text-right font-weight-bold text-danger">' + r.hutang_sisa + '</td>' +
        '<td class="text-center">' + r.status + '</td>' +
        '</tr>';
    });

    $('#piutangPelangganBody').html(
      '<div class="table-responsive">' +
      '<table class="table table-sm table-hover mb-0" style="font-size:.87rem;">' +
      '<thead class="thead-light"><tr>' +
        '<th>No Faktur</th>' +
        '<th>Tgl Transaksi</th>' +
        '<th>Jatuh Tempo</th>' +
        '<th class="text-right">Total Tagihan</th>' +
        '<th class="text-right">Sudah Bayar</th>' +
        '<th class="text-right">Sisa</th>' +
        '<th class="text-center">Status</th>' +
      '</tr></thead>' +
      '<tbody>' + rows + '</tbody>' +
      '</table>' +
      '</div>'
    );
  }).fail(function() {
    $('#piutangPelangganBody').html('<div class="text-center py-5 text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>Gagal memuat data piutang.</div>');
  });
}

function reloadTable() {
   table.ajax.reload();
}

function deletePelanggan(id) {
  Swal.fire({
    title: 'Hapus Data?',
    text: "Data akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "pelanggan/ajax_delete/" + id, function () {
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
