<?php
$data['title'] = 'Profil';
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold"><i class="fas fa-user-circle mr-2"></i> Profil Saya</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <!-- Profile Image -->
                    <div class="card card-primary card-outline shadow-sm border-0" style="border-radius: 15px;">
                        <div class="card-body box-profile">
                            <div class="text-center mb-3">
                                <img class="profile-user-img img-fluid img-circle shadow-sm"
                                    src="<?= base_url('assets/adminlte/img/avatar5.png') ?>"
                                    alt="User profile picture" style="border: 3px solid #fff;">
                            </div>

                            <h3 class="profile-username text-center font-weight-bold">
                                <?= htmlspecialchars($user['nama']) ?></h3>
                            <p class="text-muted text-center"><?= htmlspecialchars($user['role']) ?></p>

                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item border-0">
                                    <b>Username</b> <a
                                        class="float-right text-primary"><?= htmlspecialchars($user['username']) ?></a>
                                </li>
                                <li class="list-group-item border-0">
                                    <b>Status</b> <a class="float-right"><span
                                            class="badge badge-success">Aktif</span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card shadow-sm border-0" style="border-radius: 15px;">
                        <div class="card-header bg-white pt-4 border-0">
                            <h5 class="card-title font-weight-bold text-dark">Update Informasi Akun</h5>
                        </div>
                        <div class="card-body pb-4">
                            <form id="formProfile">
                                <div class="form-group row">
                                    <label for="nama" class="col-sm-3 col-form-label">Nama Lengkap</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="nama" name="nama"
                                            value="<?= htmlspecialchars($user['nama']) ?>" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="username" class="col-sm-3 col-form-label">Username</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="username" name="username"
                                            value="<?= htmlspecialchars($user['username']) ?>" required>
                                    </div>
                                </div>

                                <hr class="my-4">
                                <div class="alert alert-info py-2" style="border-radius: 10px;">
                                    <small><i class="fas fa-info-circle mr-1"></i> Kosongkan password jika tidak ingin
                                        diubah.</small>
                                </div>

                                <div class="form-group row">
                                    <label for="password" class="col-sm-3 col-form-label">Password Baru</label>
                                    <div class="col-sm-9">
                                        <input type="password" class="form-control" id="password" name="password"
                                            placeholder="Masukkan password baru">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="konfirmasi_password" class="col-sm-3 col-form-label">Konfirmasi
                                        Password</label>
                                    <div class="col-sm-9">
                                        <input type="password" class="form-control" id="konfirmasi_password"
                                            name="konfirmasi_password" placeholder="Ulangi password baru">
                                    </div>
                                </div>

                                <div class="form-group row mt-4">
                                    <div class="offset-sm-3 col-sm-9">
                                        <button type="submit" class="btn btn-primary px-4 shadow-sm" id="btnSubmit">
                                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php $this->load->view('layouts/footer'); ?>

<script>
    $(document).ready(function () {
        $('#formProfile').submit(function (e) {
            e.preventDefault();

            const password = $('#password').val();
            const konfirmasi = $('#konfirmasi_password').val();

            if (password !== '' && password !== konfirmasi) {
                Swal.fire('Gagal', 'Konfirmasi password tidak cocok', 'error');
                return;
            }

            $('#btnSubmit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...');

            $.ajax({
                url: "<?= site_url('profile/update') ?>",
                type: "POST",
                data: $(this).serialize(),
                dataType: "JSON",
                success: function (res) {
                    $('#btnSubmit').prop('disabled', false).html('<i class="fas fa-save mr-2"></i> Simpan Perubahan');
                    if (res.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal', res.message, 'error');
                    }
                },
                error: function () {
                    $('#btnSubmit').prop('disabled', false).html('<i class="fas fa-save mr-2"></i> Simpan Perubahan');
                    Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
                }
            });
        });
    });
</script>