<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Pilih Cabang</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <?php foreach ($list_cabang as $c): ?>
                    <div class="col-md-4">
                        <div class="card card-outline <?= ($this->session->userdata('id_cabang') == $c->id) ? 'card-primary shadow' : 'card-secondary' ?>">
                            <div class="card-header">
                                <h3 class="card-title"><?= $c->nama_cabang ?></h3>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">ID Cabang: <?= $c->id ?></p>
                                <p><?= $c->alamat_cabang ?? 'Alamat tidak tersedia' ?></p>
                                
                                <?php if ($this->session->userdata('id_cabang') == $c->id): ?>
                                    <button class="btn btn-success btn-block disabled">
                                        <i class="fas fa-check-circle mr-1"></i> Sedang Diakses
                                    </button>
                                <?php else: ?>
                                    <a href="<?= site_url('cabang/switch_cabang/' . $c->id) ?>" class="btn btn-primary btn-block">
                                        <i class="fas fa-sign-in-alt mr-1"></i> Masuk ke Cabang
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>
