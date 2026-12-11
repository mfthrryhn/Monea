@extends('layouts.app')

@section('title', 'Dompet Saya')
@section('page-title', 'Dompet Saya')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="font-weight-bold mb-1" style="color:#142d4e;">
                Ringkasan Dompet
            </h4>
            <p class="text-muted mb-0">
                Pantau alokasi dan penggunaan dana setiap dompet bulananmu.
            </p>
        </div>

        <a href="{{ route('allocations.index') }}" class="btn btn-primary mt-2">
            <i class="fas fa-plus mr-1"></i> Atur Alokasi
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="row">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card wallet-summary-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="summary-label">Total Alokasi</p>
                            <h3 class="summary-value">
                                Rp {{ number_format($totalAlokasi, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Dana yang dibagikan ke dompet</small>
                        </div>
                        <div class="summary-icon icon-blue">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card wallet-summary-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="summary-label">Total Saldo Dompet</p>
                            <h3 class="summary-value text-success">
                                Rp {{ number_format($totalSaldo, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Dana yang masih tersedia</small>
                        </div>
                        <div class="summary-icon icon-green">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card wallet-summary-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="summary-label">Total Pengeluaran</p>
                            <h3 class="summary-value text-warning">
                                Rp {{ number_format($totalTerpakai, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Pengeluaran dari dompet</small>
                        </div>
                        <div class="summary-icon icon-orange">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Daftar dompet --}}
    <div class="card wallet-main-card">

        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h5 class="font-weight-bold mb-1" style="color:#142d4e;">
                    <i class="fas fa-wallet text-primary mr-2"></i>
                    Daftar Dompet
                </h5>
                <small class="text-muted">
                    Rincian pembagian anggaran berdasarkan kategori.
                </small>
            </div>

            @if($budget)
                <span class="badge badge-primary px-3 py-2 mt-2">
                    <i class="far fa-calendar-alt mr-1"></i>
                    {{ \Carbon\Carbon::createFromDate($budget->tahun, $budget->bulan, 1)->translatedFormat('F Y') }}

                    @if(($budget->status ?? 'aktif') === 'selesai')
                        <span class="ml-1">· Selesai</span>
                    @else
                        <span class="ml-1">· Aktif</span>
                    @endif
                </span>
            @endif
        </div>

        <div class="card-body">

            @if(!$budget)

                <div class="empty-wallet">
                    <div class="empty-wallet-icon">
                        <i class="fas fa-wallet"></i>
                    </div>

                    <h5 class="font-weight-bold mt-3">
                        Belum Ada Anggaran Bulanan
                    </h5>

                    <p class="text-muted">
                        Buat anggaran dan bagikan uang ke beberapa dompet
                        agar pengeluaranmu lebih teratur.
                    </p>

                    <a href="{{ route('allocations.index') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i>
                        Buat Alokasi Bulanan
                    </a>
                </div>

            @elseif($wallets->isEmpty())

                <div class="empty-wallet">
                    <div class="empty-wallet-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>

                    <h5 class="font-weight-bold mt-3">
                        Belum Ada Dompet
                    </h5>

                    <p class="text-muted">
                        Belum ada kategori yang dimasukkan ke dalam anggaran bulan ini.
                    </p>

                    <a href="{{ route('allocations.index') }}" class="btn btn-primary">
                        <i class="fas fa-cog mr-1"></i>
                        Atur Alokasi
                    </a>
                </div>

            @else

                <div class="row">

                    @foreach($wallets as $wallet)

                        @php
                            $alokasi = (float) $wallet->jumlah_alokasi;
                            $saldo = (float) $wallet->saldo;

                            /*
                             * Pengeluaran sebenarnya harus dihitung
                             * dari transaksi, bukan alokasi dikurangi saldo.
                             *
                             * Perhitungan ini hanya menggunakan transaksi
                             * pengeluaran biasa dari dompet.
                             * Transfer dan setoran tabungan tidak dihitung
                             * sebagai pengeluaran biasa.
                             */
                            $terpakai = max(0, $alokasi - $saldo);

                            $persentase = $alokasi > 0
                                ? min(100, ($terpakai / $alokasi) * 100)
                                : 0;

                            $warna = $persentase >= 90
                                ? '#dc3545'
                                : ($persentase >= 70 ? '#f0ad4e' : '#2878d0');

                            $status = $persentase >= 90
                                ? 'Hampir Habis'
                                : ($persentase >= 70
                                    ? 'Perlu Diperhatikan'
                                    : 'Anggaran Aman');
                        @endphp

                        <div class="col-lg-4 col-md-6 mb-4">

                            <div class="wallet-card h-100">

                                {{-- Identitas dompet --}}
                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div class="d-flex align-items-center">

                                        <div class="wallet-category-icon"
                                             style="background:{{ $wallet->category->warna ?? '#2878D0' }};">
                                            <i class="{{ $wallet->category->icon ?? 'fas fa-wallet' }}"></i>
                                        </div>

                                        <div class="ml-3">
                                            <h6 class="font-weight-bold mb-1">
                                                {{ $wallet->category->nama ?? 'Dompet' }}
                                            </h6>
                                            <small class="text-muted">
                                                Dompet Bulanan
                                            </small>
                                        </div>

                                    </div>

                                    <span class="wallet-status-dot"
                                          style="background:{{ $warna }};">
                                    </span>

                                </div>

                                {{-- Saldo tersedia --}}
                                <div class="wallet-balance-section">
                                    <small class="text-muted d-block mb-1">
                                        Saldo Tersedia
                                    </small>

                                    <h4 class="font-weight-bold mb-0" style="color:#142d4e;">
                                        Rp {{ number_format($saldo, 0, ',', '.') }}
                                    </h4>
                                </div>

                                <hr>

                                {{-- Rincian dana --}}
                                <div class="wallet-detail">

                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Total Alokasi</span>
                                        <strong>
                                            Rp {{ number_format($alokasi, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Dana Terpakai*</span>
                                        <strong class="text-warning">
                                            Rp {{ number_format($terpakai, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Persentase Penggunaan</span>
                                        <strong style="color:{{ $warna }};">
                                            {{ number_format($persentase, 1) }}%
                                        </strong>
                                    </div>

                                </div>

                                {{-- Progress --}}
                                <div class="mt-4">

                                    <div class="progress wallet-progress">
                                        <div class="progress-bar"
                                             role="progressbar"
                                             style="width:{{ $persentase }}%; background:{{ $warna }};"
                                             aria-valuenow="{{ $persentase }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <small class="font-weight-bold" style="color:{{ $warna }};">
                                            {{ $status }}
                                        </small>

                                        <small class="text-muted">
                                            {{ number_format(max(0, 100 - $persentase), 1) }}% tersisa
                                        </small>
                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="wallet-note mt-2">
                    <i class="fas fa-info-circle text-primary mr-1"></i>
                    <small class="text-muted">
                        *Dana terpakai pada tampilan ini merupakan selisih alokasi dan saldo.
                        Transfer antar dompet dapat memengaruhi selisih tersebut.
                        Untuk laporan pengeluaran sebenarnya, gunakan halaman Laporan.
                    </small>
                </div>

            @endif

        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .wallet-summary-card {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 15px rgba(20,45,78,.04);
    }

    .summary-label {
        color: #7b8798;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .summary-value {
        font-size: 23px;
        font-weight: 700;
        color: #142d4e;
        margin-bottom: 5px;
    }

    .summary-icon {
        width: 52px;
        height: 52px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .icon-blue {
        background: #e8f1ff;
        color: #2878d0;
    }

    .icon-green {
        background: #e5f8ed;
        color: #28a745;
    }

    .icon-orange {
        background: #fff3df;
        color: #f0ad4e;
    }

    .wallet-main-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(20,45,78,.04);
    }

    .wallet-main-card .card-header {
        padding: 20px;
        border-bottom: 1px solid #edf1f7;
    }

    .wallet-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        transition: all .25s ease;
    }

    .wallet-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(20,45,78,.08);
        border-color: #c9dcf5;
    }

    .wallet-category-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 18px;
        flex-shrink: 0;
    }

    .wallet-status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .wallet-balance-section {
        background: #f5f8fc;
        padding: 16px;
        border-radius: 10px;
    }

    .wallet-progress {
        height: 8px;
        border-radius: 10px;
        background: #edf1f6;
        overflow: hidden;
    }

    .wallet-progress .progress-bar {
        border-radius: 10px;
    }

    .wallet-detail {
        font-size: 13px;
    }

    .empty-wallet {
        text-align: center;
        padding: 45px 15px;
    }

    .empty-wallet-icon {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: #e8f1ff;
        color: #2878d0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
    }

    .wallet-note {
        background: #f5f8fc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 12px 15px;
    }

    @media(max-width: 576px) {
        .summary-value {
            font-size: 19px;
        }

        .wallet-card {
            padding: 16px;
        }

        .wallet-main-card .card-header {
            padding: 16px;
        }
    }
</style>
@endpush
