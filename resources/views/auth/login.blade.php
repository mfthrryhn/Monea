<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | MONEA</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f3f6fc;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(20, 45, 78, .10);
        }

        /* Panel kiri */
        .login-illustration {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 620px;
            padding: 42px;
            overflow: hidden;
            color: white;
            background: linear-gradient(145deg, #123b78, #2878d0);
        }

        .login-illustration::before {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            top: -120px;
            right: -110px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }

        .login-illustration::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            bottom: -130px;
            left: -90px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }

        .illustration-content {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.2);
            font-size: 22px;
        }

        .illustration-main {
            margin-top: 80px;
        }

        .illustration-main h1 {
            font-size: 34px;
            font-weight: 800;
            line-height: 1.4;
            margin-bottom: 18px;
        }

        .illustration-main p {
            color: rgba(255,255,255,.82);
            font-size: 14px;
            line-height: 1.9;
            max-width: 390px;
        }

        .illustration-graphic {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 170px;
            margin-top: 25px;
        }

        .graphic-wallet {
            width: 155px;
            height: 115px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.25);
            font-size: 65px;
            box-shadow: 0 15px 35px rgba(0,0,0,.12);
            transform: rotate(-8deg);
        }

        .graphic-circle {
            position: absolute;
            width: 195px;
            height: 195px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
        }

        .illustration-footer {
            position: relative;
            z-index: 2;
            color: rgba(255,255,255,.7);
            font-size: 11px;
        }

        /* Panel kanan */
        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 48px;
        }

        .login-form-content {
            width: 100%;
            max-width: 370px;
        }

        .mobile-brand {
            display: none;
        }

        .login-heading {
            margin-bottom: 32px;
        }

        .login-heading h2 {
            color: #142d4e;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .login-heading p {
            color: #8491a5;
            font-size: 13px;
            margin-bottom: 0;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            color: #34445c;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-group {
            height: 49px;
            border: 1px solid #dfe6f0;
            border-radius: 10px;
            overflow: hidden;
            transition: .2s;
        }

        .input-group:focus-within {
            border-color: #2878d0;
            box-shadow: 0 0 0 3px rgba(40,120,208,.10);
        }

        .input-group-prepend,
        .input-group-append {
            display: flex;
        }

        .input-group-text {
            border: none;
            background: #fff;
            color: #91a0b5;
            padding: 0 15px;
        }

        .form-control {
            height: 49px;
            border: none;
            box-shadow: none !important;
            color: #263449;
            font-size: 13px;
            padding-left: 0;
        }

        .form-control:focus {
            border: none;
        }

        .form-control::placeholder {
            color: #aab5c4;
        }

        .password-toggle {
            cursor: pointer;
            border: none;
            background: #fff;
            color: #91a0b5;
            padding: 0 15px;
            outline: none !important;
        }

        .password-toggle:hover {
            color: #2878d0;
        }

        .btn-monea {
            height: 49px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(110deg, #1d5fa8, #2878d0);
            color: white;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 5px 14px rgba(40,120,208,.20);
            transition: .2s;
        }

        .btn-monea:hover {
            color: white;
            background: linear-gradient(110deg, #174b8a, #1d66ba);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(40,120,208,.25);
        }

        .register-text {
            color: #8491a5;
            font-size: 12px;
        }

        .register-text a {
            color: #2878d0;
            font-weight: 600;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .login-copyright {
            color: #a0aabb;
            font-size: 11px;
            text-align: center;
            margin-top: 38px;
        }

        .alert {
            border-radius: 9px;
            font-size: 12px;
        }

        /* Responsif */
        @media (max-width: 850px) {
            .login-container {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .login-illustration {
                min-height: auto;
                padding: 27px 30px;
            }

            .illustration-main {
                margin-top: 30px;
            }

            .illustration-main h1 {
                font-size: 25px;
                margin-bottom: 8px;
            }

            .illustration-main p {
                font-size: 12px;
                margin-bottom: 0;
            }

            .illustration-graphic {
                display: none;
            }

            .illustration-footer {
                margin-top: 25px;
            }

            .login-form-panel {
                padding: 38px 35px;
            }
        }

        @media (max-width: 480px) {
            .login-wrapper {
                padding: 15px;
                align-items: flex-start;
            }

            .login-container {
                border-radius: 16px;
                margin-top: 15px;
            }

            .login-illustration {
                padding: 24px;
            }

            .brand-logo {
                font-size: 23px;
            }

            .brand-icon {
                width: 42px;
                height: 42px;
                font-size: 19px;
            }

            .illustration-main {
                margin-top: 25px;
            }

            .illustration-main h1 {
                font-size: 22px;
            }

            .login-form-panel {
                padding: 32px 23px;
            }

            .login-heading h2 {
                font-size: 24px;
            }

            .login-copyright {
                margin-top: 28px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-container">

        {{-- Panel ilustrasi --}}
        <div class="login-illustration">

            <div class="illustration-content">

                <div class="brand-logo">
                    <div class="brand-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    MONEA
                </div>

                <div class="illustration-main">
                    <h1>
                        Kelola Uangmu,<br>
                        Wujudkan Masa Depanmu.
                    </h1>

                    <p>
                        Atur anggaran, pantau pengeluaran, dan capai
                        target tabungan dengan lebih mudah bersama MONEA.
                    </p>

                    <div class="illustration-graphic">
                        <div class="graphic-circle"></div>

                        <div class="graphic-wallet">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>

            </div>

            <div class="illustration-footer">
                Smart Money, Better Future.
            </div>

        </div>

        {{-- Panel login --}}
        <div class="login-form-panel">

            <div class="login-form-content">

                <div class="login-heading">
                    <h2>Selamat Datang 👋</h2>

                    <p>
                        Silakan masuk untuk melanjutkan ke akun MONEA kamu.
                    </p>
                </div>

                {{-- Notifikasi --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle mr-1"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Form login --}}
                <form action="{{ route('login.authenticate') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="email">Alamat Email</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Masukkan email kamu"
                                   value="{{ old('email') }}"
                                   autocomplete="email"
                                   required
                                   autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required>

                            <div class="input-group-append">
                                <button type="button"
                                        class="password-toggle"
                                        id="togglePassword"
                                        aria-label="Tampilkan password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-monea btn-block mt-4">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Masuk ke MONEA
                    </button>

                </form>

                <div class="text-center mt-4 register-text">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>

                <div class="login-copyright">
                    &copy; {{ date('Y') }} MONEA. Smart Money, Better Future.
                </div>

            </div>

        </div>

    </div>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.innerHTML = isPassword
            ? '<i class="fas fa-eye-slash"></i>'
            : '<i class="fas fa-eye"></i>';

        this.setAttribute(
            'aria-label',
            isPassword ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
</script>

</body>
</html>