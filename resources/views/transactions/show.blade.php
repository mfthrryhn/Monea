
@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')

<style>
    .detail-transaksi-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .detail-transaksi-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .detail-transaksi-header h5 {
        margin: 0;
        color: #142b4a;
        font-weight: 700;
    }

    .detail-transaksi-body {
        padding: 22px;
    }

    .detail-item {
        padding: 15px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .detail-item:last-child {
        border-bottom: 0;
    }

    .detail-label {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 12px;
    }

    .detail-value {
        color: #142b4a;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .detail-nominal {
        padding: 22px;
        margin-bottom: 20px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 10px;
        text-align: center;
    }

    .detail-nominal small {
        color: #64748b;
    }

    .detail-nominal h3 {
        margin: 8px 0 0;
        color: #2563eb;
        font-size: 27px;
        font-weight: 700;
    }

    .btn-kembali-transaksi {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        color: #475569 !important;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
    }

    .btn-kembali-transaksi:hover {
        background: #e2e8f0;
    }

    @media(max-width: 575px) {
        .detail-transaksi-body {
            padding: 16px;
        }

        .detail-nominal h3 {
            font-size: 23px;
        }
    }
</style>

@php
    $jenis = $transaction->jenis;

    $namaJenis = [
        'pemasukan' => 'Pemasukan',
        'pengeluaran' => 'Pengeluaran',
        'transfer' => 'Transfer Antar Dompet'
    ];

    $badgeJenis = [
        'pemasukan' => 'success',
        'pengeluaran' => 'danger',
        'transfer' => 'info'
    ];
@endphp

<div class="container-fluid px-0">

    <div class="detail-transaksi-card">

        <div class="detail-transaksi-header">
            <h5>
                <i class="fas fa-receipt text-primary mr-2"></i>
                Informasi Transaksi
            </h5>
        </div>

        <div class="detail-transaksi-body">

            {{-- Nominal --}}
            <div class="detail-nominal">
                <small>Nominal Transaksi</small>

                <h3>
                    Rp{{ number_format($transaction->nominal, 0, ',', '.') }}
                </h3>

                <span class="badge badge-{{ $badgeJenis[$jenis] ?? 'secondary' }} mt-2">
                    {{ $namaJenis[$jenis] ?? ucfirst($jenis) }}
                </span>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <div class="detail-item">
                        <span class="detail-label">Tanggal Transaksi</span>

                        <div class="detail-value">
                            {{ \Carbon\Carbon::parse($transaction->tanggal)->format('d F Y') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <span class="detail-label">Jenis Transaksi</span>

                        <div class="detail-value">
                            {{ $namaJenis[$jenis] ?? ucfirst($jenis) }}
                        </div>
                    </div>
                </div>

                @if($jenis == 'pemasukan')
                    <div class="col-md-6">
                        <div class="detail-item">
                            <span class="detail-label">Dompet Tujuan</span>

                            <div class="detail-value">
                                <i class="fas fa-wallet text-success mr-1"></i>
                                {{ $transaction->toAllocation->category->nama ?? '-' }}
                            </div>
                        </div>
                    </div>

                @elseif($jenis == 'pengeluaran')
                    <div class="col-md-6">
                        <div class="detail-item">
                            <span class="detail-label">Dompet Sumber</span>

                            <div class="detail-value">
                                <i class="fas fa-wallet text-danger mr-1"></i>
                                {{ $transaction->fromAllocation->category->nama ?? '-' }}
                            </div>
                        </div>
                    </div>

                @else
                    <div class="col-md-6">
                        <div class="detail-item">
                            <span class="detail-label">Dompet Asal</span>

                            <div class="detail-value">
                                <i class="fas fa-wallet text-primary mr-1"></i>
                                {{ $transaction->fromAllocation->category->nama ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <span class="detail-label">Dompet Tujuan</span>

                            <div class="detail-value">
                                <i class="fas fa-wallet text-success mr-1"></i>
                                {{ $transaction->toAllocation->category->nama ?? '-' }}
                            </div>
                        </div>
                    </div>
                @endif

                <div class="col-12">
                    <div class="detail-item">
                        <span class="detail-label">Keterangan</span>

                        <div class="detail-value">
                            {{ $transaction->keterangan ?: 'Tidak ada keterangan.' }}
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="detail-item">
                        <span class="detail-label">ID Transaksi</span>

                        <div class="detail-value">
                            #{{ $transaction->id }}
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="detail-transaksi-header">
            <a href="{{ route('transactions.index') }}"
               class="btn-kembali-transaksi">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Riwayat Transaksi
            </a>
        </div>

    </div>

</div>

@endsection
