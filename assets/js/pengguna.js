let table;

$(document).ready(function () {
  table = $('#tabelPengguna').DataTable({
    responsive: true,
    processing: true,
    ajax: {
      url: base_url + "pengguna/ajax_list",
      type: "POST"
    },
    "columnDefs": [{
      targets: -1,
      orderable: false,
    }]
  });

  $('#formPengguna').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "pengguna/ajax_save",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modalPengguna').modal('hide');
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

function addPengguna() {
  $('#formPengguna')[0].reset();
  $('#id').val('');
  $('#modalPengguna').modal('show');
}



function editPengguna(id) {
  $.get(base_url + "pengguna/ajax_edit/" + id, function (data) {
    $('#id').val(data.id);
    $('#nama').val(data.nama);
    $('#username').val(data.username);
    $('#formPengguna select[name="role"]').val(data.role).trigger('change'); // isi select
    $('#formPengguna select[name="status"]').val(data.status).trigger('change'); // isi select
    $('#modalPengguna').modal('show');
  }, 'json');
}

function reloadTable() {
   table.ajax.reload();
}

function deletepengguna(id) {
  Swal.fire({
    title: 'Hapus Data?',
    text: "Data akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "pengguna/ajax_delete/" + id, function () {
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
