$(document).ready(function() {
    // 1. Handle General Settings Save
    $('#formPengaturan').submit(function(e) {
        e.preventDefault();
        
        let btn = $(this).find('button[type="submit"]');
        let btnHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url: base_url + "pengaturan/simpan",
            type: "POST",
            data: $(this).serialize(),
            dataType: "JSON",
            success: function(res) {
                btn.prop('disabled', false).html(btnHtml);
                if (res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function() {
                btn.prop('disabled', false).html(btnHtml);
                Swal.fire('Error', 'Terjadi kesalahan sistem saat menyimpan data.', 'error');
            }
        });
    });

    // 2. Handle Logo Upload
    $('#input-logo').change(function() {
        if (!this.files[0]) return;
        
        let formData = new FormData($('#formLogo')[0]);
        
        Swal.fire({
            title: 'Sedang Mengunggah...',
            text: 'Mohon tunggu sebentar.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        $.ajax({
            url: base_url + "pengaturan/simpanlogo",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            success: function(res) {
                if (res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // Update preview if possible
                    if (res.logo) {
                        let newSrc = base_url + "uploads/" + res.logo;
                        if ($('#logo-preview').length) {
                            $('#logo-preview').attr('src', newSrc);
                        } else {
                            // If it was a placeholder
                            location.reload(); 
                        }
                    }
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Terjadi kesalahan sistem saat mengunggah logo.', 'error');
            }
        });
    });

    // 3. Handle Cloud Restore
    $('#btnRestoreCloud').click(function() {
        Swal.fire({
            title: 'Konfirmasi Restore Cloud',
            text: "Data lokal saat ini akan ditimpa dengan data terbaru dari server. Lanjutkan?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Tarik Data!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses Restore...',
                    text: 'Mohon tunggu, jangan tutup halaman ini.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                $.ajax({
                    url: base_url + "sync/pull_restore",
                    type: "GET",
                    dataType: "JSON",
                    success: function(res) {
                        if (res.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.message
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: res.message + (res.error ? "\n" + res.error : "")
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan sistem: ' + error
                        });
                    }
                });
            }
        });
    });
});
