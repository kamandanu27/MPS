<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="font-weight-bold"><i class="fas fa-list mr-2"></i> Daftar <?= $judul ?></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active"><?= $judul ?></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- Widget Total (Top) -->
        <div class="col-12 mb-3">
          <div class="info-box shadow-sm bg-gradient-info">
            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
              <span class="info-box-text text-uppercase font-weight-bold" style="opacity: 0.8;">Total Nilai Transaksi</span>
              <span class="info-box-number" id="totalWidget" style="font-size: 2rem;">Rp. 0</span>
            </div>
          </div>
        </div>

        <!-- Filter Card -->
        <div class="col-12">
          <div class="card card-outline card-primary shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pb-0">
              <h3 class="card-title font-weight-bold text-dark"><i class="fas fa-filter mr-2 text-primary"></i> Panel Filter</h3>
            </div>
            <div class="card-body">
              <form id="filterForm">
                <input type="hidden" id="type" name="type" value="<?= $type ?>">
                <div class="row">
                  <div class="col-md-3">
                    <div class="form-group">
                      <label class="small font-weight-bold text-muted text-uppercase mb-1">Periode Awal</label>
                      <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-calendar-alt"></i></span></div>
                        <input type="text" class="form-control datepicker" id="tgl_awal" value="<?= $type == 'Retail' ? date('d/m/Y') : date('01/m/Y') ?>">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label class="small font-weight-bold text-muted text-uppercase mb-1">Periode Akhir</label>
                      <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text"><i class="far fa-calendar-alt"></i></span></div>
                        <input type="text" class="form-control datepicker" id="tgl_akhir" value="<?= date('d/m/Y') ?>">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label class="small font-weight-bold text-muted text-uppercase mb-1">Cari Pelanggan</label>
                      <select id="id_pelanggan" class="form-control select2" style="width: 100%;">
                        <option value="">-- Semua Pelanggan --</option>
                        <?php foreach($pelanggan as $p): ?>
                        <option value="<?= $p->id ?>"><?= htmlspecialchars($p->nama_pelanggan) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <?php if ($type == 'Retail'): ?>
                        <label class="small font-weight-bold text-muted text-uppercase mb-1">Metode Pembayaran</label>
                        <select id="metode" class="form-control select2" style="width: 100%;">
                          <option value="">-- Semua --</option>
                          <option value="Tunai">Tunai</option>
                          <option value="Transfer">Transfer</option>
                        </select>
                      <?php else: ?>
                        <label class="small font-weight-bold text-muted text-uppercase mb-1">Cari Sales</label>
                        <select id="id_sales" class="form-control select2" style="width: 100%;">
                          <option value="">-- Semua Sales --</option>
                          <?php foreach($sales as $s): ?>
                          <option value="<?= $s->id ?>"><?= htmlspecialchars($s->nama) ?></option>
                          <?php endforeach; ?>
                        </select>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
                <div class="d-flex justify-content-end mt-2 pt-3 border-top">
                  <button type="reset" class="btn btn-light btn-sm px-4 mr-2" onclick="resetFilter()">Reset</button>
                  <button type="button" class="btn btn-primary btn-sm px-4" onclick="applyFilter()">
                    <i class="fas fa-sync-alt mr-2"></i> Tampilkan Data
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Table Card -->
        <div class="col-12">
          <div class="card shadow-sm border-0">
            <div class="card-body p-0">
              <div class="table-responsive">
                <table id="tabelPenjualan" class="table table-hover table-valign-middle mb-0" style="width:100%">
                  <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                      <th class="border-0 text-center py-3" width="10%">Tgl Trans</th>
                      <th class="border-0 text-center py-3" width="10%">Jatuh Tempo</th>
                      <th class="border-0 py-3" width="12%">No. Faktur</th>
                      <th class="border-0 py-3" width="18%">Konsumen</th>
                      <th class="border-0 text-right py-3" width="11%">Bruto</th>
                      <th class="border-0 text-right py-3" width="11%">Diskon</th>
                      <th class="border-0 text-right py-3" width="13%">Netto / Total</th>
                      <th class="border-0 text-center py-3" width="10%">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="text-dark">
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="dataShow"></div>
    </div>
</div>
