<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pemasukan dan Pengeluaran - {{ $labelPeriode }}</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #263445; margin: 0; line-height: 1.45; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 12px; margin-bottom: 16px; }
        .brand { font-size: 22px; font-weight: bold; color: #142b4a; margin: 0; }
        .tagline { font-size: 9px; color: #64748b; margin-top: 2px; }
        .title { margin-top: 10px; font-size: 14px; font-weight: bold; color: #2563eb; }
        .period { margin-top: 4px; font-size: 10px; color: #475569; }
        .summary { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 14px -8px 16px; }
        .summary td { width: 33.33%; padding: 10px 12px; border: 1px solid #dbeafe; background: #eff6ff; border-radius: 6px; vertical-align: top; }
        .summary-label { font-size: 9px; color: #64748b; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 4px; }
        .summary-value { font-size: 14px; font-weight: bold; color: #142b4a; }
        .summary-value.green { color: #16a34a; }
        .summary-value.red { color: #dc2626; }
        .summary-value.blue { color: #2563eb; }
        .section-title { font-size: 11px; font-weight: bold; color: #142b4a; margin: 0 0 8px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #eff6ff; color: #1e3a5f; font-size: 9px; text-transform: uppercase; letter-spacing: .3px; padding: 8px 7px; border: 1px solid #dbeafe; text-align: left; }
        table.data td { padding: 7px; border: 1px solid #e2e8f0; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-in { background: #dcfce7; color: #166534; }
        .badge-out { background: #fee2e2; color: #991b1b; }
        .badge-transfer { background: #dbeafe; color: #1d4ed8; }
        .nominal-in { color: #16a34a; font-weight: bold; white-space: nowrap; }
        .nominal-out { color: #dc2626; font-weight: bold; white-space: nowrap; }
        .nominal-transfer { color: #2563eb; font-weight: bold; white-space: nowrap; }
        .empty { padding: 18px; text-align: center; color: #64748b; border: 1px solid #e2e8f0; background: #f8fafc; }
        .footer { margin-top: 20px; padding-top: 8px; border-top: 1px solid #e2e8f0; font-size: 9px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">MONEA</div>
        <div class="tagline">Smart Money, Better Future</div>
        <div class="title">LAPORAN PEMASUKAN DAN PENGELUARAN</div>
        <div class="period">Periode {{ $labelPeriode }}</div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total Pemasukan</div>
                <div class="summary-value green">Rp{{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Pengeluaran</div>
                <div class="summary-value red">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Saldo Bersih</div>
                <div class="summary-value {{ $saldoBersih < 0 ? 'red' : 'blue' }}">Rp{{ number_format($saldoBersih, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Rincian Transaksi</div>
    @if ($transaksi->isEmpty())
        <div class="empty">Tidak ada transaksi pada periode {{ $labelPeriode }}.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 34px;" class="text-center">No</th>
                    <th style="width: 78px;">Tanggal</th>
                    <th style="width: 85px;">Jenis</th>
                    <th>Keterangan</th>
                    <th style="width: 110px;" class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                        <td>
                            @if ($item->jenis === 'pemasukan')
                                <span class="badge badge-in">Pemasukan</span>
                            @elseif ($item->jenis === 'pengeluaran')
                                <span class="badge badge-out">Pengeluaran</span>
                            @else
                                <span class="badge badge-transfer">Transfer</span>
                            @endif
                        </td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                        <td class="text-right">
                            @if ($item->jenis === 'pemasukan')
                                <span class="nominal-in">+Rp{{ number_format($item->nominal, 0, ',', '.') }}</span>
                            @elseif ($item->jenis === 'pengeluaran')
                                <span class="nominal-out">-Rp{{ number_format($item->nominal, 0, ',', '.') }}</span>
                            @else
                                <span class="nominal-transfer">Rp{{ number_format($item->nominal, 0, ',', '.') }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Dicetak otomatis oleh sistem MONEA pada {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB.
    </div>
</body>
</html>
