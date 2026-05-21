<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold text-dark"><i class="fas fa-shield-alt mr-2"></i> <?= $judul ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content" style="padding: 24px;">
        <div class="container-fluid">
            <!-- TABEL AUDIT LOG -->
            <div class="card shadow-sm" style="border-radius: 12px; border: none; overflow: hidden;">
                <div class="card-header bg-white py-3">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0 font-weight-bold text-dark"><i class="fas fa-history mr-2 text-primary"></i>Daftar Aktivitas Sistem</h5>
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-sm btn-outline-secondary" onclick="reload_table()" style="border-radius: 8px;">
                                <i class="fas fa-sync-alt mr-1"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="tableAudit" class="table table-hover mb-0" style="width: 100%;">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Pengguna</th>
                                    <th>Aksi</th>
                                    <th>Keterangan</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data dimuat via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
