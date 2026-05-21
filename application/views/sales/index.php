<?php
$data['title'] = 'Data Sales';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold ml-2"><i class="fas fa-user-tie mr-2 text-primary"></i> <?= $title ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item active">Sales</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Widgets -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-gradient-primary text-white overflow-hidden" style="border-radius:15px;">
                        <div class="card-body p-4 position-relative">
                            <div class="position-absolute" style="top:10px; right:20px; opacity:0.2; font-size:4rem;">
                                <i class="fas fa-users"></i>
                            </div>
                            <h6 class="text-uppercase mb-2 font-weight-bold" style="letter-spacing:1px; font-size: 0.75rem; opacity:0.8;">Total Tenaga Sales</h6>
                            <h2 class="font-weight-bold mb-0"><?= count($sales) ?> <small style="font-size: 1rem;">Orang</small></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
                        <div class="card-header bg-white py-3 border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0 font-weight-bold"><i class="fas fa-list mr-2 text-muted"></i> Daftar Tenaga Sales</h5>
                                </div>
                                <?php if (has_akses('sales', 'add')) : ?>
                                    <a href="<?= site_url('sales/tambah') ?>" class="btn btn-primary btn-sm px-4 shadow-sm" style="border-radius:8px;">
                                        <i class="fa fa-plus mr-1"></i> Tambah Sales
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="tableSales" style="width: 100%;">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="text-center" style="width: 50px;">No</th>
                                            <th style="width: 120px;">Foto KTP</th>
                                            <th>Informasi Sales</th>
                                            <th>Kontak</th>
                                            <th>Alamat</th>
                                            <th class="text-center" style="width: 100px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; foreach ($sales as $row): ?>
                                        <tr class="align-middle">
                                            <td class="text-center text-muted"><?= $no++ ?></td>
                                            <td>
                                                <div class="position-relative overflow-hidden shadow-sm" style="width: 100px; height: 60px; border-radius: 6px; cursor: pointer;" onclick="window.open('<?= base_url('assets/uploads/ktp/' . $row->foto_ktp) ?>')">
                                                    <img src="<?= base_url('assets/uploads/ktp/' . $row->foto_ktp) ?>" class="w-100 h-100 object-cover" title="Klik untuk perbesar">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold text-dark mb-0"><?= htmlspecialchars($row->nama) ?></div>
                                                <small class="text-muted"><i class="fas fa-id-card mr-1"></i> NIK: <?= htmlspecialchars($row->nik) ?></small>
                                            </td>
                                            <td>
                                                <div class="text-dark"><i class="fab fa-whatsapp mr-1 text-success"></i> <?= htmlspecialchars($row->no_hp) ?></div>
                                            </td>
                                            <td>
                                                <div class="small text-muted" title="<?= htmlspecialchars($row->alamat) ?>">
                                                    <?= strlen($row->alamat) > 50 ? substr(htmlspecialchars($row->alamat), 0, 50) . '...' : htmlspecialchars($row->alamat) ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <?php if (has_akses('sales', 'edit')) : ?>
                                                        <a href="<?= site_url('sales/edit/' . $row->id) ?>" class="btn btn-outline-warning btn-sm border-0 mx-1" title="Edit">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <?php if (has_akses('sales', 'delete')) : ?>
                                                        <a href="<?= site_url('sales/hapus/' . $row->id) ?>" class="btn btn-outline-danger btn-sm border-0 mx-1" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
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

<?php $this->load->view('layouts/footer'); ?>
