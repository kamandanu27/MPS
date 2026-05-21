<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | MPOS-PRO </title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css') ?>">
    <!-- SweetAlert2 Style -->
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/sweetalert2/sweetalert2.min.css') ?>">

    <style>
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --dark-bg: #1e2b3c;
            --accent: #00b3ff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --glass: rgba(255, 255, 255, 0.95);
        }

        * {
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            height: 600px;
            padding: 20px;
            display: flex;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            display: flex;
            width: 100%;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Left Side: Info Section */
        .login-info {
            flex: 1.2;
            background: linear-gradient(45deg, var(--dark-bg) 0%, #2c3e50 100%);
            padding: 60px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-info::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: rgba(0, 179, 255, 0.1);
            border-radius: 50%;
            filter: blur(80px);
        }

        .info-content {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            max-height: 80px;
            margin-bottom: 30px;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.2));
        }

        .info-content h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
            background: linear-gradient(to right, #fff, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .info-content p {
            font-size: 16px;
            opacity: 0.8;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: 500;
        }

        .feature-icon {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--accent);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Right Side: Form Section */
        .login-form-side {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }

        .form-header {
            margin-bottom: 40px;
        }

        .form-header h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 10px 0;
        }

        .form-header p {
            color: var(--text-muted);
            margin: 0;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            transition: color 0.3s;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            font-size: 15px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            transition: all 0.3s;
            color: var(--text-main);
            outline: none;
        }

        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
        }

        .form-input:focus+.input-icon {
            color: var(--primary);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 123, 255, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            box-shadow: none;
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            cursor: pointer;
            padding: 5px;
        }

        .copyright {
            margin-top: 40px;
            font-size: 13px;
            color: var(--text-muted);
            text-align: center;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .login-container {
                height: auto;
                flex-direction: column;
            }

            .login-card {
                flex-direction: column;
            }

            .login-info {
                padding: 40px;
                flex: none;
            }

            .login-form-side {
                padding: 40px;
            }

            .info-content h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Left Side -->
            <div class="login-info">
                <div class="info-content">
                    <?php if (!empty($pengaturan->logo)): ?>
                        <img src="<?= base_url('uploads/' . $pengaturan->logo) ?>" class="brand-logo" alt="Logo">
                    <?php else: ?>
                        <div style="font-size: 50px; color: var(--accent); margin-bottom: 20px;">
                            <i class="fas fa-cash-register"></i>
                        </div>
                    <?php endif; ?>

                    <h2>MPOS-Pro</h2>
                    <p>Sistem Point of Sale (POS) Modern yang terintegrasi, cepat, dan aman untuk mendukung pertumbuhan
                        bisnis Anda.</p>

                    <ul class="feature-list">
                        <li class="feature-item">
                            <div class="feature-icon"><i class="fas fa-store"></i></div>
                            Sistem Multi Toko
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                            Pengelolaan Transaksi yang Stabil & Aman
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon"><i class="fas fa-sync"></i></div>
                            Mendukung Operasional Offline dan Online
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Side -->
            <div class="login-form-side">
                <div class="form-header">
                    <h3>Selamat Datang</h3>
                    <p>Silakan masuk ke akun Anda</p>
                </div>

                <form id="formLogin">
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" id="username" class="form-input" placeholder="Username" required
                                autofocus autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password" class="form-input" placeholder="••••••••" required>
                            <span class="password-toggle" onclick="togglePass()">
                                <i class="fas fa-eye" id="eye-icon"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" id="btnSubmit" class="btn-submit">
                        <i class="fas fa-sign-in-alt mr-2"></i> MASUK KE SISTEM
                    </button>
                </form>

                <div class="copyright">
                    &copy; <?= date('Y') ?> MPOS-Pro
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= base_url('assets/adminlte/plugins/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/adminlte/plugins/sweetalert2/sweetalert2.all.min.js') ?>"></script>

    <script>
        function togglePass() {
            const p = document.getElementById('password');
            const i = document.getElementById('eye-icon');
            if (p.type === 'password') {
                p.type = 'text';
                i.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                p.type = 'password';
                i.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        $('#formLogin').on('submit', function (e) {
            e.preventDefault();
            const b = $('#btnSubmit');

            $.ajax({
                url: "<?= base_url('auth/proses_login') ?>",
                method: 'POST',
                data: {
                    username: $('#username').val(),
                    password: $('#password').val()
                },
                dataType: 'json',
                beforeSend: function () {
                    b.attr('disabled', true).html('<i class="fas fa-circle-notch fa-spin mr-2"></i> MEMPROSES...');
                },
                success: function (res) {
                    if (res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Selamat datang kembali!',
                            showConfirmButton: false,
                            timer: 1500,
                            heightAuto: false
                        }).then(() => {
                            window.location.href = "<?= base_url('dashboard') ?>";
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: res.message,
                            confirmButtonColor: '#1e2b3c',
                            heightAuto: false
                        });
                        b.attr('disabled', false).html('<i class="fas fa-sign-in-alt mr-2"></i> MASUK KE SISTEM');
                        $('#password').val('');
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Masalah',
                        text: 'Koneksi terganggu. Silakan coba lagi.',
                        confirmButtonColor: '#1e2b3c',
                        heightAuto: false
                    });
                    b.attr('disabled', false).html('<i class="fas fa-sign-in-alt mr-2"></i> MASUK KE SISTEM');
                }
            });
        });
    </script>
</body>

</html>