<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Monea — {{ $labelPeriode }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #0F172A;
            font-size: 11px;
            margin: 0;
        }

        .header {
            border-bottom: 2px solid #10B981;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .brand {
            color: #059669;
            font-size: 20px;
            font-weight: bold;
        }

        .judul {
            font-size: 16px;
            font-weight: bold;
            margin-top: 4px;
        }

        .muted {
            color: #64748B;
        }

        .ringkasan {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin-bottom: 16px;
        }

        .ringkasan td {
            width: 25%;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 10px;
            vertical-align: top;
        }

        .label {
            color: #64748B;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .nilai {
            font-size: 14px;
            font-weight: bold;
            margin-top: 4px;
        }

        .hijau {
            color: #059669;
        }

        .merah {
            color: #E11D48;
        }

        h2 {
            font-size: 12px;
            margin: 18px 0 8px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            text-align: left;
            color: #64748B;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #E2E8F0;
            padding: 6px 8px;
        }

        table.data td {
            border-bottom: 1px solid #F1F5F9;
            padding: 6px 8px;
            vertical-align: top;
        }

        table.data .kanan {
            text-align: right;
        }

        .kategori {
            color: #64748B;
            font-size: 9px;
        }

        .kosong {
            color: #64748B;
            font-style: italic;
        }

        .footer {
            margin-top: 20px;
            border-top: 1px solid #E2E8F0;
            padding-top: 8px;
            color: #94A3B8;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Monea</div>
        <div class="judul">Laporan Keuangan</div>
        <div class="muted">Periode {{ $labelPeriode }}</div>
    </div>

    <table class="ringkasan">
        <tr>
            <td>
                <div class="label">Total Pemasukan</div>
                <div class="nilai hijau">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Total Pengeluaran</div>
                <div class="nilai merah">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Saldo Bersih</div>
                <div class="nilai">Rp {{ number_format($saldoBersih, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Rasio Tabungan</div>
                <div class="nilai">{{ number_format($rasioTabungan, 1, ',', '.') }}%</div>
            </td>
        </tr>
    </table>

    <h2>Realisasi Budget</h2>

    @if ($realisasiBudget->isEmpty())
        <p class="kosong">Belum ada budget untuk periode ini.</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th class="kanan">Terpakai</th>
                    <th class="kanan">Budget</th>
                    <th class="kanan">Terpakai (%)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($realisasiBudget as $budget)
                    <tr>
                        <td>{{ $budget['nama'] }}</td>
                        <td class="kanan">Rp {{ number_format($budget['terpakai'], 0, ',', '.') }}</td>
                        <td class="kanan">Rp {{ number_format($budget['batas'], 0, ',', '.') }}</td>
                        <td class="kanan">{{ number_format($budget['persen'], 1, ',', '.') }}%</td>
                        <td>
                            @if ($budget['status'] === 'merah')
                                <span class="merah">Melebihi Rp {{ number_format($budget['lebih'], 0, ',', '.') }}</span>
                            @elseif ($budget['status'] === 'oranye')
                                Mendekati batas
                            @else
                                Aman
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Rincian Transaksi</h2>

    @if ($transaksi->isEmpty())
        <p class="kosong">Belum ada transaksi pada periode ini.</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>Transaksi</th>
                    <th>Tanggal</th>
                    <th class="kanan">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi as $item)
                    <tr>
                        <td>
                            {{ $item->keterangan }}
                            <div class="kategori">{{ $item->kategori?->nama ?? 'Tanpa kategori' }}</div>
                        </td>
                        <td>{{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="kanan {{ $item->tipe === 'pemasukan' ? 'hijau' : '' }}">
                            {{ $item->tipe === 'pemasukan' ? '+' : '-' }}Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Dibuat oleh Monea pada {{ now()->locale('id')->translatedFormat('d F Y H:i') }} WIB.
    </div>
</body>
</html>
