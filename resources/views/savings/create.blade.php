
@extends('layouts.app')

@section('title', 'Tambah Target Tabungan')
@section('page-title', 'Tambah Target Tabungan')

@section('content')

<style>
    .saving-form-panel {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.035);
        overflow: hidden;
    }

    .saving-form-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f4;
    }

    .saving-heading-icon {
        width: 42px;
        height: 42px;
        background: #eaf2ff;
        color: #2563eb;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .saving-form-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: #263445;
        margin-bottom: 3px;
    }

    .saving-form-header p {
        font-size: 12px;
        color: #8994a3;
        margin: 0;
    }

    .saving-form-body {
        padding: 22px;
    }

    .saving-form-body .form-control {
        border-radius: 7px;
        border: 1px solid #dce3ec;
        font-size: 13px;
        height: 40px;
    }

    .saving-form-body .input-group-text {
        border-radius: 7px 0 0 7px;
        background: #f8fafc;
        border-color: #dce3ec;
    }

    .saving-form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 22px;
        background: #fafbfc;
        border-top: 1px solid #edf0f4;
    }

    .btn-saving-primary {
        background: #2563eb;
        border: 1px solid #2563eb;
        color: #fff;
        border-radius: 7px;
        padding: 9px 17px;
        font-size: 13px;
    }

    .btn-saving-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-saving-secondary {
        background: #fff;
        border: 1px solid #dce3ec;
        color: #64748b;
        border-radius: 7px;
        padding: 9px 17px;
        font-size: 13px;
    }

    .btn-saving-secondary:hover {
        background: #f1f5f9;
        color: #334155;
    }

    @media (max-width: 576px) {
        .saving-form-footer {
            gap: 10px;
        }

        .saving-form-footer .btn {
            flex: 1;
        }
    }
</style>

<div class="container-fluid">

    {{-- Header halaman --}}
    <div class="mb-4">
        <h5 class="font-weight-bold mb-1">
            Buat Target Tabungan Baru
        </h5>

        <p class="text-muted mb-0">
            Tentukan tujuan keuangan dan rencanakan tabunganmu.
        </p>
    </div>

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
        {{-- Form menggunakan seluruh lebar halaman --}}
        <div class="col-12">

            <div class="saving-form-panel">

                {{-- Header form --}}
                <div class="saving-form-header">
                    <div class="saving-heading-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>

                    <div>
                        <h5>Informasi Target Tabungan</h5>
                        <p>Lengkapi informasi untuk membuat target tabungan baru.</p>
                    </div>
                </div>

                <form action="{{ route('savings.store') }}" method="POST">
                    @csrf

                    <div class="saving-form-body">

                        {{-- Nama target --}}
                        <div class="form-group">
                            <label for="nama_target">
                                Nama Target
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nama_target"
                                   id="nama_target"
                                   class="form-control @error('nama_target') is-invalid @enderror"
                                   value="{{ old('nama_target') }}"
                                   placeholder="Contoh: Beli Laptop Baru"
                                   maxlength="255"
                                   required>

                            @error('nama_target')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Berikan nama yang mudah diingat untuk target tabunganmu.
                            </small>
                        </div>

                        {{-- Nominal target --}}
                        <div class="form-group">
                            <label for="target_nominal">
                                Nominal Target (Rupiah)
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text font-weight-bold">
                                        Rp
                                    </span>
                                </div>

                                <input type="number"
                                       name="target_nominal"
                                       id="target_nominal"
                                       class="form-control @error('target_nominal') is-invalid @enderror"
                                       value="{{ old('target_nominal') }}"
                                       min="1"
                                       step="1"
                                       placeholder="Contoh: 5000000"
                                       required>

                                @error('target_nominal')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <small class="text-muted">
                                Masukkan jumlah uang yang ingin kamu kumpulkan.
                            </small>
                        </div>

                        {{-- Tanggal target --}}
                        <div class="form-group mb-0">
                            <label for="tanggal_target">
                                Tanggal Target
                            </label>

                            <input type="date"
                                   name="tanggal_target"
                                   id="tanggal_target"
                                   class="form-control @error('tanggal_target') is-invalid @enderror"
                                   value="{{ old('tanggal_target') }}"
                                   min="{{ date('Y-m-d') }}">

                            @error('tanggal_target')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Tentukan batas waktu pencapaian target. Bagian ini boleh dikosongkan.
                            </small>
                        </div>

                    </div>

                    {{-- Tombol aksi --}}
                    <div class="saving-form-footer">

                        <a href="{{ route('savings.index') }}"
                           class="btn btn-saving-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-saving-primary">
                            <i class="fas fa-save mr-1"></i>
                            Simpan Target
                        </button>

                    </div>

                </form>

            </div>



        </div>
    </div>

</div>

@endsection