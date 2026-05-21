</div> <!-- /.content-wrapper -->

</div> <!-- ./wrapper -->

<!-- Scripts -->
<script src="<?= base_url('assets/adminlte/plugins/jquery/jquery.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/datatables/jquery.dataTables.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/sweetalert2/sweetalert2.all.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/moment/moment.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/daterangepicker/daterangepicker.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js?v=' . time()) ?>"></script>

<script>
  $(function() {
    $('.datepicker').daterangepicker({
      singleDatePicker: true,
      showDropdowns: true,
      autoApply: true,
      locale: {
        format: 'DD/MM/YYYY'
      }
    });
  });
</script>

<script src="<?= base_url('assets/adminlte/plugins/export/dataTables.buttons.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/export/buttons.flash.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/export/jszip.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/export/pdfmake.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/export/vfs_fonts.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/export/buttons.html5.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/export/buttons.print.min.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/select2/js/select2.full.min.js?v=' . time()) ?>"></script>
<!-- ChartJS -->
<script src="<?= base_url('assets/adminlte/plugins/chart.js/Chart.min.js?v=' . time()) ?>"></script>

<script>
  const base_url = "<?= base_url(); ?>";
  <?php if (isset($id_pelanggan)): ?>
  const id_pelanggan = <?= (int)$id_pelanggan ?>;
  <?php else: ?>
  const id_pelanggan = 0;
  <?php endif; ?>

  // Konfigurasi Global DataTables
  if ($.fn.dataTable) {
    $.extend(true, $.fn.dataTable.defaults, {
      dom: "<'row px-3 py-2'<'col-sm-6'B><'col-sm-6 text-right'f>>" +
           "<'row'<'col-sm-12'tr>>" +
           "<'row px-3 py-2'<'col-sm-5'i><'col-sm-7'p>>",
      buttons: [
          { extend: 'copy', className: 'btn btn-info', text: '<i class="fas fa-copy"></i> Salin' },
          { extend: 'csv', className: 'btn btn-success', text: '<i class="fas fa-file-csv"></i> CSV' },
          { extend: 'excel', className: 'btn btn-success', text: '<i class="fas fa-file-excel"></i> Excel' },
          { extend: 'pdf', className: 'btn btn-danger', text: '<i class="fas fa-file-pdf"></i> PDF' },
          { extend: 'print', className: 'btn btn-primary', text: '<i class="fas fa-print"></i> Cetak' }
      ],
      language: {
          url: "<?= base_url('assets/datatables/Indonesian.json?v=' . time()) ?>"
      }
    });
  }
</script>
<?php if ($this->session->flashdata('swal')): ?>
<script>
Swal.fire({
    icon: '<?= $this->session->flashdata("swal")["type"] ?>',
    title: 'Informasi',
    text: '<?= $this->session->flashdata("swal")["text"] ?>',
    showConfirmButton: false,
    timer: 2500
});
</script>
<?php endif ?>

<!-- QZ Tray Integration -->
<script src="<?= base_url('assets/js/qz-tray.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/js/qz-helper.js?v=' . time()) ?>"></script>
<script src="<?= base_url('assets/js/common-print.js?v=' . time()) ?>"></script>

<!-- Sync AJAX Logic -->
<script>
$(document).ready(function() {
  /**
   * Fungsi Sinkronisasi Data
   * @param {boolean} isManual - Jika true, tampilkan loading/alert (SweetAlert)
   */
  function runSyncData(isManual = false) {
    if (isManual) {
      Swal.fire({
        title: 'Sedang Menyinkron...',
        html: 'Harap tunggu, sedang mengirim ke server pusat...<br><i>(Bisa memakan waktu beberapa detik)</i>',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => { Swal.showLoading() }
      });
    }

    $.ajax({
      url: base_url + 'sync/run',
      type: 'GET',
      dataType: 'json',
      success: function(res) {
        if (isManual) {
          if (res.status) {
            Swal.fire('Berhasil!', res.message, 'success');
          } else {
            Swal.fire('Perhatian!', res.message, 'warning');
          }
        } else {
          // Silent log to console for background sync
          if (res.status && res.count > 0) {
            console.log('Background Sync: ' + res.message);
          }
        }
      },
      error: function() {
        if (isManual) {
          Swal.fire('Koneksi Gagal!', 'Tidak dapat memproses sinkronisasi. Cek kembali setting Mode Aplikasi, URL, dan API Key Anda di Pengaturan.', 'error');
        }
      }
    });
  }

  // Tombol Manual Sync
  $('#btn-sync-data').on('click', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'Mulai Sinkronisasi?',
      text: "Data (Transaksi & Master) yang belum sinkron akan dikirim ke Server Pusat.",
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#28a745',
      cancelButtonColor: '#dc3545',
      confirmButtonText: '<i class="fas fa-sync fa-spin"></i> Mulai Sinkron',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        runSyncData(true);
      }
    });
  });

  // Background Sync Otomatis setiap 5 menit (300000 ms)
  setInterval(function() {
    console.log('Memulai Sinkronisasi Otomatis Latar Belakang...');
    runSyncData(false);
  }, 300000); 

});
</script>

<!-- Load custom JS per modul -->
<?php if (isset($js)) echo '<script src="' . base_url("assets/js/$js?v=" . time()) . '"></script>'; ?>
</body>
</html>
