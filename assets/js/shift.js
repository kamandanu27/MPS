/**
 * shift.js
 * Manajemen Shift Kasir
 */

'use strict';

let tabelShift;

$(document).ready(function () {
  loadTable();
  cekShiftAktif();

  // Format rupiah untuk input modal
  $(document).on('keyup', '.rupiah', function () {
    let val = $(this).val().replace(/[^0-9]/g, '');
    val = val.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    $(this).val(val);
  });

  // Submit Buka Shift
  $('#formBukaShift').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + 'shift/buka_shift',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'JSON',
      success: function (res) {
        if (res.status) {
          $('#modalBukaShift').modal('hide');
          Swal.fire({ icon: 'success', title: 'Shift Dibuka!', text: 'Selamat bekerja!', timer: 2000, showConfirmButton: false });
          loadTable();
          cekShiftAktif();
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      }
    });
  });

  // Submit Tutup Shift
  $('#formTutupShift').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: base_url + 'shift/tutup_shift',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'JSON',
      success: function (res) {
        if (res.status) {
          $('#modalTutupShift').modal('hide');
          let warna    = parseFloat(res.selisih_raw) >= 0 ? 'text-success' : 'text-danger';
          let status   = parseFloat(res.selisih_raw) >= 0 ? '✅ Lebih' : '❌ Kurang';
          $('#isiLaporanShift').html(`
            <table class="table table-bordered mb-0">
              <tr><td>Modal Awal</td><td class="text-right font-weight-bold">Rp ${res.modal_awal}</td></tr>
              <tr><td>Total Penjualan</td><td class="text-right text-success font-weight-bold">Rp ${res.total_jual}</td></tr>
              <tr><td>Total Pengeluaran</td><td class="text-right text-danger font-weight-bold">Rp ${res.total_keluar}</td></tr>
              <tr class="bg-light"><td><strong>Ekspektasi Kas</strong></td><td class="text-right font-weight-bold">Rp ${res.ekspektasi}</td></tr>
              <tr><td>Uang Fisik di Laci</td><td class="text-right font-weight-bold">Rp ${res.uang_fisik}</td></tr>
              <tr class="${warna}"><td><strong>Selisih (${status})</strong></td><td class="text-right font-weight-bold">Rp ${res.selisih}</td></tr>
            </table>
          `);
          $('#modalLaporanShift').modal('show');
          loadTable();
          cekShiftAktif();
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      }
    });
  });
});

function loadTable() {
  let tgl_awal  = $('#tgl_awal').val();
  let tgl_akhir = $('#tgl_akhir').val();

  if ($.fn.DataTable.isDataTable('#tabelShift')) {
    tabelShift.destroy();
  }

  tabelShift = $('#tabelShift').DataTable({
    processing: true,
    ajax: {
      url: base_url + 'shift/ajax_list',
      type: 'POST',
      data: { tgl_awal: tgl_awal, tgl_akhir: tgl_akhir }
    },
    columnDefs: [{ targets: -1, orderable: false }],
    language: { url: base_url + 'assets/datatables/Indonesian.json' },
    destroy: true
  });
}

function cekShiftAktif() {
  $.getJSON(base_url + 'shift/cek_shift_aktif', function (res) {
    let html = '';
    if (res.ada) {
      let shift = res.shift;
      html = `
        <div class="alert alert-success border-0 shadow-sm">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <strong><i class="fas fa-circle text-success mr-1"></i> Shift Aktif</strong><br>
              <small>Dibuka: <strong>${shift.jam_buka}</strong> | Modal: <strong>Rp ${parseInt(shift.modal_awal).toLocaleString('id-ID')}</strong></small>
            </div>
            <button class="btn btn-danger btn-sm shadow-sm" onclick="$('#formTutupShift')[0].reset(); $('#modalTutupShift').modal('show');">
              <i class="fas fa-door-closed mr-1"></i> Tutup Shift
            </button>
          </div>
        </div>`;
      $('#btn_tutup_shift_static').removeClass('d-none');
      $('#btn_buka_shift_static').addClass('d-none');
    } else {
      html = '<div class="alert alert-secondary border-0 shadow-sm"><i class="fas fa-moon mr-1"></i> Tidak ada shift aktif.</div>';
      $('#btn_buka_shift_static').removeClass('d-none');
      $('#btn_tutup_shift_static').addClass('d-none');
    }
    $('#status_shift').html(html);
  });
}
