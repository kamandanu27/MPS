let table;

$(document).ready(function () {
  table = $('#tabelSatuan').DataTable({
    responsive: true,
    processing: true,
    ajax: { 
      url: base_url + "satuan/ajax_list",
      type: "POST"
    },
    "columnDefs": [{
      targets: -1,
      orderable: false,
    }]
  });

  $('#formsatuan').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "satuan/ajax_save",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modalsatuan').modal('hide');
          table.ajax.reload(null, false);

          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: $('#id_satuan').val() ? 'Data berhasil diperbarui!' : 'Data berhasil ditambahkan!',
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

function addSatuan() {
  $('#formsatuan')[0].reset();
  $('#id_satuan').val('');
  $('#modalsatuan').modal('show');
}



function editsatuan(id) {
  $.get(base_url + "satuan/ajax_edit/" + id, function (data) {
    $('#id_satuan').val(data.id);
    $('#nama_satuan').val(data.nama_satuan);
    $('#modalsatuan').modal('show');
  }, 'json');
}

function reloadTable() {
   table.ajax.reload();
}

function deletesatuan(id) {
  Swal.fire({
    title: 'Hapus Data?',
    text: "Data akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "satuan/ajax_delete/" + id, function () {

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
