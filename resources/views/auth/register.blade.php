<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar Akun | MONEA</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #edf3fa;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .register-container {
            width: 100%;
            max-width: 1050px;
            min-height: 650px;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 15px 45px rgba(20, 45, 78, .12);
        }

        /* PANEL BRANDING */
        .register-brand {
            width: 42%;
            background: linear-gradient(145deg, #17478d, #2878d0, #398fe5);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .register-brand::before,
        .register-brand::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }

        .register-brand::before {
            width: 300px;
            height: 300px;
            right: -130px;
            top: -100px;
        }

        .register-brand::after {
            width: 230px;
            height: 230px;
            left: -100px;
            bottom: -80px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 55px;
        }

        .brand-logo i {
            margin-right: 8px;
        }

        .brand-heading {
            font-size: 30px;
            font-weight: 700;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .brand-description {
            color: rgba(255,255,255,.85);
            font-size: 14px;
            line-height: 1.9;
        }

        .brand-illustration {
            text-align: center;
            margin: 35px 0;
        }

        .brand-illustration i {
            font-size: 105px;
            color: rgba(255,255,255,.9);
        }

        .brand-footer {
            color: rgba(255,255,255,.75);
            font-size: 12px;
        }

        /* PANEL FORM */
        .register-form-section {
            width: 58%;
            padding: 40px 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h3 {
            color: #173b65;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: #8793a3;
            font-size: 13px;
            margin: 0;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            color: #34465c;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .input-group {
            height: 45px;
        }

        .input-group-text {
            background: #f5f8fc;
            border: 1px solid #dce5ef;
            border-right: none;
            color: #2878d0;
            border-radius: 8px 0 0 8px;
            min-width: 43px;
            justify-content: center;
        }

        .form-control {
            height: 45px;
            border: 1px solid #dce5ef;
            border-left: none;
            border-radius: 0 8px 8px 0;
            font-size: 12px;
            color: #34465c;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: #2878d0;
        }

        .input-group:focus-within .input-group-text {
            border-color: #2878d0;
            background: #f0f6ff;
        }

        .password-toggle {
            cursor: pointer;
            background: #f5f8fc;
            border: 1px solid #dce5ef;
            border-left: none;
            color: #8391a3;
            padding: 0 13px;
            border-radius: 0 8px 8px 0;
        }

        .password-toggle:hover {
            color: #2878d0;
        }

        .input-group .password-input {
            border-radius: 0;
        }

        .btn-monea {
            height: 46px;
            border: none;
            border-radius: 8px;
            background: #2878d0;
            color: white;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
            box-shadow: 0 5px 12px rgba(40,120,208,.2);
        }

        .btn-monea:hover {
            background: #1d5fa8;
            color: white;
            transform: translateY(-1px);
        }

        .login-link {
            color: #7d8998;
            font-size: 12px;
            margin-top: 23px;
        }

        .login-link a {
            color: #2878d0;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .alert {
            font-size: 12px;
            border-radius: 8px;
        }

        .alert ul {
            padding-left: 18px;
        }

        .copyright-mobile {
            display: none;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .register-container {
                max-width: 520px;
                min-height: auto;
            }

            .register-brand {
                display: none;
            }

            .register-form-section {
                width: 100%;
                padding: 45px 45px;
            }

            .copyright-mobile {
                display: block;
                text-align: center;
                color: #9aa5b1;
                font-size: 11px;
                margin-top: 25px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
                background: #fff;
            }

            .register-container {
                box-shadow: none;
                border-radius: 0;
            }

            .register-form-section {
                padding: 25px 10px;
            }

            .form-heading h3 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <!-- PANEL BRANDING -->
    <div class="register-brand">

        <div class="brand-content">

            <div class="brand-logo">
                <i class="fas fa-wallet"></i> MONEA
            </div>

            <h2 class="brand-heading">
                Mulai Atur Keuanganmu dari Sekarang
            </h2>

            <p class="brand-description">
                Buat akun MONEA dan mulai perjalanan mengelola uang,
                mengatur pengeluaran, serta membangun kebiasaan
                keuangan yang lebih baik.
            </p>

            <div class="brand-illustration">
                <i class="fas fa-chart-pie"></i>
            </div>

        </div>

        <div class="brand-footer">
            Smart Money, Better Future.
        </div>

    </div>

    <!-- FORM PENDAFTARAN -->
    <div class="register-form-section">

        <div class="form-heading">
            <h3>Buat Akun Baru</h3>
            <p>Lengkapi informasi berikut untuk mulai menggunakan MONEA.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle mr-1"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Pendaftaran gagal!</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <!-- Nama -->
            <div class="form-group">
                <label>Nama Lengkap</label>

                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>
                    </div>

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Masukkan nama lengkap"
                           value="{{ old('name') }}"
                           autocomplete="name"
                           required>
                </div>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label>Email</label>

                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </span>
                    </div>

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Masukkan alamat email"
                           value="{{ old('email') }}"
                           autocomplete="email"
                           required>
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label>Password</label>

                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>

                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control password-input"
                           placeholder="Minimal 8 karakter"
                           autocomplete="new-password"
                           required>

                    <div class="input-group-append">
                        <button type="button"
                                class="password-toggle"
                                onclick="togglePassword('password', 'iconPassword')"
                                aria-label="Tampilkan password">
                            <i class="fas fa-eye" id="iconPassword"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-group">
                <label>Konfirmasi Password</label>

                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>

                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           class="form-control password-input"
                           placeholder="Ulangi password"
                           autocomplete="new-password"
                           required>

                    <div class="input-group-append">
                        <button type="button"
                                class="password-toggle"
                                onclick="togglePassword('password_confirmation', 'iconConfirmation')"
                                aria-label="Tampilkan konfirmasi password">
                            <i class="fas fa-eye" id="iconConfirmation"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tombol Daftar -->
            <button type="submit" class="btn btn-monea btn-block mt-4">
                <i class="fas fa-user-plus mr-1"></i>
                Daftar Sekarang
            </button>

        </form>

        <div class="text-center login-link">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </div>

        <div class="copyright-mobile">
            &copy; {{ date('Y') }} MONEA. All rights reserved.
        </div>

    </div>

</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

</body>
</html>