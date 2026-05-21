let table;

$(document).ready(function () {
  table = $('#tabelkategori').DataTable({
    responsive: true,
    processing: true,
    ajax: {
      url: base_url + "kategori/ajax_list",
      type: "POST"
    },
    "columnDefs": [{
      targets: -1,
      orderable: false,
    }]
  });

  $('#formKategori').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + "kategori/ajax_save",
      type: "POST",
      data: $(this).serialize(),
      dataType: "JSON",
      success: function (res) {
        if (res.status) {
          $('#modalKategori').modal('hide');
          table.ajax.reload(null, false);

          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: $('#id_kategori').val() ? 'Data berhasil diperbarui!' : 'Data berhasil ditambahkan!',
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

function addKategori() {
  $('#formKategori')[0].reset();
  $('#id_kategori').val('');
  $('#modalKategori').modal('show');
}



function editKategori(id) {
  $.get(base_url + "kategori/ajax_edit/" + id, function (data) {
    $('#id_kategori').val(data.id);
    $('#nama_kategori').val(data.nama_kategori);
    $('#modalKategori').modal('show');
  }, 'json');
}

function reloadTable() {
   table.ajax.reload();
}

function deleteKategori(id) {
  Swal.fire({
    title: 'Hapus Data?',
    text: "Data akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(base_url + "kategori/ajax_delete/" + id, function () {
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
