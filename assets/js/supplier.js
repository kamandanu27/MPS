let table;

$(document).ready(function () {
  table = $('#tabelSupplier').DataTable({
    responsive: true,
    processing: true,
    ajax: {
      url: base_url + "supplier/ajax_list",
      type: "POST"
    },
    "columnDefs": [{
      targets: [0, -1, -2],
      orderable: false,
    }]
  });

  $('#formSupplier').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "supplier/ajax_save",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modalSupplier').modal('hide');
          table.ajax.reload(null, false);

          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: $('#id_supplier').val() ? 'Data berhasil diperbarui!' : 'Data berhasil ditambahkan!',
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

  // Delegated click handler for detailHutang balance check
  $('#tabelSupplier').on('click', '.btn-detail-hutang', function() {
      const id = $(this).data('id');
      const nama = $(this).data('nama');
      detailHutang(id, nama);
  });
});

function addSupplier() {
  $('#formSupplier')[0].reset();
  $('#id_supplier').val('');
  $('#modalSupplier').modal('show');
}

function importSupplier() {
  $('#formImportSupplier')[0].reset();
  $('#modalImportSupplier').modal('show');
}

$(document).ready(function() {
  $('#formImportSupplier').submit(function (e) {
    e.preventDefault();
    let formData = new FormData(this);
    $('#btnImportSupplierSubmit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');
    $.ajax({
      url: base_url + "supplier/import_excel",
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
        $('#btnImportSupplierSubmit').prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> Impor Sekarang');
        if (res.status) {
          $('#modalImportSupplier').modal('hide');
          table.ajax.reload(null, false);
          Swal.fire('Berhasil', res.message, 'success');
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      },
      error: function () {
        $('#btnImportSupplierSubmit').prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> Impor Sekarang');
        Swal.fire('Error', 'Terjadi kesalahan saat meng-impor data', 'error');
      }
    });
  });
});

function detailHutang(id, nama) {
    $('#nama_supplier_detail').text(nama);
    $('#list_hutang_supplier').html('<tr><td colspan="7" class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-muted"></i></td></tr>');
    $('#modalDetailHutang').modal('show');

    $.ajax({
        url: base_url + "supplier/ajax_hutang/" + id,
        type: "GET",
        dataType: "JSON",
        success: function(res) {
            if(res.status) {
                let html = '';
                if(res.rows.length === 0) {
                    html = '<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada riwayat hutang kredit</td></tr>';
                } else {
                    res.rows.forEach(row => {
                        html += `
                            <tr>
                                <td class="font-weight-bold ml-2">${row.no_faktur}</td>
                                <td>${row.tgl}</td>
                                <td>${row.jatuh_tempo}</td>
                                <td class="text-right font-weight-bold">${row.hutang_total}</td>
                                <td class="text-right text-success font-weight-bold">${row.hutang_dibayar}</td>
                                <td class="text-right text-danger font-weight-bold" style="font-size:1rem;">${row.hutang_sisa}</td>
                                <td class="text-center">${row.status}</td>
                            </tr>
                        `;
                    });
                }
                $('#list_hutang_supplier').html(html);
                $('#total_tagihan_detail').text(res.total_tagihan);
                $('#total_sisa_detail').text(res.total_sisa);
            }
        },
        error: function() {
            Swal.fire('Error', 'Gagal memuat detail hutang', 'error');
        }
    });
}

function editSupplier(id) {
  $.get(base_url + "supplier/ajax_edit/" + id, function (data) {
    $('#id_supplier').val(data.id);
    $('#nama_supplier').val(data.nama_supplier);
    $('#alamat').val(data.alamat);
    $('#no_telp').val(data.no_telp);
    $('#modalSupplier').modal('show');
  }, 'json');
}

function reloadTable() {
   table.ajax.reload();
}

function deleteSupplier(id) {
  Swal.fire({
    title: 'Hapus Data?',
    text: "Data akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "supplier/ajax_delete/" + id, function () {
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
