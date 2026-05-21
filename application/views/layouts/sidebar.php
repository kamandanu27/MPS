<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: #1e2b3c;">
  <!-- Brand Logo -->
  <a href="<?= site_url() ?>" class="brand-link text-center"
    style="background: linear-gradient(to left, #007bff, #00b3ff);">
    <span class="brand-text font-weight-bold text-white">
      <i class="fab fa-windows"></i> <?= $pengaturan->nama_toko ?>
    </span>
  </a>

  <!-- Sidebar Menu -->
  <div class="sidebar" style="padding-bottom: 250px;">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">



        <?php if (has_akses('dashboard')): ?>
          <li class="nav-item">
            <a href="<?= site_url('dashboard') ?>" class="nav-link <?= active_menu('dashboard') ?>">
              <i class="nav-icon fas fa-home"></i>
              <p>Dashboard</p>
            </a>
          </li>
        <?php endif; ?>



        <?php if (has_akses('penjualan') || has_akses('retur_jual')): ?>
          <li class="nav-item has-treeview <?= menu_open('penjualan') ?> <?= menu_open('retur_jual') ?>">
            <a href="#" class="nav-link <?= active_menu('penjualan') ?> <?= active_menu('retur_jual') ?>">
              <i class="nav-icon fas fa-shopping-cart"></i>
              <p>Penjualan <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview" style="padding: 0px;">
              <?php if (has_akses('penjualan')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('penjualan/retail') ?>"
                    class="nav-link <?= active_menu('penjualan/retail') ?>"><i class="fas fa-store nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Retail</p>
                  </a>
                </li>
              <?php endif; ?>
              <?php if (has_akses('retur_jual')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('retur_jual') ?>"
                    class="nav-link <?= active_menu('retur_jual') ?>"><i class="fas fa-undo nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Retur Penjualan</p>
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if (has_akses('pembelian') || has_akses('retur_beli') || has_akses('barang') || has_akses('stok_opname') || has_akses('buku_stok') || has_akses('rekomendasi_order')): ?>
          <li
            class="nav-item has-treeview <?= menu_open('pembelian') ?> <?= menu_open('retur_beli') ?> <?= menu_open('barang') ?> <?= menu_open('stok_opname') ?> <?= menu_open('buku_stok') ?> <?= menu_open('rekomendasi_order') ?>">
            <a href="#"
              class="nav-link <?= active_menu('pembelian') ?> <?= active_menu('retur_beli') ?> <?= active_menu('barang') ?> <?= active_menu('stok_opname') ?> <?= active_menu('buku_stok') ?> <?= active_menu('rekomendasi_order') ?>">
              <i class="nav-icon fas fa-desktop"></i>
              <p>Inventory <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview" style="padding: 0px;">
              <?php if (has_akses('pembelian')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('pembelian') ?>"
                    class="nav-link <?= active_menu('pembelian') ?>"><i class="fas fa-shopping-bag nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Pembelian</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('retur_beli')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('retur_beli') ?>"
                    class="nav-link <?= active_menu('retur_beli') ?>"><i class="fas fa-reply nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Retur Pembelian</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('barang')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('barang') ?>"
                    class="nav-link <?= active_menu('barang') ?>"><i class="fas fa-box nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Barang</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('stok_opname')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('stok_opname') ?>"
                    class="nav-link <?= active_menu('stok_opname') ?>"><i class="fas fa-clipboard-list nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Stok Opname</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('buku_stok')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('buku_stok') ?>"
                    class="nav-link <?= active_menu('buku_stok') ?>"><i class="fas fa-book nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Buku Stok</p>
                  </a>
                </li>
              <?php endif; ?>
              <?php if (has_akses('rekomendasi_order')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;">
                  <a href="<?= site_url('rekomendasi_order') ?>" class="nav-link <?= active_menu('rekomendasi_order') ?>">
                    <i class="fas fa-lightbulb nav-icon" style="font-size: 12px;"></i>
                    <p>Rekomendasi Order</p>
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if (has_akses('kategori') || has_akses('satuan') || has_akses('supplier') || has_akses('pelanggan') || has_akses('jenis_pelanggan') || has_akses('sales')): ?>
          <li
            class="nav-item has-treeview <?= menu_open('kategori') ?> <?= menu_open('satuan') ?> <?= menu_open('supplier') ?> <?= menu_open('pelanggan') ?> <?= menu_open('jenis_pelanggan') ?> <?= menu_open('sales') ?>">
            <a href="#"
              class="nav-link <?= active_menu('kategori') ?> <?= active_menu('satuan') ?> <?= active_menu('supplier') ?> <?= active_menu('pelanggan') ?> <?= active_menu('jenis_pelanggan') ?> <?= active_menu('sales') ?>">
              <i class="nav-icon fas fa fa-briefcase"></i>
              <p>Master <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview pl-0" style="padding: 0px;">
              <?php if (has_akses('kategori')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('kategori') ?>"
                    class="nav-link <?= active_menu('kategori') ?>"><i class="fas fa-tag nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Kategori</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('satuan')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('satuan') ?>"
                    class="nav-link <?= active_menu('satuan') ?>"><i class="fas fa-cube nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Satuan</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('supplier')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('supplier') ?>"
                    class="nav-link <?= active_menu('supplier') ?>"><i class="fas fa-truck nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Supplier</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('pelanggan')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('pelanggan') ?>"
                    class="nav-link <?= active_menu('pelanggan') ?>"><i class="fas fa-user-friends nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Pelanggan</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('jenis_pelanggan')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('jenis_pelanggan') ?>"
                    class="nav-link <?= active_menu('jenis_pelanggan') ?>"><i class="fas fa-users-cog nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Jenis Pelanggan</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('sales')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('sales') ?>"
                    class="nav-link <?= active_menu('sales') ?>"><i class="fas fa-user-tie nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Sales</p>
                  </a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if (has_akses('kas') || has_akses('pengeluaran') || has_akses('pemasukan') || has_akses('mutasi') || has_akses('buku_besar') || has_akses('daftar_akun') || has_akses('hutang') || has_akses('piutang')): ?>
          <li
            class="nav-item has-treeview <?= menu_open('kas') ?> <?= menu_open('buku_besar') ?> <?= menu_open('daftar_akun') ?> <?= menu_open('hutang') ?> <?= menu_open('piutang') ?>">
            <a href="#"
              class="nav-link <?= active_menu('kas') ?> <?= active_menu('buku_besar') ?> <?= active_menu('daftar_akun') ?> <?= active_menu('hutang') ?> <?= active_menu('piutang') ?>">
              <i class="nav-icon fas fa-dollar-sign"></i>
              <p>Keuangan <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview pl-0" style="padding: 0px;">
              <?php if (has_akses('kas') || has_akses('pengeluaran') || has_akses('pemasukan') || has_akses('mutasi')): ?>
                <li class="nav-item has-treeview <?= menu_open('kas') ?>">
                  <a href="#" class="nav-link <?= active_menu('kas') ?>">
                    <i class="fas fa-money-bill-wave nav-icon" style="font-size: 12px;"></i>
                    <p>Kas dan Bank <i class="right fas fa-angle-left"></i></p>
                  </a>
                  <ul class="nav nav-treeview">
                    <?php if (has_akses('pengeluaran')): ?>
                      <li class="nav-item"><a href="<?= site_url('kas/pengeluaran') ?>"
                          class="nav-link <?= active_menu('kas/pengeluaran') ?>"><i class="far fa-circle nav-icon"
                            style="font-size: 10px;"></i>
                          <p style="font-size: 14px;">Pengeluaran</p>
                        </a></li>
                    <?php endif; ?>
                    <?php if (has_akses('pemasukan')): ?>
                      <li class="nav-item"><a href="<?= site_url('kas/pemasukan') ?>"
                          class="nav-link <?= active_menu('kas/pemasukan') ?>"><i class="far fa-circle nav-icon"
                            style="font-size: 10px;"></i>
                          <p style="font-size: 14px;">Pemasukan</p>
                        </a></li>
                    <?php endif; ?>
                    <?php if (has_akses('mutasi')): ?>
                      <li class="nav-item"><a href="<?= site_url('kas/mutasi') ?>"
                          class="nav-link <?= active_menu('kas/mutasi') ?>"><i class="far fa-circle nav-icon"
                            style="font-size: 10px;"></i>
                          <p style="font-size: 14px;">Mutasi</p>
                        </a></li>
                    <?php endif; ?>
                  </ul>
                </li>
              <?php endif; ?>
              <?php if (has_akses('buku_besar') && !in_array($this->session->userdata('role'), ['admin', 'kasir'])): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('buku_besar') ?>"
                    class="nav-link <?= active_menu('buku_besar') ?>"><i class="fas fa-address-book nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Buku Besar</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('daftar_akun') && !in_array($this->session->userdata('role'), ['admin', 'kasir'])): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('daftar_akun') ?>"
                    class="nav-link <?= active_menu('daftar_akun') ?>"><i class="fas fa-list-ul nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Daftar Akun</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('hutang')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('hutang') ?>"
                    class="nav-link <?= active_menu('hutang') ?>"><i class="fas fa-file-invoice-dollar nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Hutang</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('piutang')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('piutang') ?>"
                    class="nav-link <?= active_menu('piutang') ?>"><i class="fas fa-hand-holding-usd nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Piutang</p>
                  </a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if ((has_akses('laporan') || has_akses('audit_log')) && $this->session->userdata('role') !== 'kasir'): ?>
          <li
            class="nav-item has-treeview <?= menu_open('laporan') ?> <?= menu_open('laporan_piutang') ?> <?= menu_open('laporan_penjualan_pelanggan') ?> <?= menu_open('audit_log') ?>">
            <a href="#"
              class="nav-link <?= active_menu('laporan') ?> <?= active_menu('laporan_piutang') ?> <?= active_menu('laporan_penjualan_pelanggan') ?> <?= active_menu('audit_log') ?>">
              <i class="nav-icon fas fa-file"></i>
              <p>Laporan <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview pl-0" style="padding: 0px;">
              <?php if (has_akses('laporan') && $this->session->userdata('role') !== 'admin'): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('laporan/laba_rugi') ?>"
                    class="nav-link <?= active_menu('laporan/laba_rugi') ?>"><i class="fas fa-chart-pie nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Laba Rugi</p>
                  </a></li>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('laporan/neraca') ?>"
                    class="nav-link <?= active_menu('laporan/neraca') ?>"><i class="fas fa-balance-scale nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Neraca</p>
                  </a></li>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('laporan_piutang') ?>"
                    class="nav-link <?= active_menu('laporan_piutang') ?>"><i class="fas fa-hourglass-half nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Umur Piutang</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('laporan')): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a
                    href="<?= site_url('laporan_penjualan_pelanggan') ?>"
                    class="nav-link <?= active_menu('laporan_penjualan_pelanggan') ?>"><i class="fas fa-users-cog nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Penjualan per Pelanggan</p>
                  </a></li>
              <?php endif; ?>
              <?php if (has_akses('audit_log') && $this->session->userdata('role') !== 'admin'): ?>
                <li class="nav-item" style="padding: 0px; font-size: 14px;"><a href="<?= site_url('audit_log') ?>"
                    class="nav-link <?= active_menu('audit_log') ?>"><i class="fas fa-shield-alt nav-icon"
                      style="font-size: 12px;"></i>
                    <p>Log Audit</p>
                  </a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if (has_akses('pengguna') && !in_array($this->session->userdata('role'), ['owner', 'kasir'])): ?>
          <li class="nav-item">
            <a href="<?= site_url('pengguna') ?>" class="nav-link <?= active_menu('pengguna') ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>Pengguna</p>
            </a>
          </li>
        <?php endif; ?>

        <?php if (has_akses('akses')): ?>
          <li class="nav-item">
            <a href="<?= site_url('akses') ?>" class="nav-link <?= active_menu('akses') ?>">
              <i class="nav-icon fas fa-user-shield"></i>
              <p>Management Role</p>
            </a>
          </li>
        <?php endif; ?>

        <?php if (has_akses('pengguna') && !in_array($this->session->userdata('role'), ['owner', 'kasir'])): ?>
          <li class="nav-item">
            <a href="<?= site_url('pengaturan') ?>" class="nav-link <?= active_menu('pengaturan') ?>">
              <i class="nav-icon fas fa-cogs"></i>
              <p>Pengaturan</p>
            </a>
          </li>
        <?php endif; ?>

        <li class="nav-item">
          <a href="<?= site_url('profile') ?>" class="nav-link <?= active_menu('profile') ?>">
            <i class="nav-icon fas fa-user-circle"></i>
            <p>Profil Saya</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= site_url('auth/logout') ?>" class="nav-link text-danger">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Log Out</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>

  <?php if (strtolower($this->session->userdata('role')) == 'owner' || strtolower($this->session->userdata('role')) == 'programmer'): ?>
    <?php
    $all_cabang = $this->db->get('cabang')->result();
    $id_cabang_aktif = $this->session->userdata('id_cabang');
    ?>
    <div class="branch-switcher-card">
      <div class="bsc-header">
        <span class="bsc-dot"></span>
        <span class="bsc-label text-white text-uppercase">Cabang Aktif</span>
        <div class="bsc-active-name text-white font-weight-bold">
          <?= htmlspecialchars($this->session->userdata('nama_cabang') ?: 'Pusat') ?>
        </div>
      </div>
      <div class="bsc-list">
        <?php foreach ($all_cabang as $c): ?>
          <?php $is_active = ((int) $c->id === (int) $id_cabang_aktif); ?>
          <button class="bsc-item <?= $is_active ? 'active' : '' ?>" onclick="switchCabang(<?= $c->id ?>)">
            <i class="fas <?= $is_active ? 'fa-check-circle' : 'fa-circle' ?> mr-2"></i>
            <span><?= htmlspecialchars($c->nama_cabang) ?></span>
          </button>
        <?php endforeach; ?>
      </div>
      <div class="bsc-footer">
        <div class="text-white-50" style="font-size: 10px;"><?= $pengaturan->nama_toko ?? 'Zea Hanif POS' ?> v2.0.1</div>
      </div>
    </div>
    <style>
      .branch-switcher-card {
        background: #2f414dff;
        margin: 0;
        padding: 12px;
        border-top: 1px solid #333;
        box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.5);
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
      }

      .sidebar-collapse .branch-switcher-card {
        display: none !important;
      }

      .bsc-dot {
        width: 8px;
        height: 8px;
        background: #28a745;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
        box-shadow: 0 0 5px #28a745;
        animation: pulse-green 2s infinite;
      }

      @keyframes pulse-green {
        0% {
          transform: scale(0.95);
          box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
        }

        70% {
          transform: scale(1);
          box-shadow: 0 0 0 5px rgba(40, 167, 69, 0);
        }

        100% {
          transform: scale(0.95);
          box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
        }
      }

      .bsc-label {
        font-size: 9px;
        opacity: 0.6;
        letter-spacing: 1px;
      }

      .bsc-active-name {
        font-size: 13px;
        margin-top: 2px;
      }

      .bsc-list {
        max-height: 150px;
        overflow-y: auto;
        margin-top: 10px;
        border-top: 1px solid #222;
        padding-top: 10px;
      }

      .bsc-item {
        width: 100%;
        background: transparent;
        border: none;
        color: #aaa;
        text-align: left;
        padding: 7px 10px;
        font-size: 12px;
        border-radius: 4px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        cursor: pointer;
        margin-bottom: 2px;
      }

      .bsc-item:hover {
        background: #222;
        color: #fff;
      }

      .bsc-item.active {
        color: #28a745;
        font-weight: bold;
        background: rgba(40, 167, 69, 0.1);
      }

      .bsc-footer {
        margin-top: 10px;
        text-align: center;
        border-top: 1px solid #222;
        padding-top: 8px;
      }

      /* Webkit scrollbar for bsc-list */
      .bsc-list::-webkit-scrollbar {
        width: 4px;
      }

      .bsc-list::-webkit-scrollbar-track {
        background: #000;
      }

      .bsc-list::-webkit-scrollbar-thumb {
        background: #333;
        border-radius: 10px;
      }
    </style>
    <script>
      function switchCabang(id) {
        $('.bsc-item').css('opacity', '0.5').css('pointer-events', 'none');
        $.get('<?= site_url('cabang/switch_cabang') ?>/' + id, function () {
          location.reload();
        });
      }
    </script>
  <?php endif; ?>


</aside>