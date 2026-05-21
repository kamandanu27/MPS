<?php
$data['title'] = 'Tambah Sales';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<style>
    .preview-container {
        position: relative;
        overflow: hidden;
        background: #f4f6f9;
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        min-height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    #ktp-preview {
        max-width: 100%;
        transition: transform 0.3s ease;
        cursor: grab;
    }
    .preview-controls {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0,0,0,0.5);
        padding: 5px 15px;
        border-radius: 20px;
        z-index: 10;
        display: none;
    }
    .preview-controls button {
        background: transparent;
        border: none;
        color: white;
        margin: 0 5px;
        font-size: 18px;
    }
    .preview-controls button:hover {
        color: #007bff;
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Sales Baru</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <form action="<?= site_url('sales/simpan') ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                    <!-- Preview Section -->
                    <div class="col-md-6 col-12">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Preview KTP</h3>
                            </div>
                            <div class="card-body p-2">
                                <div class="form-group">
                                    <label>Pilih Foto KTP</label>
                                    <input type="file" name="foto_ktp" id="foto_ktp" class="form-control" accept="image/*" required onchange="previewImage(this)">
                                </div>
                                <div class="preview-container">
                                    <img id="ktp-preview" src="" alt="Silahkan pilih file KTP">
                                    <div class="preview-controls" id="preview-controls">
                                        <button type="button" onclick="zoomIn()" title="Zoom In"><i class="fa fa-search-plus"></i></button>
                                        <button type="button" onclick="zoomOut()" title="Zoom Out"><i class="fa fa-search-minus"></i></button>
                                        <button type="button" onclick="rotateLeft()" title="Rotate Left"><i class="fa fa-undo"></i></button>
                                        <button type="button" onclick="rotateRight()" title="Rotate Right"><i class="fa fa-redo"></i></button>
                                        <button type="button" onclick="resetPreview()" title="Reset"><i class="fa fa-sync"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Input Section -->
                    <div class="col-md-6 col-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Data Biodata</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>NIK</label>
                                    <input type="text" name="nik" class="form-control" placeholder="Masukkan NIK dari KTP" required maxlength="16">
                                </div>
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Sesuai KTP" required>
                                </div>
                                <div class="form-group">
                                    <label>No HP</label>
                                    <input type="text" name="no_hp" class="form-control" placeholder="Masukkan No HP Aktif" required>
                                </div>
                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="4" placeholder="Masukkan Alamat Lengkap Sesuai KTP" required></textarea>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary float-right"><i class="fa fa-save"></i> Simpan Data</button>
                                <a href="<?= site_url('sales') ?>" class="btn btn-default float-right mr-2">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
    let scale = 1;
    let rotation = 0;
    const img = document.getElementById('ktp-preview');
    const controls = document.getElementById('preview-controls');

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                controls.style.display = 'block';
                resetPreview();
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function updateTransform() {
        img.style.transform = `scale(${scale}) rotate(${rotation}deg)`;
    }

    function zoomIn() {
        scale += 0.1;
        updateTransform();
    }

    function zoomOut() {
        if (scale > 0.2) {
            scale -= 0.1;
            updateTransform();
        }
    }

    function rotateRight() {
        rotation += 90;
        updateTransform();
    }

    function rotateLeft() {
        rotation -= 90;
        updateTransform();
    }

    function resetPreview() {
        scale = 1;
        rotation = 0;
        updateTransform();
    }
</script>

<?php $this->load->view('layouts/footer'); ?>
