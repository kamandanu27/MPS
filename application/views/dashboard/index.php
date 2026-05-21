<?php
$data['title'] = 'Dashboard';
$data['js'] = 'dashboard.js';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
    <section class="content-header"
        style="padding: 10px 30px; background: #a7c9f9; z-index: 999999; font-size: 16px;">
        <div class="container-fluid">
            <div class="row mb-2">
                <div id="header-toko">
                    <b><?= $pengaturan->nama_toko ?></b>
                    <br><small><?= $pengaturan->alamat ?></small>
                </div>
            </div>
        </div>
    </section>


    <section class="content" style="padding: 10px 30px 0px 20px;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-12">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h4><?= $total_barang ?></h4>
                            <p>Total Barang</p>
                        </div>
                        <div class="icon">
                            <i class="fa fa-shopping-bag"></i>
                        </div>
                        <a href="#" class="small-box-footer"></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-12">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h4><?= $total_pelanggan ?></h4>

                            <p>Total Pelanggan</p>
                        </div>
                        <div class="icon">
                            <i class="fa fa-user-plus"></i>
                        </div>
                        <a href="#" class="small-box-footer"></a>
                    </div>
                </div>
                <!-- ./col -->
                 <?php if ($this->session->userdata('role') !== 'kasir'): ?>
                <div class="col-lg-3 col-12">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h4>Rp. <?= rupiah($total_pembelian['total']) ?></h4>

                            <p>Pembelian Bulan Ini</p>
                        </div>
                        <div class="icon">
                            <i class="fa fa-shopping-cart"></i>
                        </div>
                        <a href="#" class="small-box-footer"></a>
                    </div>
                </div>
                <?php endif; ?>
                <!-- ./col -->
                <?php if ($this->session->userdata('role') !== 'kasir'): ?>
                <div class="col-lg-3 col-12">
                    <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h4>Rp. <?= rupiah($total_penjualan['total']) ?></h4>

                            <p>Omset Bulan Ini</p>
                        </div>
                        <div class="icon">
                            <i class="fa fa-chart-bar"></i>
                        </div>
                        <a href="#" class="small-box-footer"></a>
                    </div>
                </div>
                <?php endif; ?>
                <!-- ./col -->
            </div>
        </div>
    </section>

    <section class="content" style="padding: 0px 30px 0px 20px;">
        <div class="container-fluid">
            <div class="row">
                <?php if ($this->session->userdata('role') !== 'kasir'): ?>
                <div class="col-lg-8 col-12">
                    <div class="card" style="padding: 10px;">
                        <div class="card-header">
                            <h3 class="card-title">Grafik Omset</h3>
                            <div class="card-tools">
                                <form action="<?= site_url('dashboard') ?>" method="get" class="form-inline">
                                    <div class="form-group mr-2">
                                        <select name="bulan" class="form-control form-control-sm">
                                            <option value="">Semua Bulan</option>
                                            <?php
                                            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sept', 'Okt', 'Nov', 'Des'];
                                            for ($i = 1; $i <= 12; $i++) {
                                                $selected = ($this->input->get('bulan') == $i) ? 'selected' : '';
                                                echo '<option value="' . $i . '" ' . $selected . '>' . $months[$i - 1] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group mr-2">
                                        <select name="tahun" class="form-control form-control-sm">
                                            <?php
                                            $year_now = date('Y');
                                            for ($i = $year_now; $i >= $year_now - 5; $i--) {
                                                $selected = ($this->input->get('tahun') == $i || (!$this->input->get('tahun') && $i == $year_now)) ? 'selected' : '';
                                                echo '<option value="' . $i . '" ' . $selected . '>' . $i . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
                                </form>
                            </div>
                        </div>
                        <div class="chart">
                            <canvas id="myChart" style="min-height: 350px; height: 350px; max-height: 350px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <!-- ./col -->
                <div class="col-lg-4 col-12">
                    <div class="card card-danger">
                        <div class="card-header">
                            <h3 class="card-title">Barang Stok Limit</h3>
                        </div>
                        <div class="card-body" id="div_limit">
                        </div>
                    </div>

                    <!-- Card Jatuh Tempo -->
                    <div class="card card-warning shadow-sm">
                        <div class="card-header border-0">
                            <h3 class="card-title font-weight-bold text-dark"><i class="fas fa-exclamation-triangle mr-2"></i> Tagihan Jatuh Tempo</h3>
                        </div>
                        <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                            <?php if (empty($overdue_piutang)): ?>
                                <div class="text-center p-4">
                                    <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                                    <p class="text-muted">Tidak ada tagihan jatuh tempo saat ini.</p>
                                </div>
                            <?php else: ?>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($overdue_piutang as $row): 
                                        $pesan = "Halo *" . $row->nama_pelanggan . "*,\n\nKami mengingatkan tagihan *#" . $row->no_faktur . "* sebesar *Rp " . rupiah($row->hutang_sisa) . "* telah melewati jatuh tempo pada " . date('d/m/Y', strtotime($row->tgl_jatuh_tempo)) . " (" . $row->terlambat . " hari).\n\nMohon segera melakukan pembayaran. Terima kasih.";
                                        $wa_link = "https://wa.me/" . preg_replace('/[^0-9]/', '', $row->no_telp) . "?text=" . urlencode($pesan);
                                    ?>
                                        <li class="list-group-item border-bottom p-3">
                                            <div class="d-flex justify-content-between align-items-start mb-1">
                                                <h6 class="font-weight-bold mb-0"><?= $row->nama_pelanggan ?></h6>
                                                <span class="badge badge-danger"><?= $row->terlambat ?> Hari</span>
                                            </div>
                                            <div class="text-sm text-muted mb-2">
                                                No: <strong><?= $row->no_faktur ?></strong><br>
                                                Jatuh Tempo: <?= date('d/m/Y', strtotime($row->tgl_jatuh_tempo)) ?><br>
                                                Sisa Tagihan: <span class="text-danger font-weight-bold">Rp <?= rupiah($row->hutang_sisa) ?></span>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-history mr-1"></i> <span id="last-reminder-<?= $row->id ?>"><?= $row->last_reminder ? date('d/m/Y H:i', strtotime($row->last_reminder)) : 'Belum diingatkan' ?></span>
                                                </small>
                                                <a href="<?= $wa_link ?>" target="_blank" onclick="sendReminder(<?= $row->id ?>)" class="btn btn-success btn-xs px-2">
                                                    <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                                                </a>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
function sendReminder(id) {
    $.ajax({
        url: "<?= site_url('dashboard/update_reminder/') ?>" + id,
        type: "POST",
        dataType: "JSON",
        success: function(data) {
            if(data.status) {
                $('#last-reminder-' + id).text(data.time);
            }
        }
    });
}
</script>


<?php 
$bulan_filter = $this->input->get('bulan');
$tahun_filter = $this->input->get('tahun') ? $this->input->get('tahun') : date('Y');

$omset_grafik = [];
$labels_grafik = [];

if ($bulan_filter) {
    // Tampilan harian
    $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan_filter, $tahun_filter);
    for ($tgl = 1; $tgl <= $jumlah_hari; $tgl++) {
        $id_cabang = $this->session->userdata('id_cabang');
        $query = $this->db->query("
            SELECT SUM(debit) AS total_omset
            FROM jurnal
            WHERE mode = 'Penjualan' AND year(tgl) = $tahun_filter AND month(tgl) = $bulan_filter AND day(tgl) = $tgl AND id_cabang = '$id_cabang'")->row_array();
        
        $omset_grafik[] = ($query['total_omset'] == null) ? "0" : $query['total_omset'];
        $labels_grafik[] = $tgl;
    }
} else {
    // Tampilan bulanan
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sept', 'Okt', 'Nov', 'Des'];
    for ($m = 1; $m <= 12; $m++) {
        $id_cabang = $this->session->userdata('id_cabang');
        $query = $this->db->query("
            SELECT SUM(debit) AS total_omset
            FROM jurnal
            WHERE mode = 'Penjualan' AND year(tgl) = $tahun_filter AND month(tgl) = $m AND id_cabang = '$id_cabang'")->row_array();
        
        $omset_grafik[] = ($query['total_omset'] == null) ? "0" : $query['total_omset'];
        $labels_grafik[] = $months[$m - 1];
    }
}
?>

<script>
  // lempar variabel PHP ke JavaScript
  var bulan = <?= json_encode($labels_grafik); ?>;
  var omset = <?= json_encode($omset_grafik ); ?>;
</script>

<?php $this->load->view('layouts/footer'); ?>