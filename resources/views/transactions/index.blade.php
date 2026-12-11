@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')
<style>
    .m-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .m-card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .m-card-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #263445;
    }
    .m-card-body { padding: 20px; }
    .m-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #2563eb;
        color: #fff !important;
        border: none;
        border-radius: 8px;
        padding: 0 18px;
        height: 40px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background 0.2s;
        white-space: nowrap;
    }
    .m-btn-primary:hover { background: #1d4ed8; color: #fff; }
    .m-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff;
        color: #2563eb !important;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 0 14px;
        height: 34px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .m-btn-outline:hover { background: #eff6ff; border-color: #2563eb; }
    .m-alert {
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 13px;
        margin-bottom: 18px;
        border: 1px solid transparent;
    }
    .m-alert-success { background: #ecfdf5; color: #166534; border-color: #bbf7d0; }
    .m-alert-danger { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
    .m-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 13px; }
    .m-table th {
        background: #eff6ff;
        color: #1e3a5f;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 12px 14px;
        border-bottom: 1px solid #dbeafe;
        white-space: nowrap;
    }
    .m-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #eef2f7;
        color: #334155;
        vertical-align: middle;
        white-space: nowrap;
    }
    .m-table tbody tr:hover { background: #f8fafc; }
    .m-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.2px;
    }
    .m-badge-success { background: #dcfce7; color: #166534; }
    .m-badge-danger { background: #fee2e2; color: #991b1b; }
    .m-badge-info { background: #dbeafe; color: #1d4ed8; }
    .m-money-plus { color: #16a34a; font-weight: 700; }
    .m-money-minus { color: #dc2626; font-weight: 700; }
    .m-money-transfer { color: #2563eb; font-weight: 700; }
    .m-empty {
        text-align: center;
        padding: 40px 20px;
        color: #64748b;
        font-size: 14px;
    }
    .m-empty i { font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px; }
    .m-pagination { margin-top: 18px; display: flex; justify-content: flex-end; }
    .m-pagination .pagination { margin: 0; flex-wrap: wrap; }
    .m-note { color: #64748b; font-size: 12px; margin-top: 4px; }
    @media (max-width: 767px) {
        .m-card-header { flex-direction: column; align-items: flex-start; }
        .m-card-body { padding: 14px; }
    }
</style>

@if (session('success'))
    <div class="m-alert m-alert-success">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="m-alert m-alert-danger">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
    </div>
@endif

<div class="m-card">
    <div class="m-card-header">
        <div>
            <h2 class="m-card-title">Riwayat Transaksi</h2>
            <div class="m-note">Pantau pemasukan, pengeluaran, dan transfer antar dompet Anda.</div>
        </div>
        <a href="{{ route('transactions.create') }}" class="m-btn-primary">
            <i class="fas fa-plus"></i> Tambah Transaksi
        </a>
    </div>

    <div class="m-card-body">
        <div class="table-responsive">
            <table class="m-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Dompet</th>
                        <th class="text-right">Nominal</th>
                        <th class="text-center" style="width: 150px;">Kwitansi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaksi)
                        <tr>
                            <td>{{ $transactions->firstItem() + $loop->index }}</td>
                            <td>{{ $transaksi->tanggal->format('d/m/Y') }}</td>
                            <td>
                                @if ($transaksi->jenis === 'pemasukan')
                                    <span class="m-badge m-badge-success">Pemasukan</span>
                                @elseif ($transaksi->jenis === 'pengeluaran')
                                    <span class="m-badge m-badge-danger">Pengeluaran</span>
                                @else
                                    <span class="m-badge m-badge-info">Transfer</span>
                                @endif
                            </td>
                            <td>
                                @if ($transaksi->jenis === 'pemasukan')
                                    Saldo Utama
                                @elseif ($transaksi->jenis === 'pengeluaran')
                                    {{ $transaksi->fromAllocation?->category?->nama ?? '-' }}
                                @else
                                    {{ $transaksi->fromAllocation?->category?->nama ?? '-' }}
                                    <span class="text-muted mx-1">&rarr;</span>
                                    {{ $transaksi->toAllocation?->category?->nama ?? '-' }}
                                @endif
                            </td>
                            <td class="text-right">
                                @if ($transaksi->jenis === 'pemasukan')
                                    <span class="m-money-plus">+Rp{{ number_format($transaksi->nominal, 0, ',', '.') }}</span>
                                @elseif ($transaksi->jenis === 'pengeluaran')
                                    <span class="m-money-minus">-Rp{{ number_format($transaksi->nominal, 0, ',', '.') }}</span>
                                @else
                                    <span class="m-money-transfer">Rp{{ number_format($transaksi->nominal, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transaksi.kwitansi', $transaksi->id) }}" class="m-btn-outline">
                                    <i class="fas fa-file-pdf"></i> Unduh PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="m-empty">
                                    <i class="fas fa-receipt"></i>
                                    Belum ada transaksi.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="m-pagination">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
