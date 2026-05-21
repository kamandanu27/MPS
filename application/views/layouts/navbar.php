<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark"
  style="background: linear-gradient(to right, #007bff, #00b3ff);">
  <!-- Left navbar -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
    </li>
    <!-- Shortcuts -->
    <?php if ($this->session->userdata('role') !== 'owner'): ?>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?= site_url('kasir') ?>" class="nav-link">
          <span class="badge badge-success px-2 py-1 shadow-sm"><i class="fas fa-cash-register mr-1"></i> RETAIL</span>
        </a>
      </li>
    <?php endif; ?>

  </ul>

  <!-- Right navbar -->
  <ul class="navbar-nav ml-auto">
    <!-- Sync Button -->
    <?php if (isset($pengaturan->sync_mode) && $pengaturan->sync_mode !== 'standalone'): ?>
    <li class="nav-item">
      <a href="#" class="nav-link" id="btn-sync-data" title="Kirim Data ke Server Pusat">
        <i class="fas fa-sync-alt"></i> <span class="d-none d-sm-inline">Sync</span>
      </a>
    </li>
    <?php endif; ?>
    <?php if ($this->session->userdata('nama_cabang')): ?>
      <li class="nav-item d-none d-sm-inline-block">
        <span class="nav-link text-white font-weight-bold border-left pl-3 ml-2">
          <i class="fas fa-map-marker-alt mr-1 text-warning"></i> <?= $this->session->userdata('nama_cabang') ?>
        </span>
      </li>
    <?php endif; ?>
    <!-- User Dropdown -->
    <li class="nav-item dropdown">
      <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="fa fa-user"></i> User :
        <span class="ml-2 d-none d-md-inline"><?= $this->session->userdata('nama') ?: 'Admin' ?></span>
      </a>
      <div class="dropdown-menu dropdown-menu-right">
        <a href="<?= site_url('profile') ?>" class="dropdown-item">
          <i class="fas fa-user mr-2"></i> Profil
        </a>
        <div class="dropdown-divider"></div>
        <a href="<?= site_url('auth/logout') ?>" class="dropdown-item text-danger">
          <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
      </div>
    </li>
  </ul>
</nav>