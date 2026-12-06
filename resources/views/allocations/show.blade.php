
@extends('layouts.app')

@section('title', 'Detail Alokasi')
@section('page-title', 'Detail Alokasi Bulanan')

@section('content')

@php
    // Nama bulan dalam bahasa Indonesia
    $namaBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $totalAlokasi = $budget->allocations->sum('jumlah_alokasi');
    $totalSaldo = $budget->allocations->sum('saldo');
    $totalTerpakai = $totalAlokasi - $totalSaldo;
    $sisaDana = $budget->total_uang - $totalAlokasi;

    $persentaseAlokasi = $budget->total_uang > 0
        ? min(100, ($totalAlokasi / $budget->total_uang) * 100)
        : 0;
@endphp

<style>
    .detail-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        height: 100%;
    }

    .detail-card .card-body {
        padding: 20px;
    }

    .summary-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 18px;
    }

    .summary-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .summary-value {
        color: #1e293b;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 0;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
    }

    .wallet-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 17px;
    }

    .wallet-row {
        padding: 16px 0;
        border-bottom: 1px solid #edf0f4;
    }

    .wallet-row:last-child {
        border-bottom: none;
    }

    .wallet-name {
        color: #1e293b;
        font-weight: 600;
        font-size: 14px;
    }

    .wallet-info {
        color: #64748b;
        font-size: 12px;
    }

    .progress {
        height: 7px;
        border-radius: 10px;
        background: #edf0f4;
    }

    .progress-bar {
        border-radius: 10px;
    }

    .detail-label {
        color: #64748b;
        font-size: 13px;
    }

    .detail-value {
        color: #1e293b;
        font-size: 14px;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #dcfce7;
        color: #15803d;
    }

    .empty-wallet {
        padding: 35px 15px;
        text-align: center;
        color: #94a3b8;
    }

    .empty-wallet i {
        font-size: 35px;
        margin-bottom: 12px;
    }
</style>

<div class="container-fluid">

    {{-- Tombol kembali dan edit --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('allocations.index') }}"
           class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>

        <a href="{{ route('allocations.edit', $budget->id) }}"
           class="btn btn-primary">
            <i class="fas fa-edit mr-1"></i>
            Edit Alokasi
        </a>
    </div>

    {{-- Informasi periode --}}
    <div class="card card-outline card-primary">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="font-weight-bold mb-1">
                        <i class="fas fa-calendar-alt text-primary mr-2"></i>
                        Alokasi {{ $namaBulan[$budget->bulan] ?? '-' }}
                        {{ $budget->tahun }}
                    </h5>

                    <p class="text-muted mb-0">
                        Rincian pembagian uang bulanan ke setiap dompet.
                    </p>
                </div>

                <span class="status-badge mt-2 mt-md-0">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ ucfirst($budget->status ?? 'Aktif') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Ringkasan keuangan --}}
    <div class="row">

        {{-- Total uang --}}
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="detail-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="summary-icon mr-3"
                             style="background: #dbeafe; color: #2563eb;">
                            <i class="fas fa-wallet"></i>
                        </div>

                        <div>
                            <p class="summary-label">Total Uang Bulanan</p>
                            <h5 class="summary-value">
                                Rp{{ number_format($budget->total_uang, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total alokasi --}}
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="detail-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="summary-icon mr-3"
                             style="background: #dcfce7; color: #16a34a;">
                            <i class="fas fa-chart-pie"></i>
                        </div>

                        <div>
                            <p class="summary-label">Total Dialokasikan</p>
                            <h5 class="summary-value">
                                Rp{{ number_format($totalAlokasi, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total terpakai --}}
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="detail-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="summary-icon mr-3"
                             style="background: #ffedd5; color: #ea580c;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>

                        <div>
                            <p class="summary-label">Total Terpakai</p>
                            <h5 class="summary-value">
                                Rp{{ number_format($totalTerpakai, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sisa uang --}}
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="detail-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="summary-icon mr-3"
                             style="background: #f3e8ff; color: #9333ea;">
                            <i class="fas fa-piggy-bank"></i>
                        </div>

                        <div>
                            <p class="summary-label">Sisa Belum Dialokasikan</p>
                            <h5 class="summary-value">
                                Rp{{ number_format($sisaDana, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        {{-- Daftar dompet --}}
        <div class="col-lg-8 mb-3">
            <div class="card detail-card">
                <div class="card-header bg-white">
                    <h3 class="card-title section-title">
                        <i class="fas fa-wallet text-primary mr-2"></i>
                        Rincian Dompet
                    </h3>
                </div>

                <div class="card-body">

                    @forelse($budget->allocations as $allocation)

                        @php
                            $nominal = $allocation->jumlah_alokasi;
                            $saldo = $allocation->saldo;

                            $terpakai = $nominal - $saldo;

                            $persentase = $nominal > 0
                                ? min(100, max(0, ($terpakai / $nominal) * 100))
                                : 0;

                            $warna = $allocation->category->warna ?? '#2563eb';
                            $icon = $allocation->category->icon ?? 'fas fa-wallet';
                        @endphp

                        <div class="wallet-row">
                            <div class="d-flex justify-content-between align-items-start flex-wrap">

                                <div class="d-flex align-items-center mb-3 mb-md-0">
                                    <div class="wallet-icon mr-3"
                                         style="background: {{ $warna }}20; color: {{ $warna }};">
                                        <i class="{{ $icon }}"></i>
                                    </div>

                                    <div>
                                        <div class="wallet-name">
                                            {{ $allocation->category->nama ?? 'Kategori tidak tersedia' }}
                                        </div>

                                        <div class="wallet-info">
                                            Nominal alokasi:
                                            Rp{{ number_format($nominal, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="text-md-right">
                                    <div class="font-weight-bold text-success">
                                        Rp{{ number_format($saldo, 0, ',', '.') }}
                                    </div>

                                    <div class="wallet-info">
                                        Saldo tersisa
                                    </div>
                                </div>

                            </div>

                            <div class="mt-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">Penggunaan dompet</small>

                                    <small class="font-weight-bold">
                                        {{ number_format($persentase, 1, ',', '.') }}%
                                    </small>
                                </div>

                                <div class="progress">
                                    <div class="progress-bar"
                                         role="progressbar"
                                         style="width: {{ $persentase }}%; background: {{ $warna }};">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-2">
                                    <small class="text-muted">
                                        Terpakai:
                                        Rp{{ number_format($terpakai, 0, ',', '.') }}
                                    </small>

                                    <small class="text-muted">
                                        Alokasi:
                                        Rp{{ number_format($nominal, 0, ',', '.') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                    @empty

                        <div class="empty-wallet">
                            <i class="fas fa-wallet d-block"></i>
                            <h6 class="font-weight-bold">Belum Ada Dompet</h6>
                            <p class="mb-0">
                                Belum ada dompet yang dialokasikan pada periode ini.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>
        </div>

        {{-- Ringkasan alokasi --}}
        <div class="col-lg-4 mb-3">
            <div class="card detail-card">
                <div class="card-header bg-white">
                    <h3 class="card-title section-title">
                        <i class="fas fa-info-circle text-primary mr-2"></i>
                        Ringkasan Alokasi
                    </h3>
                </div>

                <div class="card-body">

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="detail-label">Penggunaan dana</span>

                            <strong class="text-primary">
                                {{ number_format($persentaseAlokasi, 1, ',', '.') }}%
                            </strong>
                        </div>

                        <div class="progress">
                            <div class="progress-bar bg-primary"
                                 style="width: {{ $persentaseAlokasi }}%;">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="detail-label">Total uang</span>

                        <span class="detail-value">
                            Rp{{ number_format($budget->total_uang, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="detail-label">Jumlah dompet</span>

                        <span class="detail-value">
                            {{ $budget->allocations->count() }} Dompet
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="detail-label">Total dialokasikan</span>

                        <span class="detail-value">
                            Rp{{ number_format($totalAlokasi, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="detail-label">Total terpakai</span>

                        <span class="detail-value text-warning">
                            Rp{{ number_format($totalTerpakai, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="detail-label">Total saldo dompet</span>

                        <span class="detail-value text-success">
                            Rp{{ number_format($totalSaldo, 0, ',', '.') }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span class="font-weight-bold">Belum dialokasikan</span>

                        <strong class="text-primary">
                            Rp{{ number_format($sisaDana, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection
