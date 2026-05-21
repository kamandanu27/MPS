var table;
$(document).ready(function() {
    table = $('#tabelPiutang').DataTable({
        "processing": true,
        "serverSide": true,
        "pageLength": 25,
        "order": [[3, "desc"]],
        "ajax": {
            "url": base_url + "piutang/ajax_list",
            "type": "POST",
            "data": function (d) {
                d.status = $('#filterStatus').val();
                d.pelanggan = $('#filterPelanggan').val();
            }
        },
        "columnDefs": [
            { "targets": [0, 8, 9, 10], "orderable": false },
            { "targets": [5, 6, 7, 10], "className": "text-right" }
        ],
        "language": {
            "url": base_url + "assets/datatables/Indonesian.json"
        },
        "dom": "<'row'<'col-sm-6'l><'col-sm-6'f>>t<'row'<'col-sm-5'i><'col-sm-7'p>>"
    });

    $('#filterStatus, #filterPelanggan').on('change', function() {
        table.ajax.reload();
    });
});

function reload_table() {
    table.ajax.reload(null, false);
}

function showDetailPiutang(id) {
    $('#modalBody').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>');
    $('#modalBayarPiutang').modal('show');

    $.getJSON(base_url + "piutang/get_detail/" + id, function(res) {
        if (!res.status) {
            $('#modalBody').html('<div class="text-center py-5 text-danger">Data tidak ditemukan</div>');
            return;
        }

        $('#modalFakturTitle').text('#' + res.no_faktur);

        var statusBadge = res.hutang_sisa_raw == 0
            ? '<span style="background:rgba(16,185,129,.25);padding:4px 12px;border-radius:20px;font-size:.8rem;color:#10b981;">Lunas</span>'
            : (parseFloat(res.persen_bayar) > 0
                ? '<span style="background:rgba(245,158,11,.25);padding:4px 12px;border-radius:20px;font-size:.8rem;color:#f59e0b;">Bayar Sebagian</span>'
                : '<span style="background:rgba(239,68,68,.25);padding:4px 12px;border-radius:20px;font-size:.8rem;color:#ef4444;">Belum Bayar</span>');
        $('#modalStatusBadge').html(statusBadge);

        var historyRows = '';
        if (res.history.length === 0) {
            historyRows = '<tr><td colspan="2" class="text-center text-muted py-3"><i class="fas fa-inbox mr-1"></i>Belum ada riwayat pembayaran</td></tr>';
        } else {
            res.history.forEach(function(h) {
                historyRows += '<tr><td>' + h.tgl + '</td><td>' + (h.metode || '-') + '</td><td class="text-right font-weight-bold text-success">Rp ' + h.bayar + '</td></tr>';
            });
        }

        var today = new Date().toISOString().split('T')[0];

        $('#modalBody').html(`
            <div class="row no-gutters">
                <div class="col-md-6" style="padding: 24px; border-right: 1px solid #f3f4f6;">
                    <h6 class="font-weight-bold mb-3 text-dark"><i class="fas fa-info-circle mr-2 text-primary"></i>Informasi Piutang</h6>
                    <div class="info-row"><span class="info-label">Pelanggan</span><span class="info-value">${res.nama_pelanggan}</span></div>
                    <div class="info-row"><span class="info-label">No Telepon</span><span class="info-value">${res.no_telp || '-'}</span></div>
                    <div class="info-row"><span class="info-label">Tanggal Transaksi</span><span class="info-value">${res.tgl}</span></div>
                    <div class="info-row"><span class="info-label">Jatuh Tempo</span><span class="info-value">${res.tgl_jatuh_tempo}</span></div>

                    <div style="height:1px;background:#f3f4f6;margin:16px 0;"></div>
                    <div class="info-row"><span class="info-label">Total Piutang</span><span class="info-value">Rp ${res.hutang_total}</span></div>
                    <div class="info-row"><span class="info-label">Sudah Dibayar</span><span class="info-value text-success">Rp ${res.hutang_dibayar}</span></div>

                    <div class="progress-piutang mt-2 mb-1">
                        <div class="progress-bar" style="width:${res.persen_bayar}%"></div>
                    </div>
                    <small class="text-muted">${res.persen_bayar}% terbayar</small>

                    <div class="summary-box danger mt-3">
                        <div class="text-muted" style="font-size:.78rem;">SISA PIUTANG</div>
                        <div class="font-weight-bold text-danger" style="font-size:1.5rem;">Rp ${res.hutang_sisa}</div>
                    </div>

                    ${res.hutang_sisa_raw > 0 ? `
                    <div style="height:1px;background:#f3f4f6;margin:20px 0;"></div>
                    <h6 class="font-weight-bold mb-3 text-dark"><i class="fas fa-money-bill-wave mr-2 text-success"></i>Input Pembayaran</h6>
                    <form id="formBayarPiutang">
                        <input type="hidden" name="id_penjualan" value="${res.id}">
                        <div class="form-group mb-3">
                            <label class="text-muted" style="font-size:.82rem;">Tanggal Pembayaran</label>
                            <input type="date" name="tgl" class="form-control form-bayar-input" value="${today}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="text-muted" style="font-size:.82rem;">Metode Pembayaran</label>
                            <select name="metode" class="form-control form-bayar-input" required>
                                <option value="Tunai">Tunai (Masuk Kas)</option>
                                <option value="Transfer">Transfer (Masuk Bank)</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label class="text-muted" style="font-size:.82rem;">Jumlah Pembayaran</label>
                            <input type="text" name="bayar" id="inputBayar" class="form-control form-bayar-input" placeholder="Masukkan nominal..." required autocomplete="off">
                            <small class="text-muted">Maksimal: Rp ${res.hutang_sisa}</small>
                        </div>
                        <button type="submit" class="btn btn-success btn-block mt-2" style="border-radius:10px; padding:12px; font-weight:600;" id="btnSimpanBayar">
                            <i class="fas fa-save mr-2"></i> Simpan Pembayaran
                        </button>
                    </form>` : `
                    <div class="summary-box mt-3">
                        <div class="text-center text-success font-weight-bold"><i class="fas fa-check-circle fa-2x d-block mb-2"></i>Piutang ini telah LUNAS</div>
                    </div>`}
                </div>
                <div class="col-md-6" style="padding: 24px; background: #fafafa;">
                    <h6 class="font-weight-bold mb-3 text-dark"><i class="fas fa-history mr-2 text-primary"></i>Riwayat Pembayaran</h6>
                    <div class="table-responsive">
                        <table class="table table-sm" style="font-size:.85rem;">
                            <thead><tr>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th class="text-right">Jumlah</th>
                            </tr></thead>
                            <tbody>${historyRows}</tbody>
                        </table>
                    </div>
                </div>
            </div>
        `);

        // Format currency input
        $(document).off('input', '#inputBayar').on('input', '#inputBayar', function() {
            var val = $(this).val().replace(/\D/g,'');
            $(this).val(val ? parseInt(val).toLocaleString('id-ID') : '');
        });

        // Submit payment
        $(document).off('submit', '#formBayarPiutang').on('submit', '#formBayarPiutang', function(e) {
            e.preventDefault();
            $('#btnSimpanBayar').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...');

            $.ajax({
                url: base_url + "piutang/proses_bayar",
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'JSON',
                success: function(res) {
                    if (res.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: res.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => { location.reload(); });
                    } else {
                        Swal.fire('Gagal', res.message, 'error');
                        $('#btnSimpanBayar').prop('disabled', false).html('<i class="fas fa-save mr-2"></i> Simpan Pembayaran');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Gagal menghubungi server', 'error');
                    $('#btnSimpanBayar').prop('disabled', false).html('<i class="fas fa-save mr-2"></i> Simpan Pembayaran');
                }
            });
        });
    });
}
