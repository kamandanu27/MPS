<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 font-weight-bold"><i class="fas fa-cog mr-2"></i> Pengaturan Sistem</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Pengaturan</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">

        <!-- Left Side: Logo Settings -->
        <div class="col-md-4">
          <!-- Logo Card -->
          <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header">
              <h3 class="card-title font-weight-bold"><i class="fas fa-image mr-1"></i> Logo Aplikasi</h3>
            </div>
            <div class="card-body">
              <form id="formLogo" method="post" enctype="multipart/form-data">
                <div class="text-center mb-4 p-3 bg-light rounded border border-dashed"
                  style="border: 2px dashed #dee2e6;">
                  <?php if ($pengaturan->logo): ?>
                    <img id="logo-preview" src="<?= base_url('uploads/' . $pengaturan->logo) ?>"
                      class="img-fluid rounded shadow-sm mb-3" style="max-height: 120px; object-fit: contain;"
                      alt="Logo Preview">
                  <?php else: ?>
                    <div id="logo-placeholder" class="py-4 text-muted">
                      <i class="fas fa-image fa-3x mb-2"></i>
                      <p class="mb-0 small">Belum ada logo</p>
                    </div>
                  <?php endif; ?>
                  <div class="mt-2">
                    <label class="btn btn-default btn-sm btn-block border">
                      <i class="fas fa-upload mr-1"></i> Pilih Logo Baru
                      <input type="file" name="logo" id="input-logo" class="d-none">
                    </label>
                  </div>
                </div>
                <p class="text-muted small mb-0"><i class="fas fa-info-circle mr-1"></i> Format disarankan: PNG atau
                  JPG. Maksimal 2MB. Logo akan digunakan di halaman login dan laporan cetak.</p>
              </form>
            </div>
          </div>

          <?php if ($this->session->userdata('role') == 'programmer' || $this->session->userdata('role') == 'admin'): ?>
            <!-- Database Backup Card -->
            <div class="card card-outline card-danger shadow-sm">
              <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-database mr-1"></i> Perawatan Database</h3>
              </div>
              <div class="card-body">
                <?php if ($this->session->flashdata('error')): ?>
                  <div class="alert alert-danger alert-dismissible fade show small mb-3" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                <?php endif; ?>

                <div class="row">
                  <div class="col-12 mb-4">
                    <h6 class="font-weight-bold text-muted small text-uppercase mb-2">Backup Data</h6>
                    <p class="small text-muted mb-3">Unduh seluruh data aplikasi (.zip) untuk keamanan berkala.</p>
                    <a href="<?= site_url('pengaturan/backup') ?>" class="btn btn-danger btn-sm btn-block">
                      <i class="fas fa-download mr-1"></i> Backup Database (.ZIP)
                    </a>
                  </div>

                  <div class="col-12">
                    <h6 class="font-weight-bold text-muted small text-uppercase mb-2 border-top pt-3">Restore Data (.SQL)
                    </h6>
                    <p class="small text-muted mb-3">Unggah file (.sql) untuk memulihkan data manual.</p>
                    <form action="<?= site_url('pengaturan/restore') ?>" method="post" enctype="multipart/form-data">
                      <div class="form-group mb-2">
                        <input type="file" name="restore_file" class="form-control form-control-sm" accept=".sql"
                          required>
                      </div>
                      <button type="submit" class="btn btn-outline-danger btn-sm btn-block"
                        onclick="return confirm('Anda yakin ingin merestore database? Ini akan menimpa data yang ada saat ini.')">
                        <i class="fas fa-upload mr-1"></i> Restore Database (.SQL)
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <!-- Cloud Sync Card -->
          <div class="card card-outline card-primary shadow-sm mt-4">
            <div class="card-header">
              <h3 class="card-title font-weight-bold"><i class="fas fa-cloud mr-1"></i> Cloud Restore</h3>
            </div>
            <div class="card-body">
              <div class="col-12">
                <h6 class="font-weight-bold text-primary small text-uppercase mb-2">Cloud Sync Restore</h6>
                <p class="small text-muted mb-3">Tarik seluruh data dari server hosting untuk pemulihan bencana.</p>
                <button type="button" id="btnRestoreCloud" class="btn btn-primary btn-sm btn-block shadow-sm">
                  <i class="fas fa-cloud-download-alt mr-1"></i> Tarik Data dari Server
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Side: General Settings -->
        <div class="col-md-8">
          <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
              <h3 class="card-title font-weight-bold"><i class="fas fa-store mr-1"></i> Identitas & Konfigurasi Toko
              </h3>
            </div>
            <div class="card-body">
              <form id="formPengaturan" method="post">
                <input type="hidden" name="id" value="1">

                <!-- Section 1: Store Info -->
                <div class="row mb-3">
                  <div class="col-12">
                    <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3"><i
                        class="fas fa-info-circle mr-1"></i> Informasi Dasar</h5>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-uppercase">Nama Toko / Bisnis</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text bg-white"><i class="fas fa-store text-muted"></i></span>
                      </div>
                      <input type="text" name="nama_toko" value="<?= htmlspecialchars($pengaturan->nama_toko ?? '') ?>"
                        class="form-control" placeholder="Contoh: Toko Berkah Jaya" required>
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-uppercase">Nomor Telepon</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text bg-white"><i class="fas fa-phone text-muted"></i></span>
                      </div>
                      <input type="text" name="telp" value="<?= htmlspecialchars($pengaturan->telp ?? '') ?>"
                        class="form-control" placeholder="Contoh: 08123456789" required>
                    </div>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="small font-weight-bold text-uppercase">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap toko..."
                      required><?= htmlspecialchars($pengaturan->alamat ?? '') ?></textarea>
                  </div>
                </div>

                <?php if ($this->session->userdata('role') == 'programmer'): ?>
                  <!-- Section 2: Credit Settings -->
                  <div class="row">
                    <div class="col-12">
                      <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3 mt-2"><i
                          class="fas fa-clock mr-1"></i> Konfigurasi Piutang (Kasir Tempo)</h5>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="small font-weight-bold text-uppercase">Jatuh Tempo Standar</label>
                      <div class="input-group">
                        <input type="number" name="jatuh_tempo" value="<?= $pengaturan->jatuh_tempo ?? 30 ?>"
                          class="form-control text-center" min="1" required>
                        <div class="input-group-append">
                          <span class="input-group-text bg-white">Hari</span>
                        </div>
                      </div>
                      <small class="text-muted">Jumlah hari sejak tanggal faktur hingga dianggap jatuh tempo.</small>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="small font-weight-bold text-uppercase">Batas Maks. Toleransi</label>
                      <div class="input-group">
                        <input type="number" name="maksimal_jatuh_tempo"
                          value="<?= $pengaturan->maksimal_jatuh_tempo ?? 60 ?>" class="form-control text-center" min="1"
                          required>
                        <div class="input-group-append">
                          <span class="input-group-text bg-white">Hari</span>
                        </div>
                      </div>
                      <small class="text-muted">Batas blokir otomatis jika pelanggan telat dari tanggal jatuh
                        tempo.</small>
                    </div>
                  </div>

                  <!-- Section 3: POS Settings -->
                  <div class="row mt-2">
                    <div class="col-12">
                      <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3 mt-2"><i
                          class="fas fa-desktop mr-1"></i> Konfigurasi Kasir POS</h5>
                    </div>
                    <div class="col-md-12 mb-3">
                      <label class="small font-weight-bold text-uppercase">Tampilkan Produk di Menu POS</label>
                      <div class="input-group">
                        <select name="tampil_produk_pos" class="form-control" required>
                          <option value="1" <?= (isset($pengaturan->tampil_produk_pos) && $pengaturan->tampil_produk_pos == 1) ? 'selected' : '' ?>>Aktif (Tampilkan Produk)</option>
                          <option value="0" <?= (isset($pengaturan->tampil_produk_pos) && $pengaturan->tampil_produk_pos == 0) ? 'selected' : '' ?>>Tidak Aktif (Sembunyikan & Gunakan
                            Barcode)</option>
                        </select>
                      </div>
                      <small class="text-muted">Jika di-set 'Tidak Aktif', panel produk di sebelah kiri pada menu POS
                        tidak akan dirender. Disarankan dimatikan jika data produk sudah sangat banyak (ribuan) untuk
                        menghindari lag.</small>
                    </div>

                    <div class="col-md-6 mb-3">
                      <label class="small font-weight-bold text-uppercase">Ukuran Kertas Thermal</label>
                      <div class="input-group">
                        <select name="ukuran_printer" class="form-control" required>
                          <option value="58" <?= (isset($pengaturan->ukuran_printer) && $pengaturan->ukuran_printer == '58') ? 'selected' : '' ?>>58 mm (Standard Thermal)</option>
                          <option value="80" <?= (isset($pengaturan->ukuran_printer) && $pengaturan->ukuran_printer == '80') ? 'selected' : '' ?>>80 mm (Wide Thermal)</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6 mb-3">
                      <label class="small font-weight-bold text-uppercase">Nama Printer (QZ-Tray)</label>
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text bg-white"><i class="fas fa-print text-muted"></i></span>
                        </div>
                        <input type="text" name="nama_printer"
                          value="<?= htmlspecialchars($pengaturan->nama_printer ?? 'POS-58') ?>" class="form-control"
                          placeholder="Contoh: POS-58 atau EPSON TM-T82">
                      </div>
                      <small class="text-muted">Samakan dengan nama printer yang terdaftar di Windows agar QZ-Tray
                        mendeteksi otomatis.</small>
                    </div>
                  </div>

                  <!-- Section 4: Sync Settings -->
                  <div class="row mt-2">
                    <div class="col-12">
                      <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3 mt-2"><i
                          class="fas fa-sync mr-1"></i> Konfigurasi API Sinkronisasi</h5>
                    </div>
                    <div class="col-md-12 mb-3">
                      <label class="small font-weight-bold text-uppercase">Mode Klien Aplikasi</label>
                      <div class="input-group">
                        <select name="sync_mode" class="form-control" required>
                          <option value="standalone" <?= (isset($pengaturan->sync_mode) && $pengaturan->sync_mode == 'standalone') ? 'selected' : '' ?>>Standalone (Tidak Pakai Fitur
                            Sinkron)</option>
                          <option value="offline" <?= (isset($pengaturan->sync_mode) && $pengaturan->sync_mode == 'offline') ? 'selected' : '' ?>>Toko Offline (Kirim Data ke Pusat)</option>
                          <option value="online" <?= (isset($pengaturan->sync_mode) && $pengaturan->sync_mode == 'online') ? 'selected' : '' ?>>Pusat Online (Menerima Data dari Toko)</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-12 mb-3">
                      <label class="small font-weight-bold text-uppercase">URL Server Hosting Pusat</label>
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text bg-white"><i class="fas fa-link text-muted"></i></span>
                        </div>
                        <input type="text" name="sync_url" value="<?= htmlspecialchars($pengaturan->sync_url ?? '') ?>"
                          class="form-control" placeholder="Contoh: https://domain-pusat.com">
                      </div>
                      <small class="text-muted">Masukkan <b>Domain Utama</b> server pusat (Tanpa akhiran /api/sync).
                        Contoh: https://mitradata.com</small>
                    </div>
                    <div class="col-md-12 mb-3">
                      <label class="small font-weight-bold text-uppercase">API Key (Kode Rahasia)</label>
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text bg-white"><i class="fas fa-key text-muted"></i></span>
                        </div>
                        <input type="text" name="sync_key" value="<?= htmlspecialchars($pengaturan->sync_key ?? '') ?>"
                          class="form-control" placeholder="Key pengaman API">
                      </div>
                      <small class="text-muted">Samakan kunci ini untuk Aplikasi Kasir dan Aplikasi Pusat agar data bisa
                        mengalir.</small>
                    </div>
                  </div>
                <?php endif; ?>

                <div class="card-footer bg-transparent border-0 px-0 pt-4">
                  <button type="submit" class="btn btn-primary px-4 shadow-sm"
                    style="background-color: #007bff; border-color: #007bff;">
                    <i class="fas fa-save mr-1"></i> Simpan Seluruh Perubahan
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

<style>
  .border-dashed {
    border-style: dashed !important;
  }

  .input-group-text {
    border-right: none;
  }

  .form-control:focus {
    border-color: #1e2b3c;
    box-shadow: none;
  }
</style>

<?php $this->load->view('layouts/footer'); ?>