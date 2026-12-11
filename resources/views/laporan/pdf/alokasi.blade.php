<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Alokasi Bulanan - {{ $labelPeriode }}</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #263445; margin: 0; line-height: 1.45; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 12px; margin-bottom: 16px; }
        .brand { font-size: 22px; font-weight: bold; color: #142b4a; margin: 0; }
        .tagline { font-size: 9px; color: #64748b; margin-top: 2px; }
        .title { margin-top: 10px; font-size: 14px; font-weight: bold; color: #2563eb; }
        .period { margin-top: 4px; font-size: 10px; color: #475569; }
        .summary { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 14px -8px 16px; }
        .summary td { width: 25%; padding: 10px 10px; border: 1px solid #dbeafe; background: #eff6ff; border-radius: 6px; vertical-align: top; }
        .summary-label { font-size: 9px; color: #64748b; text-transform: uppercase; letter-spacing: .3px; margin-bottom: 4px; }
        .summary-value { font-size: 13px; font-weight: bold; color: #142b4a; }
        .wallet { border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 14px; page-break-inside: avoid; }
        .wallet-head { background: #f8fafc; padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }
        .wallet-title { font-size: 12px; font-weight: bold; color: #142b4a; margin: 0; }
        .wallet-meta { margin-top: 4px; font-size: 9px; color: #64748b; }
        .wallet-stats { width: 100%; border-collapse: collapse; }
        .wallet-stats td { width: 33.33%; padding: 8px 12px; border-bottom: 1px solid #eef2f7; border-right: 1px solid #eef2f7; vertical-align: top; }
        .wallet-stats td:last-child { border-right: none; }
        .stat-label { font-size: 8px; color: #64748b; text-transform: uppercase; letter-spacing: .3px; margin-bottom: 3px; }
        .stat-value { font-size: 11px; font-weight: bold; color: #263445; }
        .stat-value.neg { color: #dc2626; }
        .stat-value.pos { color: #16a34a; }
        .wallet-body { padding: 10px 12px 12px; }
        .sub-title { font-size: 10px; font-weight: bold; color: #334155; margin-bottom: 6px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #eff6ff; color: #1e3a5f; font-size: 9px; text-transform: uppercase; letter-spacing: .3px; padding: 7px 6px; border: 1px solid #dbeafe; text-align: left; }
        table.data td { padding: 6px; border: 1px solid #e2e8f0; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .muted { color: #64748b; font-size: 10px; }
        .empty { padding: 18px; text-align: center; color: #64748b; border: 1px solid #e2e8f0; background: #f8fafc; }
        .footer { margin-top: 20px; padding-top: 8px; border-top: 1px solid #e2e8f0; font-size: 9px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">MONEA</div>
        <div class="tagline">Smart Money, Better Future</div>
        <div class="title">LAPORAN ALOKASI BULANAN</div>
        <div class="period">Periode {{ $labelPeriode }}</div>
    </div>

    @if (! $anggaran)
        <div class="empty">Belum ada anggaran bulanan untuk periode {{ $labelPeriode }}.</div>
    @else
        <table class="summary">
            <tr>
                <td>
                    <div class="summary-label">Total Anggaran</div>
                    <div class="summary-value">Rp{{ number_format($totalAnggaran, 0, ',', '.') }}</div>
                </td>
                <td>
                    <div class="summary-label">Total Dialokasikan</div>
                    <div class="summary-value">Rp{{ number_format($totalDialokasikan, 0, ',', '.') }}</div>
                </td>
                <td>
                    <div class="summary-label">Total Pengeluaran</div>
                    <div class="summary-value">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                </td>
                <td>
                    <div class="summary-label">Jumlah Dompet</div>
                    <div class="summary-value">{{ $jumlahDompet }}</div>
                </td>
            </tr>
        </table>

        @forelse ($anggaran->allocations as $alokasi)
            @php
                $totalPengeluaranDompet = (float) $alokasi->total_pengeluaran;
                $sisaDompet = (float) $alokasi->jumlah_alokasi - $totalPengeluaranDompet;
            @endphp
            <div class="wallet">
                <div class="wallet-head">
                    <div class="wallet-title">{{ $loop->iteration }}. {{ $alokasi->category->nama ?? 'Dompet' }}</div>
                    <div class="wallet-meta">Jumlah pengeluaran tercatat: {{ $alokasi->daftar_pengeluaran->count() }} transaksi</div>
                </div>
                <table class="wallet-stats">
                    <tr>
                        <td>
                            <div class="stat-label">Alokasi</div>
                            <div class="stat-value">Rp{{ number_format($alokasi->jumlah_alokasi, 0, ',', '.') }}</div>
                        </td>
                        <td>
                            <div class="stat-label">Pengeluaran</div>
                            <div class="stat-value">Rp{{ number_format($totalPengeluaranDompet, 0, ',', '.') }}</div>
                        </td>
                        <td>
                            <div class="stat-label">Sisa</div>
                            <div class="stat-value {{ $sisaDompet < 0 ? 'neg' : 'pos' }}">Rp{{ number_format($sisaDompet, 0, ',', '.') }}</div>
                        </td>
                    </tr>
                </table>
                <div class="wallet-body">
                    <div class="sub-title">Rincian Pengeluaran</div>
                    @if ($alokasi->daftar_pengeluaran->isEmpty())
                        <div class="muted">Belum ada pengeluaran pada dompet ini.</div>
                    @else
                        <table class="data">
                            <thead>
                                <tr>
                                    <th style="width: 30px;" class="text-center">No</th>
                                    <th style="width: 80px;">Tanggal</th>
                                    <th>Keterangan</th>
                                    <th style="width: 100px;" class="text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($alokasi->daftar_pengeluaran as $pengeluaran)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $pengeluaran->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                                        <td>{{ $pengeluaran->keterangan ?: '-' }}</td>
                                        <td class="text-right">Rp{{ number_format($pengeluaran->nominal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty">Belum ada dompet pada anggaran periode {{ $labelPeriode }}.</div>
        @endforelse
    @endif

    <div class="footer">
        Dicetak otomatis oleh sistem MONEA pada {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB.
    </div>
</body>
</html>
