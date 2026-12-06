
@extends('layouts.app')

@section('title', 'Keamanan Akun')
@section('page-title', 'Keamanan Akun')

@section('content')
<div class="container-fluid">

    <div class="mb-3">
        <a href="{{ route('settings.index') }}" class="text-muted">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali ke Pengaturan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        <div class="col-lg-8">

            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-lock mr-2"></i>
                        Ubah Password
                    </h3>
                </div>

                <form action="{{ route('settings.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        <div class="form-group">
                            <label>Password Lama</label>

                            <input type="password"
                                   name="current_password"
                                   class="form-control"
                                   autocomplete="current-password"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   minlength="8"
                                   autocomplete="new-password"
                                   required>

                            <small class="text-muted">
                                Password baru minimal 8 karakter.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   minlength="8"
                                   autocomplete="new-password"
                                   required>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key mr-1"></i>
                            Ubah Password
                        </button>

                        <a href="{{ route('settings.index') }}"
                           class="btn btn-default">
                            Batal
                        </a>
                    </div>

                </form>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-shield-alt text-primary mr-2"></i>
                        Tips Keamanan
                    </h3>
                </div>

                <div class="card-body">
                    <p>
                        <i class="fas fa-check-circle text-success mr-2"></i>
                        Gunakan minimal 8 karakter.
                    </p>

                    <p>
                        <i class="fas fa-check-circle text-success mr-2"></i>
                        Gunakan kombinasi huruf dan angka.
                    </p>

                    <p class="mb-0">
                        <i class="fas fa-check-circle text-success mr-2"></i>
                        Jangan membagikan password kepada orang lain.
                    </p>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
