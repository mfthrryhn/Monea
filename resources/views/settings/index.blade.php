```blade
@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')

@section('content')

<style>
    .settings-heading {
        margin-bottom: 22px;
    }

    .settings-heading h5 {
        font-size: 20px;
        font-weight: 700;
        color: #263445;
    }

    .settings-heading p {
        font-size: 13px;
        color: #8994a3;
        margin-bottom: 0;
    }

    .settings-sidebar,
    .settings-content {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.035);
        overflow: hidden;
    }

    .settings-sidebar {
        padding: 15px;
    }

    .settings-menu-title {
        font-size: 11px;
        font-weight: 700;
        color: #9aa5b1;
        text-transform: uppercase;
        letter-spacing: .7px;
        padding: 8px 12px;
        margin-bottom: 7px;
    }

    .settings-menu {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 9px;
        color: #64748b;
        text-decoration: none !important;
        margin-bottom: 5px;
        transition: .2s;
        cursor: pointer;
    }

    .settings-menu:hover {
        background: #f5f8fc;
        color: #2563eb;
    }

    .settings-menu.active {
        background: #eaf2ff;
        color: #2563eb;
        font-weight: 600;
    }

    .settings-menu i {
        width: 20px;
        text-align: center;
        font-size: 15px;
    }

    .settings-menu span {
        font-size: 13px;
    }

    .settings-content {
        min-height: 400px;
    }

    .settings-panel {
        display: none;
    }

    .settings-panel.active {
        display: block;
    }

    .settings-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 21px 24px;
        border-bottom: 1px solid #edf0f4;
    }

    .settings-icon {
        width: 43px;
        height: 43px;
        background: #eaf2ff;
        color: #2563eb;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .settings-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: #263445;
        margin-bottom: 4px;
    }

    .settings-header p {
        font-size: 12px;
        color: #8994a3;
        margin: 0;
    }

    .settings-body {
        padding: 24px;
    }

    .settings-body label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
    }

    .settings-body .form-control {
        height: 42px;
        border-radius: 7px;
        border: 1px solid #dce3ec;
        font-size: 13px;
    }

    .settings-body .form-control:focus {
        border-color: #80aaff;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, .08);
    }

    .settings-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 24px;
        background: #fafbfc;
        border-top: 1px solid #edf0f4;
    }

    .btn-settings-primary {
        background: #2563eb;
        color: #fff;
        border: 1px solid #2563eb;
        border-radius: 7px;
        padding: 9px 17px;
        font-size: 13px;
    }

    .btn-settings-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-settings-secondary {
        background: #fff;
        color: #64748b;
        border: 1px solid #dce3ec;
        border-radius: 7px;
        padding: 9px 17px;
        font-size: 13px;
    }

    .settings-info-item {
        padding: 15px 0;
        border-bottom: 1px solid #edf0f4;
    }

    .settings-info-item:first-child {
        padding-top: 0;
    }

    .settings-info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .settings-info-item small {
        display: block;
        color: #8994a3;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .settings-info-item strong {
        color: #263445;
        font-size: 13px;
    }

    .settings-security {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 16px;
        border: 1px solid #edf0f4;
        border-radius: 9px;
        margin-bottom: 13px;
    }

    .settings-security i {
        color: #2563eb;
        font-size: 18px;
    }

    .settings-security strong {
        display: block;
        color: #263445;
        font-size: 13px;
    }

    .settings-security small {
        color: #8994a3;
        font-size: 11px;
    }

    @media (max-width: 767px) {
        .settings-sidebar {
            margin-bottom: 18px;
        }

        .settings-body {
            padding: 18px;
        }

        .settings-header {
            padding: 18px;
        }

        .settings-footer {
            padding: 15px 18px;
            flex-direction: column;
        }

        .settings-footer .btn {
            width: 100%;
        }
    }
</style>

<div class="container-fluid">

    <div class="settings-heading">
        <h5>Pengaturan</h5>
        <p>Atur profil, keamanan, dan informasi akun MONEA kamu.</p>
    </div>

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Pesan kesalahan --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-1"></i>
            <strong>Periksa kembali data yang dimasukkan.</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="row">

        {{-- MENU PENGATURAN --}}
        <div class="col-lg-3 col-md-4">

            <div class="settings-sidebar">

                <div class="settings-menu-title">
                    Pengaturan Akun
                </div>

                <a href="#" class="settings-menu active" data-panel="profil">
                    <i class="fas fa-user"></i>
                    <span>Profil</span>
                </a>

                <a href="#" class="settings-menu" data-panel="keamanan">
                    <i class="fas fa-lock"></i>
                    <span>Keamanan</span>
                </a>

                <a href="#" class="settings-menu" data-panel="informasi">
                    <i class="fas fa-info-circle"></i>
                    <span>Informasi Akun</span>
                </a>

            </div>

        </div>

        {{-- KONTEN PENGATURAN --}}
        <div class="col-lg-9 col-md-8">

            <div class="settings-content">

                {{-- PANEL PROFIL --}}
                <div class="settings-panel active" id="panel-profil">

                    <div class="settings-header">
                        <div class="settings-icon">
                            <i class="fas fa-user"></i>
                        </div>

                        <div>
                            <h5>Profil Pengguna</h5>
                            <p>Perbarui informasi pribadi akun MONEA kamu.</p>
                        </div>
                    </div>

                    <form action="{{ route('settings.profile') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="settings-body">

                            <div class="form-group">
                                <label for="name">Nama Lengkap</label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}"
                                       placeholder="Masukkan nama lengkap"
                                       required>

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-0">
                                <label for="email">Alamat Email</label>

                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}"
                                       placeholder="Masukkan alamat email"
                                       required>

                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>

                        <div class="settings-footer">
                            <button type="reset" class="btn btn-settings-secondary">
                                <i class="fas fa-undo mr-1"></i>
                                Reset
                            </button>

                            <button type="submit" class="btn btn-settings-primary">
                                <i class="fas fa-save mr-1"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>

                {{-- PANEL KEAMANAN --}}
                <div class="settings-panel" id="panel-keamanan">

                    <div class="settings-header">
                        <div class="settings-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>

                        <div>
                            <h5>Keamanan Akun</h5>
                            <p>Kelola keamanan dan kata sandi akun MONEA.</p>
                        </div>
                    </div>

                    <div class="settings-body">

                        <div class="settings-security">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-key mr-3"></i>

                                <div>
                                    <strong>Kata Sandi</strong>
                                    <small>Ubah kata sandi untuk menjaga keamanan akun.</small>
                                </div>
                            </div>

                            <a href="{{ route('settings.password.index') }}"
                               class="btn btn-settings-primary btn-sm">
                                Kelola
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>

                        <div class="alert alert-light border mb-0">
                            <i class="fas fa-info-circle text-primary mr-1"></i>
                            Gunakan kata sandi yang kuat dan jangan membagikannya
                            kepada orang lain.
                        </div>

                    </div>

                </div>

                {{-- PANEL INFORMASI AKUN --}}
                <div class="settings-panel" id="panel-informasi">

                    <div class="settings-header">
                        <div class="settings-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>

                        <div>
                            <h5>Informasi Akun</h5>
                            <p>Informasi mengenai akun yang terdaftar di MONEA.</p>
                        </div>
                    </div>

                    <div class="settings-body">

                        <div class="settings-info-item">
                            <small>Nama Lengkap</small>
                            <strong>{{ $user->name }}</strong>
                        </div>

                        <div class="settings-info-item">
                            <small>Alamat Email</small>
                            <strong>{{ $user->email }}</strong>
                        </div>

                        <div class="settings-info-item">
                            <small>Terdaftar Sejak</small>
                            <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const menus = document.querySelectorAll('.settings-menu');
        const panels = document.querySelectorAll('.settings-panel');

        menus.forEach(function (menu) {

            menu.addEventListener('click', function (e) {
                e.preventDefault();

                const target = this.getAttribute('data-panel');

                menus.forEach(function (item) {
                    item.classList.remove('active');
                });

                panels.forEach(function (panel) {
                    panel.classList.remove('active');
                });

                this.classList.add('active');

                const selectedPanel = document.getElementById('panel-' + target);

                if (selectedPanel) {
                    selectedPanel.classList.add('active');
                }
            });

        });

        // Jika validasi profil gagal, tampilkan kembali panel profil.
        @if($errors->any())
            document.querySelectorAll('.settings-menu').forEach(function (item) {
                item.classList.remove('active');
            });

            document.querySelectorAll('.settings-panel').forEach(function (panel) {
                panel.classList.remove('active');
            });

            document.querySelector('[data-panel="profil"]').classList.add('active');
            document.getElementById('panel-profil').classList.add('active');
        @endif

    });
</script>

@endsection
```