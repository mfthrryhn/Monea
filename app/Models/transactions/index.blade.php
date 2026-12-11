@extends('layouts.app')

@section('title', 'Transaksi')
@section('page-title', 'Daftar Transaksi')

@section('content')

<style>
    .transaksi-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .transaksi-panel .card-header {
        padding: 16px 20px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    .transaksi-panel .card-title {
        color: #142b4a;
        font-weight: 700;
    }

    .btn-tambah-transaksi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        margin-left: auto;
        padding: 9px 16px;
        color: #fff !important;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s ease;
        cursor: pointer;
    }

    .btn-tambah-transaksi:hover,
    .btn-tambah-transaksi:focus {
        color: #fff !important;
        background: #1d4ed8;
        border-color: #1d4ed8;
        outline: none;
    }

    /* Tombol unduh kwitansi */
    .btn-kwitansi-transaksi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 6px 10px;
        color: #dc2626 !important;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        transition: .2s ease;
    }

    .btn-kwitansi-transaksi:hover,
    .btn-kwitansi-transaksi:focus {
        color: #fff !important;
        background: #dc2626;
        border-color: #dc2626;
        text-decoration: none !important;
        outline: none;
    }

    .transaksi-table {
        margin-bottom: 0;
        font-size: 13px;
    }

    .transaksi-table thead th {
        padding: 13px;
        color: #142b4a;
        background: #eff6ff;
        border-bottom: 1px solid #dbeafe;
        white-space: nowrap;
    }

    .transaksi-table tbody td {
        padding: 13px;
        vertical-align: middle;
    }

    .nominal-transaksi {
        font-weight: 700;
        white-space: nowrap;
    }

    .empty-transaksi {
        padding: 40px 15px !important;
        color: #94a3b8;
        text-align: center;
    }

    .transaksi-footer {
        padding: 15px 20px;
        border-top: 1px solid #e2e8f0;
    }

    @media (max-width: 576px) {
        .transaksi-panel .card-header {
            gap: 10px;
        }

        .btn-tambah-transaksi {
            width: auto;
            margin-left: auto;
        }
    }
</style>

<div class="container-fluid px-0">

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="transaksi-panel">

        <div class="card-header d-flex align-items-center">
            <h3 class="card-title mb-0">
                <i class="fas fa-history mr-2 text-primary"></i>
                Riwayat Transaksi
            </h3>

            <a href="{{ route('transactions.create') }}"
               class="btn-tambah-transaksi">
                <i class="fas fa-plus"></i>
                <span>Tambah Transaksi</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover transaksi-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Jenis Transaksi</th>
                        <th>Dompet</th>
                        <th class="text-right">Nominal</th>
                        <th class="text-center">Kwitansi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $index => $transaction)
                        <tr>
                            <td>
                                {{ $transactions->firstItem() + $index }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($transaction->tanggal)->format('d/m/Y') }}
                            </td>

                            <td>
                                @if($transaction->jenis == 'pemasukan')
                                    <span class="badge badge-success">Pemasukan</span>
                                @elseif($transaction->jenis == 'pengeluaran')
                                    <span class="badge badge-danger">Pengeluaran</span>
                                @else
                                    <span class="badge badge-info">Transfer</span>
                                @endif
                            </td>

                            <td>
                                @if($transaction->jenis == 'pemasukan')
                                    <span class="text-muted">
                                        <i class="fas fa-wallet mr-1"></i>
                                        Saldo Utama
                                    </span>
                                @elseif($transaction->jenis == 'pengeluaran')
                                    {{ $transaction->fromAllocation->category->nama ?? '-' }}
                                @else
                                    {{ $transaction->fromAllocation->category->nama ?? '-' }}
                                    <i class="fas fa-arrow-right mx-1 text-muted"></i>
                                    {{ $transaction->toAllocation->category->nama ?? '-' }}
                                @endif
                            </td>

                            <td class="text-right nominal-transaksi
                                {{ $transaction->jenis == 'pemasukan' ? 'text-success' : ($transaction->jenis == 'pengeluaran' ? 'text-danger' : 'text-primary') }}">

                                @if($transaction->jenis == 'pemasukan')
                                    +
                                @elseif($transaction->jenis == 'pengeluaran')
                                    -
                                @endif

                                Rp{{ number_format($transaction->nominal, 0, ',', '.') }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('transaksi.kwitansi', $transaction->id) }}"
                                   class="btn-kwitansi-transaksi"
                                   title="Unduh kwitansi PDF">
                                    <i class="fas fa-file-pdf"></i>
                                    <span>Unduh PDF</span>
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty-transaksi">
                                <i class="fas fa-receipt fa-3x mb-3"></i>

                                <p class="mb-0 font-weight-bold">
                                    Belum ada transaksi.
                                </p>

                                <small>
                                    Silakan tambahkan transaksi pertama kamu.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($transactions->hasPages())
            <div class="transaksi-footer">
                {{ $transactions->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
