
@extends('layouts.app')

@section('title', 'Detail Alokasi')
@section('page-title', 'Detail Alokasi Bulanan')

@section('content')

@php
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

    $totalAlokasi = (float) $budget->allocations->sum('jumlah_alokasi');
    $totalSaldo = (float) $budget->allocations->sum('saldo');

    $totalTerpakai = max(0, $totalAlokasi - $totalSaldo);

    /*
     * Saldo yang belum dialokasikan merupakan sisa dari dana
     * anggaran awal setelah dikurangi seluruh alokasi.
     */
    $sisaDana = max(0, (float) $budget->total_uang - $totalAlokasi);

    $persentaseAlokasi = $budget->total_uang > 0
        ? min(100, ($totalAlokasi / $budget->total_uang) * 100)
        : 0;

    $persentasePenggunaan = $totalAlokasi > 0
        ? min(100, ($totalTerpakai / $totalAlokasi) * 100)
        : 0;

    $isAktif = ($budget->status ?? 'aktif') === 'aktif';
@endphp

<style>
    .detail-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        height: 100%;
        overflow: hidden;
    }

    .detail-card .card-body {
        padding: 20px;
    }

    .detail-card .card-header {
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .summary-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 18px;
        flex-shrink: 0;
    }

    .summary-label {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .summary-value {
        color: #1e293b;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 0;
        word-break: break-word;
    }

    .section-title {
        font-size: 15px;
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
        padding: 17px 0;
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
        font-size: 13px;
        font-weight: 600;
        text-align: right;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-aktif {
        background: #dcfce7;
        color: #15803d;
    }

    .status-selesai {
        background: #e2e8f0;
        color: #475569;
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

    .btn-detail-back,
    .btn-detail-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .btn-detail-back {
        color: #475569 !important;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .btn-detail-back:hover {
        background: #e2e8f0;
        color: #334155 !important;
    }

    .btn-detail-edit {
        color: #fff !important;
        background: #2563eb;
        border: 1px solid #2563eb;
    }

    .btn-detail-edit:hover {
        color: #fff !important;
        background: #1d4ed8;
    }

    .period-card {
        border: 1px solid #dbeafe;
        border-radius: 12px;
        background: #fff;
        overflow: hidden;
    }

    .period-card .card-body {
        padding: 20px;
    }

    .saldo-note {
        padding: 13px 15px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 9px;
        color: #1e40af;
        font-size: 12px;
    }

    @media (max-width: 575px) {
        .summary-value {
            font-size: 17px;
        }

        .detail-card .card-body {
            padding: 15px;
        }
    }
</style>

<div class="container-fluid">

    {{-- TOMBOL AKSI --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

        <a href="{{ route('allocations.index') }}"
           class="btn-detail-back">

            <i class="fas fa-arrow-left"></i>
            Kembali

        </a>

        @if($isAktif)
            <a href="{{ route('allocations.edit', $budget->id) }}"
               class="btn-detail-edit">

                <i class="fas fa-edit"></i>
                Edit Alokasi

            </a>
        @endif

    </div>

    {{-- INFORMASI PERIODE --}}
    <div class="period-card mb-3">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>
                    <h5 class="font-weight-bold mb-1">
                        <i class="fas fa-calendar-alt text-primary mr-2"></i>
                        Alokasi {{ $namaBulan[$budget->bulan] ?? '-' }}
                        {{ $budget->tahun }}
                    </h5>

                    <p class="text-muted mb-0" style="font-size:13px;">
                        Rincian pembagian Saldo Utama ke setiap dompet.
                    </p>
                </div>

                <span class="status-badge mt-2 mt-md-0 {{ $isAktif ? 'status-aktif' : 'status-selesai' }}">

                    @if($isAktif)
                        <i class="fas fa-check-circle mr-1"></i>
                        Aktif
                    @else
                        <i class="fas fa-lock mr-1"></i>
                        Selesai
                    @endif

                </span>

            </div>

        </div>

    </div>

    {{-- RINGKASAN KEUANGAN --}}
    <div class="row">

        {{-- DANA ANGGARAN --}}
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="detail-card">
                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon mr-3"
                             style="background:#dbeafe; color:#2563eb;">
                            <i class="fas fa-wallet"></i>
                        </div>

                        <div>
                            <p class="summary-label">Dana Anggaran</p>

                            <h5 class="summary-value">
                                Rp{{ number_format($budget->total_uang, 0, ',', '.') }}
                            </h5>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- TOTAL ALOKASI --}}
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="detail-card">
                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon mr-3"
                             style="background:#dbeafe; color:#2563eb;">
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

        {{-- TOTAL TERPAKAI --}}
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="detail-card">
                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon mr-3"
                             style="background:#ffedd5; color:#ea580c;">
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

        {{-- SALDO DOMPET --}}
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="detail-card">
                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon mr-3"
                             style="background:#dcfce7; color:#16a34a;">
                            <i class="fas fa-piggy-bank"></i>
                        </div>

                        <div>
                            <p class="summary-label">Sisa Saldo Dompet</p>

                            <h5 class="summary-value">
                                Rp{{ number_format($totalSaldo, 0, ',', '.') }}
                            </h5>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="row">

        {{-- RINCIAN DOMPET --}}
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
                            $nominal = (float) $allocation->jumlah_alokasi;
                            $saldo = (float) $allocation->saldo;

                            $terpakai = max(0, $nominal - $saldo);

                            $persentase = $nominal > 0
                                ? min(100, ($terpakai / $nominal) * 100)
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
                                            Alokasi:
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

                            {{-- PROGRESS PENGGUNAAN --}}
                            <div class="mt-3">

                                <div class="d-flex justify-content-between mb-1">

                                    <small class="text-muted">
                                        Penggunaan dompet
                                    </small>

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

                            <h6 class="font-weight-bold">
                                Belum Ada Dompet
                            </h6>

                            <p class="mb-0">
                                Belum ada dompet yang dialokasikan pada periode ini.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        {{-- RINGKASAN ALOKASI --}}
        <div class="col-lg-4 mb-3">

            <div class="card detail-card">

                <div class="card-header bg-white">
                    <h3 class="card-title section-title">
                        <i class="fas fa-info-circle text-primary mr-2"></i>
                        Ringkasan Alokasi
                    </h3>
                </div>

                <div class="card-body">

                    {{-- PROGRESS ALOKASI --}}
                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="detail-label">
                                Dana yang dialokasikan
                            </span>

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
                        <span class="detail-label">Dana anggaran</span>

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
                        <span class="detail-label">Saldo dompet tersisa</span>

                        <span class="detail-value text-success">
                            Rp{{ number_format($totalSaldo, 0, ',', '.') }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="detail-label">Status anggaran</span>

                        <span class="detail-value {{ $isAktif ? 'text-success' : 'text-muted' }}">
                            {{ $isAktif ? 'Aktif' : 'Selesai' }}
                        </span>
                    </div>

                    <div class="saldo-note">

                        <i class="fas fa-info-circle mr-1"></i>

                        @if($isAktif)
                            Sisa saldo dompet akan dikembalikan ke Saldo Utama ketika periode anggaran berakhir.
                        @else
                            Anggaran ini sudah selesai. Sisa saldo dompet telah dikembalikan ke Saldo Utama.
                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
