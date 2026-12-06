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
            border-bottom: 2px solid #2878D0;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .brand {
            color: #2059C8;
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
            color: #15803D;
        }

        .merah {
            color: #DC2626;
        }

        h2 {
            font-size: 12px;
            margin: 18px 0 8px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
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
    @php
        $rupiah = fn (float|int $nilai): string => ((float) $nilai < 0 ? '-Rp ' : 'Rp ')
            .number_format(abs((float) $nilai), 0, ',', '.');
        $persen = fn (float|int $nilai): string => number_format((float) $nilai, 1, ',', '.').'%';
    @endphp

    <div class="header">
        <div class="brand">Monea</div>
        <div class="judul">Laporan Keuangan</div>
        <div class="muted">Periode {{ $labelPeriode }}</div>
    </div>

    <table class="ringkasan">
        <tr>
            <td>
                <div class="label">Total Pemasukan</div>
                <div class="nilai hijau">{{ $rupiah($totalPemasukan) }}</div>
            </td>
            <td>
                <div class="label">Total Pengeluaran</div>
                <div class="nilai merah">{{ $rupiah($totalPengeluaran) }}</div>
            </td>
            <td>
                <div class="label">Saldo Bersih</div>
                <div class="nilai">{{ $rupiah($saldoBersih) }}</div>
            </td>
            <td>
                <div class="label">Rasio Tabungan</div>
                <div class="nilai">{{ $persen($rasioTabungan) }}</div>
            </td>
        </tr>
    </table>

    <h2>Pemasukan per Kategori</h2>

    @if ($kategoriPemasukan->isEmpty())
        <p class="kosong">Belum ada pemasukan pada periode ini.</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th class="kanan">Total</th>
                    <th class="kanan">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategoriPemasukan as $kategori)
                    <tr>
                        <td>{{ $kategori['nama'] }}</td>
                        <td class="kanan hijau">{{ $rupiah($kategori['total']) }}</td>
                        <td class="kanan">{{ $persen($kategori['persen']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Pengeluaran per Kategori</h2>

    @if ($kategoriPengeluaran->isEmpty())
        <p class="kosong">Belum ada pengeluaran pada periode ini.</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th class="kanan">Total</th>
                    <th class="kanan">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategoriPengeluaran as $kategori)
                    <tr>
                        <td>{{ $kategori['nama'] }}</td>
                        <td class="kanan merah">{{ $rupiah($kategori['total']) }}</td>
                        <td class="kanan">{{ $persen($kategori['persen']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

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
                    <th class="kanan">Sisa Saldo</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($realisasiBudget as $budget)
                    <tr>
                        <td>{{ $budget['nama'] }}</td>
                        <td class="kanan">{{ $rupiah($budget['terpakai']) }}</td>
                        <td class="kanan">{{ $rupiah($budget['batas']) }}</td>
                        <td class="kanan">{{ $persen($budget['persen']) }}</td>
                        <td class="kanan">{{ $rupiah($budget['saldo']) }}</td>
                        <td>
                            @if ($budget['status'] === 'merah')
                                <span class="merah">Melebihi {{ $rupiah($budget['lebih']) }}</span>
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
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Dompet / Kategori</th>
                    <th>Keterangan</th>
                    <th class="kanan">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi as $item)
                    <tr>
                        <td>{{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                        <td>{{ ucfirst($item->jenis) }}</td>
                        <td>
                            @if ($item->jenis === 'transfer')
                                {{ $item->fromAllocation?->category?->nama ?? 'Dompet asal' }}
                                &rarr;
                                {{ $item->toAllocation?->category?->nama ?? 'Dompet tujuan' }}
                            @else
                                {{ $item->jenis === 'pemasukan'
                                    ? ($item->toAllocation?->category?->nama ?? 'Tanpa kategori')
                                    : ($item->fromAllocation?->category?->nama ?? 'Tanpa kategori') }}
                            @endif
                        </td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                        <td class="kanan {{ $item->jenis === 'pemasukan' ? 'hijau' : ($item->jenis === 'pengeluaran' ? 'merah' : '') }}">
                            {{ $item->jenis === 'pemasukan' ? '+' : ($item->jenis === 'pengeluaran' ? '-' : '') }}{{ $rupiah($item->nominal) }}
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
