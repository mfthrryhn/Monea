@extends('layouts.app')

@section('title', 'Laporan Pemasukan dan Pengeluaran')
@section('page-title', 'Laporan Pemasukan dan Pengeluaran')

@section('content')
<style>
    .m-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; box-shadow:0 2px 8px rgba(15,23,42,.04); margin-bottom:18px; }
    .m-card-header { padding:18px 20px; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
    .m-card-title { margin:0; font-size:16px; font-weight:700; color:#263445; }
    .m-card-body { padding:20px; }
    .m-label { display:block; font-size:12px; font-weight:700; color:#64748b; margin-bottom:6px; text-transform:uppercase; letter-spacing:.3px; }
    .m-select { width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:9px 12px; font-size:14px; color:#1e293b; min-height:40px; background:#fff; }
    .m-select:focus { outline:none; border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.1); }
    .m-btn { display:inline-flex; align-items:center; gap:8px; height:40px; padding:0 18px; border-radius:8px; font-size:13px; font-weight:600; border:1px solid transparent; text-decoration:none !important; cursor:pointer; white-space:nowrap; }
    .m-btn-primary { background:#2563eb; color:#fff; } .m-btn-primary:hover { background:#1d4ed8; color:#fff; }
    .m-btn-outline { background:#fff; color:#2563eb; border-color:#bfdbfe; } .m-btn-outline:hover { background:#eff6ff; color:#1d4ed8; }
    .m-filter-actions { display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap; }
    .m-summary { border-radius:12px; padding:18px; color:#fff; min-height:112px; box-shadow:0 2px 8px rgba(15,23,42,.06); }
    .m-summary-label { font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.4px; opacity:.9; margin-bottom:8px; }
    .m-summary-value { font-size:24px; font-weight:700; line-height:1.2; }
    .m-summary-note { font-size:12px; margin-top:8px; opacity:.9; }
    .m-summary-green { background:linear-gradient(135deg,#16a34a,#15803d); }
    .m-summary-red { background:linear-gradient(135deg,#dc2626,#b91c1c); }
    .m-summary-blue { background:linear-gradient(135deg,#2563eb,#1d4ed8); }
    .m-summary-slate { background:linear-gradient(135deg,#64748b,#475569); }
    .m-table { width:100%; border-collapse:separate; border-spacing:0; font-size:13px; }
    .m-table th { background:#eff6ff; color:#1e3a5f; font-weight:700; font-size:12px; text-transform:uppercase; letter-spacing:.4px; padding:12px 14px; border-bottom:1px solid #dbeafe; white-space:nowrap; }
    .m-table td { padding:12px 14px; border-bottom:1px solid #eef2f7; color:#334155; vertical-align:middle; }
    .m-table tbody tr:hover { background:#f8fafc; }
    .m-badge { display:inline-block; padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; }
    .m-badge-success { background:#dcfce7; color:#166534; }
    .m-badge-danger { background:#fee2e2; color:#991b1b; }
    .m-badge-info { background:#dbeafe; color:#1d4ed8; }
    .m-badge-muted { background:#f1f5f9; color:#475569; }
    .m-money-plus { color:#16a34a; font-weight:700; white-space:nowrap; }
    .m-money-minus { color:#dc2626; font-weight:700; white-space:nowrap; }
    .m-money-transfer { color:#2563eb; font-weight:700; white-space:nowrap; }
    .m-empty { text-align:center; padding:36px 20px; color:#64748b; font-size:14px; }
    .m-empty i { display:block; font-size:36px; color:#cbd5e1; margin-bottom:10px; }
    .m-pagination { margin-top:16px; display:flex; justify-content:flex-end; }
    .m-pagination .pagination { margin:0; flex-wrap:wrap; }
    @media (max-width: 767px) { .m-card-body{padding:14px;} .m-filter-actions .m-btn{width:100%; justify-content:center;} }
</style>

<div class="m-card">
    <div class="m-card-header">
        <div>
            <h2 class="m-card-title">Filter Laporan</h2>
            <div style="font-size:12px; color:#64748b; margin-top:4px;">Periode: {{ $labelPeriode }}</div>
        </div>
    </div>
    <div class="m-card-body">
        <form method="GET" action="{{ route('reports.index') }}">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="bulan" class="m-label">Bulan</label>
                    <select name="bulan" id="bulan" class="m-select">
                        @foreach ($daftarBulan as $nilaiBulan => $namaBulan)
                            <option value="{{ $nilaiBulan }}" {{ (int) $bulan === (int) $nilaiBulan ? 'selected' : '' }}>
                                {{ $namaBulan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="tahun" class="m-label">Tahun</label>
                    <select name="tahun" id="tahun" class="m-select">
                        @foreach ($daftarTahun as $tahunItem)
                            <option value="{{ $tahunItem }}" {{ (int) $tahun === (int) $tahunItem ? 'selected' : '' }}>
                                {{ $tahunItem }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="m-label d-none d-md-block">&nbsp;</label>
                    <div class="m-filter-actions">
                        <button type="submit" class="m-btn m-btn-primary">
                            <i class="fas fa-filter"></i> Terapkan
                        </button>
                        <a href="{{ route('reports.export.pemasukan-pengeluaran', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="m-btn m-btn-outline">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="m-summary m-summary-green">
            <div class="m-summary-label">Total Pemasukan</div>
            <div class="m-summary-value">Rp{{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            <div class="m-summary-note">Akumulasi pemasukan periode ini.</div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="m-summary m-summary-red">
            <div class="m-summary-label">Total Pengeluaran</div>
            <div class="m-summary-value">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            <div class="m-summary-note">Akumulasi pengeluaran periode ini.</div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="m-summary {{ $saldoBersih < 0 ? 'm-summary-slate' : 'm-summary-blue' }}">
            <div class="m-summary-label">Saldo Bersih</div>
            <div class="m-summary-value">Rp{{ number_format($saldoBersih, 0, ',', '.') }}</div>
            <div class="m-summary-note">{{ $saldoBersih < 0 ? 'Pengeluaran melebihi pemasukan.' : 'Selisih pemasukan dan pengeluaran.' }}</div>
        </div>
    </div>
</div>

<div class="m-card">
    <div class="m-card-header">
        <div>
            <h2 class="m-card-title">Rincian Transaksi</h2>
            <div style="font-size:12px; color:#64748b; margin-top:4px;">Daftar transaksi pada periode {{ $labelPeriode }}.</div>
        </div>
        <span class="m-badge m-badge-muted">{{ $transaksi->total() }} transaksi</span>
    </div>
    <div class="m-card-body">
        <div class="table-responsive">
            <table class="m-table">
                <thead>
                    <tr>
                        <th style="width:60px;">No</th>
                        <th style="width:130px;">Tanggal</th>
                        <th style="width:140px;">Jenis</th>
                        <th>Keterangan</th>
                        <th class="text-right" style="width:180px;">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td>{{ $transaksi->firstItem() + $loop->index }}</td>
                            <td>{{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                            <td>
                                @if ($item->jenis === 'pemasukan')
                                    <span class="m-badge m-badge-success">Pemasukan</span>
                                @elseif ($item->jenis === 'pengeluaran')
                                    <span class="m-badge m-badge-danger">Pengeluaran</span>
                                @else
                                    <span class="m-badge m-badge-info">Transfer</span>
                                @endif
                            </td>
                            <td>{{ $item->keterangan ?: '-' }}</td>
                            <td class="text-right">
                                @if ($item->jenis === 'pemasukan')
                                    <span class="m-money-plus">+Rp{{ number_format($item->nominal, 0, ',', '.') }}</span>
                                @elseif ($item->jenis === 'pengeluaran')
                                    <span class="m-money-minus">-Rp{{ number_format($item->nominal, 0, ',', '.') }}</span>
                                @else
                                    <span class="m-money-transfer">Rp{{ number_format($item->nominal, 0, ',', '.') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="m-empty">
                                    <i class="fas fa-chart-line"></i>
                                    Belum ada transaksi pada periode {{ $labelPeriode }}.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksi->hasPages())
            <div class="m-pagination">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
