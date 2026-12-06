
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | MONEA</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background: #edf3fa;
        }

        .login-box {
            width: 400px;
            margin: 8% auto;
        }

        .login-card {
            border-radius: 12px;
            border-top: 4px solid #2878d0;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }

        .brand {
            color: #173b65;
            font-size: 32px;
            font-weight: bold;
        }

        .btn-monea {
            background: #2878d0;
            color: white;
        }

        .btn-monea:hover {
            background: #1d5fa8;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="text-center mb-3">
        <div class="brand">
            <i class="fas fa-wallet"></i> MONEA
        </div>
        <p class="text-muted">Smart Money, Better Future.</p>
    </div>

    <div class="card login-card">

        <div class="card-body login-card-body">

            <h4 class="text-center font-weight-bold mb-2">
                Selamat Datang
            </h4>

            <p class="text-center text-muted mb-4">
                Login untuk mengelola keuanganmu.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.authenticate') }}" method="POST">
                @csrf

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
                               placeholder="Masukkan email"
                               value="{{ old('email') }}"
                               required>
                    </div>
                </div>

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
                               class="form-control"
                               placeholder="Masukkan password"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn btn-monea btn-block">
                    <i class="fas fa-sign-in-alt mr-1"></i>
                    Login
                </button>

            </form>

            <div class="text-center mt-3">
                <small>
                    Belum memiliki akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </small>
            </div>

        </div>
    </div>

    <p class="text-center text-muted">
        <small>&copy; {{ date('Y') }} MONEA</small>
    </p>

</div>

</body>
</html>
