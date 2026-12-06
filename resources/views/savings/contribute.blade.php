
@extends('layouts.app')

@section('title', 'Tambah Setoran')
@section('page-title', 'Tambah Setoran Tabungan')

@section('content')

<style>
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

    .btn-saving-primary:disabled {
        background: #93b4f5;
        border-color: #93b4f5;
        color: #fff;
        cursor: not-allowed;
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

    .btn-saving-warning {
        background: #fff7e8;
        border: 1px solid #f5d9a8;
        color: #b7791f;
        border-radius: 7px;
        padding: 7px 13px;
        font-size: 12px;
    }

    .btn-saving-warning:hover {
        background: #ffedcc;
        color: #925f12;
    }

    .saving-form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 22px;
        background: #fafbfc;
        border-top: 1px solid #edf0f4;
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

    @php
        $target = (float) $goal->target_nominal;
        $terkumpul = (float) $goal->terkumpul;
        $sisa = max(0, $target - $terkumpul);

        $persentase = $target > 0
            ? min(100, ($terkumpul / $target) * 100)
            : 0;
    @endphp

    {{-- Header halaman --}}
    <div class="mb-4">
        <h5 class="font-weight-bold mb-1">
            Tambah Setoran Tabungan
        </h5>

        <p class="text-muted mb-0">
            Tambahkan uang dari dompetmu untuk mencapai target keuangan.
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

        {{-- Form setoran --}}
        <div class="col-12">

            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-piggy-bank mr-2 text-primary"></i>
                        Form Setoran Tabungan
                    </h3>
                </div>

                <form action="{{ route('savings.contribute', $goal->id) }}"
                      method="POST">

                    @csrf

                    <div class="card-body">

                        {{-- Informasi target --}}
                        <div class="alert alert-light border mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        Target Tabungan
                                    </small>

                                    <h5 class="font-weight-bold mb-0">
                                        {{ $goal->nama_target }}
                                    </h5>
                                </div>

                                <i class="fas fa-bullseye fa-2x text-primary"></i>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted">
                                    Terkumpul
                                </small>

                                <strong class="text-success">
                                    Rp {{ number_format($terkumpul, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted">
                                    Target
                                </small>

                                <strong>
                                    Rp {{ number_format($target, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-success"
                                     style="width: {{ $persentase }}%;">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <small class="text-muted">
                                    {{ number_format($persentase, 1) }}% tercapai
                                </small>

                                <small class="font-weight-bold text-primary">
                                    Sisa Rp {{ number_format($sisa, 0, ',', '.') }}
                                </small>
                            </div>
                        </div>

                        {{-- Pilih dompet --}}
                        <div class="form-group">
                            <label for="allocation_id">
                                Dompet Sumber
                                <span class="text-danger">*</span>
                            </label>

                            <select name="allocation_id"
                                    id="allocation_id"
                                    class="form-control @error('allocation_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    -- Pilih Dompet --
                                </option>

                                @foreach($wallets as $wallet)
                                    <option value="{{ $wallet->id }}"
                                            data-saldo="{{ $wallet->saldo }}"
                                            {{ old('allocation_id') == $wallet->id ? 'selected' : '' }}>

                                        {{ $wallet->category->nama }}
                                        (Rp {{ number_format($wallet->saldo, 0, ',', '.') }})

                                    </option>
                                @endforeach

                            </select>

                            @error('allocation_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Saldo dompet yang dipilih akan dikurangi sesuai nominal setoran.
                            </small>
                        </div>

                        {{-- Nominal setoran --}}
                        <div class="form-group">
                            <label for="nominal">
                                Nominal Setoran (Rupiah)
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text font-weight-bold">
                                        Rp
                                    </span>
                                </div>

                                <input type="number"
                                       name="nominal"
                                       id="nominal"
                                       class="form-control @error('nominal') is-invalid @enderror"
                                       value="{{ old('nominal') }}"
                                       min="1"
                                       max="{{ $sisa }}"
                                       step="1"
                                       placeholder="Masukkan nominal setoran"
                                       required>

                                @error('nominal')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <small class="text-muted">
                                Setoran maksimal Rp {{ number_format($sisa, 0, ',', '.') }}.
                            </small>

                            <div id="saldo-info" class="text-muted small mt-1">
                                Pilih dompet untuk melihat saldo yang tersedia.
                            </div>
                        </div>

                        {{-- Tanggal setoran --}}
                        <div class="form-group">
                            <label for="tanggal">
                                Tanggal Setoran
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal"
                                   id="tanggal"
                                   class="form-control @error('tanggal') is-invalid @enderror"
                                   value="{{ old('tanggal', date('Y-m-d')) }}"
                                   max="{{ date('Y-m-d') }}"
                                   required>

                            @error('tanggal')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Keterangan --}}
                        <div class="form-group">
                            <label for="keterangan">
                                Keterangan
                                <span class="text-muted font-weight-normal">
                                    (Opsional)
                                </span>
                            </label>

                            <textarea name="keterangan"
                                      id="keterangan"
                                      class="form-control"
                                      rows="3"
                                      maxlength="255"
                                      placeholder="Contoh: Setoran tabungan bulan Desember">{{ old('keterangan') }}</textarea>
                        </div>

                        {{-- Peringatan jika dompet kosong --}}
                        @if($wallets->isEmpty())
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                <strong>Dompet belum tersedia.</strong>

                                <p class="mb-2 mt-1 small">
                                    Buat alokasi bulanan terlebih dahulu agar dapat melakukan setoran.
                                </p>

                                <a href="{{ route('allocations.index') }}"
                                   class="btn btn-saving-warning">
                                    <i class="fas fa-wallet mr-1"></i>
                                    Kelola Alokasi
                                </a>
                            </div>
                        @endif

                    </div>

                    {{-- Tombol aksi --}}
                    <div class="saving-form-footer">

                        <a href="{{ route('savings.show', $goal->id) }}"
                           class="btn btn-saving-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali
                        </a>

                        <button type="submit"
                                class="btn btn-saving-primary"
                                {{ $wallets->isEmpty() || $sisa <= 0 ? 'disabled' : '' }}>
                            <i class="fas fa-save mr-1"></i>
                            Simpan Setoran
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    // Menampilkan saldo sesuai dompet yang dipilih
    document.addEventListener('DOMContentLoaded', function () {

        const walletSelect = document.getElementById('allocation_id');
        const nominalInput = document.getElementById('nominal');
        const saldoInfo = document.getElementById('saldo-info');

        function updateSaldoInfo() {

            const selectedOption = walletSelect.options[walletSelect.selectedIndex];

            if (!selectedOption || !selectedOption.value) {
                saldoInfo.textContent = 'Pilih dompet untuk melihat saldo yang tersedia.';
                nominalInput.removeAttribute('data-saldo');
                return;
            }

            const saldo = Number(selectedOption.dataset.saldo || 0);

            nominalInput.dataset.saldo = saldo;

            saldoInfo.textContent = 'Saldo tersedia: Rp ' +
                saldo.toLocaleString('id-ID');
        }

        walletSelect.addEventListener('change', updateSaldoInfo);

        updateSaldoInfo();
    });
</script>
@endpush
