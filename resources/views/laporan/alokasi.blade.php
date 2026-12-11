@extends('layouts.app')

@section('title', 'Laporan Alokasi Bulanan')
@section('page-title', 'Laporan Alokasi Bulanan')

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
    .m-summary { border-radius:12px; padding:18px; color:#fff; min-height:108px; box-shadow:0 2px 8px rgba(15,23,42,.06); height:100%; }
    .m-summary-label { font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.4px; opacity:.92; margin-bottom:8px; }
    .m-summary-value { font-size:22px; font-weight:700; line-height:1.2; }
    .m-summary-note { font-size:12px; margin-top:8px; opacity:.9; }
    .m-summary-blue { background:linear-gradient(135deg,#2563eb,#1d4ed8); }
    .m-summary-sky { background:linear-gradient(135deg,#0ea5e9,#0284c7); }
    .m-summary-red { background:linear-gradient(135deg,#dc2626,#b91c1c); }
    .m-summary-green { background:linear-gradient(135deg,#16a34a,#15803d); }
    .m-progress-wrap { margin-bottom:16px; }
    .m-progress-head { display:flex; justify-content:space-between; gap:10px; font-size:13px; color:#334155; margin-bottom:8px; flex-wrap:wrap; }
    .m-progress-label { font-weight:600; }
    .m-progress-value { color:#64748b; font-weight:600; }
    .m-progress { width:100%; height:12px; background:#e2e8f0; border-radius:999px; overflow:hidden; }
    .m-progress-bar { height:100%; border-radius:999px; background:#2563eb; transition:width .3s; }
    .m-progress-bar.red { background:#dc2626; }
    .m-progress-bar.green { background:#16a34a; }
    .m-wallet-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; box-shadow:0 2px 8px rgba(15,23,42,.04); margin-bottom:18px; overflow:hidden; }
    .m-wallet-head { padding:16px 20px; border-bottom:1px solid #e2e8f0; background:#fbfdff; display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; }
    .m-wallet-name { font-size:16px; font-weight:700; color:#142b4a; margin:0; }
    .m-wallet-meta { font-size:12px; color:#64748b; margin-top:4px; }
    .m-wallet-stats { display:grid; grid-template-columns:repeat(3,1fr); gap:0; border-bottom:1px solid #eef2f7; }
    .m-wallet-stat { padding:14px 20px; border-right:1px solid #eef2f7; }
    .m-wallet-stat:last-child { border-right:none; }
    .m-wallet-stat-label { font-size:11px; color:#64748b; font-weight:700; text-transform:uppercase; letter-spacing:.3px; margin-bottom:5px; }
    .m-wallet-stat-value { font-size:16px; font-weight:700; color:#263445; }
    .m-wallet-stat-value.neg { color:#dc2626; }
    .m-wallet-stat-value.pos { color:#16a34a; }
    .m-wallet-body { padding:16px 20px; }
    .m-subtitle { font-size:13px; font-weight:700; color:#334155; margin-bottom:10px; }
    .m-table { width:100%; border-collapse:separate; border-spacing:0; font-size:13px; }
    .m-table th { background:#eff6ff; color:#1e3a5f; font-weight:700; font-size:12px; text-transform:uppercase; letter-spacing:.4px; padding:11px 12px; border-bottom:1px solid #dbeafe; white-space:nowrap; }
    .m-table td { padding:11px 12px; border-bottom:1px solid #eef2f7; color:#334155; vertical-align:middle; }
    .m-table tbody tr:hover { background:#f8fafc; }
    .m-badge-muted { display:inline-block; padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; background:#f1f5f9; color:#475569; }
    .m-empty { text-align:center; padding:34px 20px; color:#64748b; font-size:14px; }
    .m-empty i { display:block; font-size:34px; color:#cbd5e1; margin-bottom:10px; }
    .m-empty-inline { padding:14px 0 4px; color:#64748b; font-size:13px; }
    @media (max-width: 767px) {
        .m-card-body { padding:14px; }
        .m-wallet-stats { grid-template-columns:1fr; }
        .m-wallet-stat { border-right:none; border-bottom:1px solid #eef2f7; }
        .m-wallet-stat:last-child { border-bottom:none; }
        .m-filter-actions .m-btn { width:100%; justify-content:center; }
        .m-wallet-head, .m-wallet-body { padding:14px; }
    }
</style>

<div class="m-card">
    <div class="m-card-header">
        <div>
            <h2 class="m-card-title">Filter Laporan Alokasi</h2>
            <div style="font-size:12px; color:#64748b; margin-top:4px;">Periode: {{ $labelPeriode }}</div>
        </div>
    </div>
    <div class="m-card-body">
        <form method="GET" action="{{ route('reports.allocations') }}">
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
                        <a href="{{ route('reports.export.allocations', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="m-btn m-btn-outline">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@if ($anggaran)
    <div class="row">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="m-summary m-summary-blue">
                <div class="m-summary-label">Total Anggaran</div>
                <div class="m-summary-value">Rp{{ number_format($totalAnggaran, 0, ',', '.') }}</div>
                <div class="m-summary-note">Saldo awal anggaran bulan ini.</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="m-summary m-summary-sky">
                <div class="m-summary-label">Total Dialokasikan</div>
                <div class="m-summary-value">Rp{{ number_format($totalDialokasikan, 0, ',', '.') }}</div>
                <div class="m-summary-note">Dana yang dibagi ke dompet.</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="m-summary m-summary-red">
                <div class="m-summary-label">Total Pengeluaran</div>
                <div class="m-summary-value">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                <div class="m-summary-note">Realisasi pengeluaran dompet.</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="m-summary m-summary-green">
                <div class="m-summary-label">Jumlah Dompet</div>
                <div class="m-summary-value">{{ $jumlahDompet }}</div>
                <div class="m-summary-note">Dompet pada anggaran ini.</div>
            </div>
        </div>
    </div>

    <div class="m-card">
        <div class="m-card-header">
            <h2 class="m-card-title">Ringkasan Penggunaan Anggaran</h2>
        </div>
        <div class="m-card-body">
            <div class="m-progress-wrap">
                <div class="m-progress-head">
                    <span class="m-progress-label">Persentase alokasi terhadap anggaran</span>
                    <span class="m-progress-value">{{ number_format($persenAlokasi, 1, ',', '.') }}% (Rp{{ number_format($totalDialokasikan, 0, ',', '.') }} dari Rp{{ number_format($totalAnggaran, 0, ',', '.') }})</span>
                </div>
                <div class="m-progress">
                    <div class="m-progress-bar" style="width: {{ $persenAlokasi }}%;"></div>
                </div>
            </div>

            <div class="m-progress-wrap" style="margin-bottom:0;">
                <div class="m-progress-head">
                    <span class="m-progress-label">Persentase pengeluaran terhadap alokasi</span>
                    <span class="m-progress-value">{{ number_format($persenPengeluaran, 1, ',', '.') }}% (Rp{{ number_format($totalPengeluaran, 0, ',', '.') }} dari Rp{{ number_format($totalDialokasikan, 0, ',', '.') }})</span>
                </div>
                <div class="m-progress">
                    <div class="m-progress-bar {{ $persenPengeluaran >= 90 ? 'red' : 'green' }}" style="width: {{ $persenPengeluaran }}%;"></div>
                </div>
            </div>
        </div>
    </div>

    @forelse ($anggaran->allocations as $alokasi)
        @php
            $totalPengeluaranDompet = (float) $alokasi->total_pengeluaran;
            $sisaDompet = (float) $alokasi->jumlah_alokasi - $totalPengeluaranDompet;
        @endphp
        <div class="m-wallet-card">
            <div class="m-wallet-head">
                <div>
                    <h3 class="m-wallet-name">
                        <i class="{{ $alokasi->category->icon ?? 'fas fa-wallet' }} mr-1" style="color: {{ $alokasi->category->warna ?? '#2563eb' }};"></i>
                        {{ $alokasi->category->nama ?? 'Dompet' }}
                    </h3>
                    <div class="m-wallet-meta">Rincian penggunaan dana dompet pada periode {{ $labelPeriode }}.</div>
                </div>
                <span class="m-badge-muted">{{ $alokasi->daftar_pengeluaran->count() }} pengeluaran</span>
            </div>

            <div class="m-wallet-stats">
                <div class="m-wallet-stat">
                    <div class="m-wallet-stat-label">Alokasi</div>
                    <div class="m-wallet-stat-value">Rp{{ number_format($alokasi->jumlah_alokasi, 0, ',', '.') }}</div>
                </div>
                <div class="m-wallet-stat">
                    <div class="m-wallet-stat-label">Pengeluaran</div>
                    <div class="m-wallet-stat-value">Rp{{ number_format($totalPengeluaranDompet, 0, ',', '.') }}</div>
                </div>
                <div class="m-wallet-stat">
                    <div class="m-wallet-stat-label">Sisa</div>
                    <div class="m-wallet-stat-value {{ $sisaDompet < 0 ? 'neg' : 'pos' }}">
                        Rp{{ number_format($sisaDompet, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="m-wallet-body">
                <div class="m-subtitle">Daftar Pengeluaran</div>
                <div class="table-responsive">
                    <table class="m-table">
                        <thead>
                            <tr>
                                <th style="width:60px;">No</th>
                                <th style="width:140px;">Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-right" style="width:180px;">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($alokasi->daftar_pengeluaran as $pengeluaran)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pengeluaran->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td>{{ $pengeluaran->keterangan ?: '-' }}</td>
                                    <td class="text-right" style="font-weight:700; color:#dc2626;">Rp{{ number_format($pengeluaran->nominal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="m-empty-inline">Belum ada pengeluaran pada dompet ini.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="m-card">
            <div class="m-card-body">
                <div class="m-empty">
                    <i class="fas fa-folder-open"></i>
                    Belum Ada Dompet
                    <div style="font-size:12px; color:#94a3b8; margin-top:6px;">Anggaran periode ini belum memiliki alokasi dompet.</div>
                </div>
            </div>
        </div>
    @endforelse
@else
    <div class="m-card">
        <div class="m-card-body">
            <div class="m-empty">
                <i class="fas fa-calendar-times"></i>
                Belum Ada Anggaran Bulanan
                <div style="font-size:12px; color:#94a3b8; margin-top:6px;">Tidak ditemukan anggaran untuk periode {{ $labelPeriode }}.</div>
            </div>
        </div>
    </div>
@endif
@endsection
