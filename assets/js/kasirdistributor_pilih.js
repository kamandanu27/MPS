$(function () {
  // Utility for URL
  const getBaseUrl = () => {
    let url = typeof base_url !== 'undefined' ? base_url : '';
    if (url && !url.endsWith('/')) url += '/';
    return url;
  };

  // Search filter
  $('#searchPelanggan').on('keyup', function () {
    const val = $(this).val().toLowerCase();
    $('#tabelPelanggan tbody tr').filter(function () {
      $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
    });
  });

  // Pilih pelanggan
  $(document).on('click', '.btn-pilih-pelanggan', function (e) {
    e.preventDefault();
    const $btn = $(this);
    const id = $btn.data('id');
    const nama = $btn.data('nama');
    const url = getBaseUrl() + 'kasirdistributor/cek_piutang/' + id;

    // Show loading
    $('#loadingOverlay').css('display', 'flex').hide().fadeIn(200);

    $.ajax({
      url: url,
      type: 'GET',
      dataType: 'JSON',
      success: function (res) {
        if (res.ada_jatuh_tempo) {
          $('#namaPelangganPeringatan').text(nama);
          let html = '';
          $.each(res.data, function (i, row) {
            html += '<tr class="text-center">' +
              '<td><strong>' + row.no_faktur + '</strong></td>' +
              '<td>' + row.tgl_faktur + '</td>' +
              '<td>' + row.tgl_jatuh_tempo + '</td>' +
              '<td><span class="badge badge-danger px-2">' + row.hari_terlambat + ' hari</span></td>' +
              '<td class="text-right text-danger font-weight-bold">' + row.hutang_sisa + '</td>' +
              '<td>' + (row.nama_sales || '-') + '</td>' +
              '</tr>';
          });
          $('#bodyJatuhTempo').html(html);

          // Render UI based on block status
          const $alert = $('#alertTindakan');
          const $icon = $('#iconTindakan');
          const $teks = $('#teksTindakan');
          const $btnLanjut = $('#btnLanjutkanTransaksi');

          if (res.is_blocked) {
            $alert.css({'background-color': '#fff2f2', 'border-color': '#ffcdd2'});
            $icon.removeClass('text-warning').addClass('text-danger');
            $teks.html('<strong>Transaksi Dilarang:</strong> Konsumen ini memiliki tagihan yang melewati batas <strong>maksimal toleransi (' + res.maks_jatuh_tempo + ' hari)</strong>. Pembelian distributor ditangguhkan hingga tagihan sebelumnya dilunasi.');
            $btnLanjut.hide();
          } else {
            $alert.css({'background-color': '#fff9f0', 'border-color': '#ffe6ba'});
            $icon.removeClass('text-danger').addClass('text-warning');
            $teks.html('<strong>Tindakan diperlukan:</strong> Konsumen ini memiliki tagihan yang melewati batas jatuh tempo reguler (' + res.jatuh_tempo + ' hari). Anda diizinkan untuk melanjutkan, tetapi mohon segera hubungi <strong>Sales/Marketing</strong> terkait.');
            $btnLanjut.show().data('id', id);
          }

          $('#modalJatuhTempo').modal('show');
        } else {
          window.location.href = getBaseUrl() + 'kasirdistributor/add/' + id;
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error:", status, error);
        console.log("XHR Response:", xhr.responseText);
        Swal.fire({
          icon: 'error',
          title: 'Gagal Memeriksa Data',
          text: 'Terjadi kesalahan sistem saat menghubungi server. Silakan coba lagi.'
        });
      },
      complete: function () {
        $('#loadingOverlay').fadeOut(200);
      }
    });
  });

  // Proceed with transaction if allowed
  $(document).on('click', '#btnLanjutkanTransaksi', function () {
    const id = $(this).data('id');
    if (id) {
      window.location.href = getBaseUrl() + 'kasirdistributor/add/' + id;
    }
  });
});
