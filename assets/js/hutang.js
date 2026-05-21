var table;

$(document).ready(function() {
    // Initialize DataTable with Server-side processing
    table = $('#tabelHutang').DataTable({
        "processing": true,
        "serverSide": true,
        "responsive": true,
        "order": [],
        "ajax": {
            "url": base_url + "hutang/ajax_list",
            "type": "POST",
            "data": function(d) {
                d.filter = $('.btn-filter.active').data('filter');
            }
        },
        "columnDefs": [
            { "targets": [0, -1], "orderable": false },
        ],
        "language": {
            "url": base_url + "assets/datatables/Indonesian.json"
        }
    });

    // Handle Filter Buttons
    $('.btn-filter').click(function() {
        $('.btn-filter').removeClass('active btn-primary').addClass('btn-outline-primary');
        $(this).addClass('active btn-primary').removeClass('btn-outline-primary');
        table.ajax.reload();
    });
});

function reloadTable() {
    table.ajax.reload(null, false);
}

function bayarHutang(id, no_faktur, supplier, sisa) {
    var today = new Date().toISOString().split('T')[0];
    
    Swal.fire({
        title: 'Pembayaran Hutang',
        html: `
            <div class="text-left border-bottom pb-3 mb-4">
                <div class="row mb-1">
                    <div class="col-4 text-muted small py-1">No. Faktur:</div>
                    <div class="col-8 font-weight-bold py-1" style="color: #475569;">${no_faktur}</div>
                </div>
                <div class="row mb-1">
                    <div class="col-4 text-muted small py-1">Nama Supplier:</div>
                    <div class="col-8 font-weight-bold py-1" style="color: #475569;">${supplier}</div>
                </div>
                <div class="row">
                    <div class="col-4 text-muted small py-1">Sisa Tagihan:</div>
                    <div class="col-8 py-1"><span class="badge badge-danger px-2 py-1" style="font-size: 1rem;">Rp ${formatRupiah(sisa.toString())}</span></div>
                </div>
            </div>
            <form id="formBayarHutang">
                <input type="hidden" name="id_pembelian" value="${id}">
                <div class="form-group mb-3 text-left">
                    <label class="font-weight-bold small text-muted mb-1 ml-1" style="letter-spacing: 0.02em;">TANGGAL PEMBAYARAN</label>
                    <input type="text" name="tgl" class="form-control datepicker form-pay-input shadow-sm" style="background-color: #fbfcfe;" value="${new Date().toLocaleDateString('id-ID').replace(/\./g, '/')}" required>
                </div>
                <div class="form-group mb-3 text-left">
                    <label class="font-weight-bold small text-muted mb-1 ml-1" style="letter-spacing: 0.02em;">METODE PEMBAYARAN</label>
                    <select name="metode" class="form-control form-pay-input shadow-sm" style="background-color: #fbfcfe; cursor: pointer;" required>
                        <option value="Transfer">Transfer (Potong Bank)</option>
                        <option value="Tunai">Tunai (Potong Kas)</option>
                    </select>
                </div>
                <div class="form-group mb-2 text-left">
                    <label class="font-weight-bold small text-muted mb-1 ml-1" style="letter-spacing: 0.02em;">NOMINAL BAYAR (RP)</label>
                    <input type="text" name="bayar" id="inputBayar" class="form-control form-pay-input font-weight-bold text-success shadow-sm" style="font-size: 1.4rem; padding: 12px 18px; border: 2px solid #3b82f6;" placeholder="0" required autofocus>
                </div>
                <div class="text-center mt-1">
                    <small class="text-muted italic">* Pastikan nominal sudah sesuai dengan bukti bayar</small>
                </div>
            </form>
            <style>
                .form-pay-input { border-radius: 12px; height: auto; border: 1px solid #e2e8f0; transition: all 0.2s; }
                .form-pay-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); background: #fff !important; }
                .swal2-popup { border-radius: 24px !important; }
                .swal2-title { font-size: 1.25rem !important; color: #0f172a !important; padding-top: 1rem !important; }
            </style>
        `,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check-circle mr-1"></i> Proses Bayar',
        confirmButtonColor: '#10b981',
        cancelButtonText: 'Batal',
        cancelButtonColor: '#ef4444',
        width: '440px',
        padding: '2rem',
        didOpen: () => {
            $('.datepicker').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                autoApply: true,
                locale: {
                    format: 'DD/MM/YYYY'
                }
            });

            const input = document.getElementById('inputBayar');
            input.addEventListener('keyup', function(e) {
                input.value = formatRupiah(this.value);
            });
        },
        preConfirm: () => {
            const tgl = Swal.getPopup().querySelector('[name="tgl"]').value;
            const bayar = Swal.getPopup().querySelector('[name="bayar"]').value;
            if (!tgl || !bayar || bayar === '0') {
                Swal.showValidationMessage(`Harap isi semua data dengan benar`);
            }
            return {
                id_pembelian: id,
                tgl: tgl,
                bayar: bayar,
                metode: Swal.getPopup().querySelector('[name="metode"]').value
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Sedang Memproses...',
                html: '<div class="py-3">Menyimpan jurnal akuntansi & riwayat pembayaran...</div>',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                url: base_url + "hutang/proses_bayar",
                type: "POST",
                data: result.value,
                dataType: "JSON",
                success: function(res) {
                    if (res.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Pembayaran Berhasil!',
                            text: res.message,
                            timer: 2500,
                            showConfirmButton: false,
                            buttonsStyling: false
                        }).then(() => {
                            location.reload(); 
                        });
                    } else {
                        Swal.fire('Gagal!', res.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Terjadi kesalahan sistem akuntansi. Silakan hubungi admin.', 'error');
                }
            });
        }
    });
}

function showHistory(id, no_faktur) {
    Swal.fire({
        title: 'Riwayat Pembayaran',
        html: `
            <div class="mb-4 d-flex justify-content-between align-items-center border-bottom pb-3">
                <span class="text-muted small">No. Faktur Pembelian:</span>
                <span class="badge badge-primary px-3 py-2" style="font-size: 0.9rem;">${no_faktur}</span>
            </div>
            <div id="historyBody" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
        `,
        showConfirmButton: false,
        showCloseButton: true,
        width: '520px',
        padding: '1.5rem',
        didOpen: () => {
            $.getJSON(base_url + 'hutang/ajax_history/' + id, function(res) {
                if (res.history.length === 0) {
                    $('#historyBody').html(`
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-light mb-3"></i>
                            <div class="text-muted">Belum ada riwayat pembayaran untuk faktur ini.</div>
                        </div>
                    `);
                    return;
                }

                let html = `
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover text-left">
                        <thead class="sticky-top bg-white border-bottom">
                            <tr class="text-muted small text-uppercase">
                                <th class="border-0">Tanggal</th>
                                <th class="border-0">Metode</th>
                                <th class="border-0 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                res.history.forEach(h => {
                    html += `
                        <tr>
                            <td class="align-middle">${h.tgl}</td>
                            <td class="align-middle"><span class="badge badge-light border text-dark px-2">${h.metode}</span></td>
                            <td class="align-middle text-right font-weight-bold text-success" style="font-size: 1rem;">Rp ${h.bayar}</td>
                        </tr>
                    `;
                });

                html += '</tbody></table></div>';
                $('#historyBody').html(html);
            });
        }
    });
}

function formatRupiah(angka, prefix) {
    var number_string = angka.replace(/[^,\d]/g, '').toString(),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
}
