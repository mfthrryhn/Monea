
@extends('layouts.app')

@section('title', 'Dompet Saya')
@section('page-title', 'Dompet Saya')

@section('content')
<div class="container-fluid">

    {{-- Header halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="font-weight-bold mb-1" style="color:#142d4e;">
                Ringkasan Dompet
            </h4>
            <p class="text-muted mb-0">
                Pantau alokasi, saldo, dan penggunaan uang bulananmu.
            </p>
        </div>

        <a href="{{ route('allocations.index') }}" class="btn btn-primary mt-2">
            <i class="fas fa-plus mr-1"></i> Atur Alokasi
        </a>
    </div>

    {{-- Ringkasan saldo --}}
    <div class="row">

        {{-- Total Alokasi --}}
        <div class="col-lg-4 col-md-6">
            <div class="card wallet-summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="summary-label">Total Alokasi</p>
                            <h3 class="summary-value">
                                Rp {{ number_format($totalAlokasi, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Anggaran bulan ini</small>
                        </div>

                        <div class="summary-icon icon-blue">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sisa Saldo --}}
        <div class="col-lg-4 col-md-6">
            <div class="card wallet-summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="summary-label">Sisa Saldo</p>
                            <h3 class="summary-value text-success">
                                Rp {{ number_format($totalSaldo, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Dana yang tersedia</small>
                        </div>

                        <div class="summary-icon icon-green">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Terpakai --}}
        <div class="col-lg-4 col-md-6">
            <div class="card wallet-summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="summary-label">Total Terpakai</p>
                            <h3 class="summary-value text-warning">
                                Rp {{ number_format($totalTerpakai, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Dana yang telah digunakan</small>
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
                    Rincian anggaran berdasarkan kategori bulan ini.
                </small>
            </div>

            @if($budget)
                <span class="badge badge-primary px-3 py-2 mt-2">
                    <i class="far fa-calendar-alt mr-1"></i>
                    {{ \Carbon\Carbon::createFromDate($budget->tahun, $budget->bulan, 1)->translatedFormat('F Y') }}
                </span>
            @endif
        </div>

        <div class="card-body">

            @if(!$budget)

                {{-- Belum ada alokasi --}}
                <div class="empty-wallet">
                    <div class="empty-wallet-icon">
                        <i class="fas fa-wallet"></i>
                    </div>

                    <h5 class="font-weight-bold mt-3">
                        Belum Ada Dompet
                    </h5>

                    <p class="text-muted">
                        Kamu belum membuat alokasi anggaran untuk bulan ini.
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
                        Belum Ada Kategori Dompet
                    </h5>

                    <p class="text-muted">
                        Belum ada kategori yang dimasukkan ke dalam alokasi bulan ini.
                    </p>

                    <a href="{{ route('allocations.index') }}" class="btn btn-primary">
                        Atur Alokasi
                    </a>
                </div>

            @else

                <div class="row">

                    @foreach($wallets as $wallet)

                        @php
                            $alokasi = (float) $wallet->jumlah_alokasi;
                            $saldo = (float) $wallet->saldo;

                            $terpakai = max(0, $alokasi - $saldo);

                            $persentase = $alokasi > 0
                                ? min(100, ($terpakai / $alokasi) * 100)
                                : 0;

                            $warna = $persentase >= 90
                                ? '#dc3545'
                                : ($persentase >= 70 ? '#f0ad4e' : '#2878d0');

                            $status = $persentase >= 90
                                ? 'Hampir Habis'
                                : ($persentase >= 70 ? 'Perlu Diperhatikan' : 'Anggaran Aman');
                        @endphp

                        <div class="col-lg-4 col-md-6 mb-3">

                            <div class="wallet-card h-100">

                                {{-- Bagian atas --}}
                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div class="d-flex align-items-center">

                                        <div class="wallet-category-icon"
                                             style="background:{{ $wallet->category->warna ?? '#2878D0' }};">
                                            <i class="{{ $wallet->category->icon ?? 'fas fa-wallet' }}"></i>
                                        </div>

                                        <div class="ml-3">
                                            <h6 class="font-weight-bold mb-0">
                                                {{ $wallet->category->nama ?? 'Dompet' }}
                                            </h6>
                                            <small class="text-muted">
                                                Dompet Bulanan
                                            </small>
                                        </div>

                                    </div>

                                    <i class="fas fa-ellipsis-h text-muted"></i>

                                </div>

                                {{-- Saldo --}}
                                <div class="wallet-balance-section">
                                    <small class="text-muted">
                                        Saldo Tersedia
                                    </small>

                                    <h4 class="font-weight-bold mb-0" style="color:#142d4e;">
                                        Rp {{ number_format($saldo, 0, ',', '.') }}
                                    </h4>
                                </div>

                                <hr>

                                {{-- Rincian --}}
                                <div class="wallet-detail">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Total Alokasi</span>
                                        <strong>
                                            Rp {{ number_format($alokasi, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Sudah Digunakan</span>
                                        <strong>
                                            Rp {{ number_format($terpakai, 0, ',', '.') }}
                                        </strong>
                                    </div>
                                </div>

                                {{-- Progress --}}
                                <div class="mt-4">

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="font-weight-bold">
                                            Penggunaan Anggaran
                                        </small>

                                        <small class="font-weight-bold" style="color:{{ $warna }};">
                                            {{ number_format($persentase, 1) }}%
                                        </small>
                                    </div>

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
                                        <small class="text-muted">
                                            {{ $status }}
                                        </small>

                                        <small class="text-muted">
                                            {{ number_format(100 - $persentase, 1) }}% tersisa
                                        </small>
                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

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
        border: 1px solid #edf1f7;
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
        border-radius: 14px;
        overflow: hidden;
    }

    .wallet-main-card .card-header {
        padding: 20px;
    }

    .wallet-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 14px;
        padding: 20px;
        transition: all .25s ease;
    }

    .wallet-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(20,45,78,.09);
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
    }

    .wallet-balance-section {
        background: #f5f8fc;
        padding: 15px;
        border-radius: 10px;
    }

    .wallet-progress {
        height: 8px;
        border-radius: 10px;
        background: #edf1f6;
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

    @media(max-width: 576px) {
        .summary-value {
            font-size: 19px;
        }

        .wallet-card {
            padding: 16px;
        }
    }
</style>
@endpush
