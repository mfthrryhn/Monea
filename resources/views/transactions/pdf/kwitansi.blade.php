<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Transaksi - {{ $nomorKwitansi }}</title>
    <style>
        @page { margin: 28px 32px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #263445;
            line-height: 1.5;
            margin: 0;
        }
        .header {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .brand {
            font-size: 24px;
            font-weight: bold;
            color: #142b4a;
            letter-spacing: 1px;
            margin: 0;
        }
        .tagline {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }
        .doc-title {
            margin-top: 10px;
            font-size: 14px;
            font-weight: bold;
            color: #2563eb;
            letter-spacing: 0.5px;
        }
        .kwitansi-box {
            display: inline-block;
            margin-top: 8px;
            padding: 8px 12px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            border-radius: 6px;
            font-size: 11px;
            color: #1e3a5f;
        }
        .section { margin-bottom: 16px; }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #142b4a;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 8px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e2e8f0;
        }
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 5px 0; vertical-align: top; }
        .info-label { width: 180px; color: #64748b; }
        .info-sep { width: 14px; color: #64748b; }
        .info-value { color: #263445; font-weight: normal; }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1d4ed8; }
        .total-box {
            margin-top: 16px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            border-radius: 8px;
            padding: 14px 16px;
        }
        .total-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .total-value {
            font-size: 20px;
            font-weight: bold;
            color: #142b4a;
        }
        .note-box {
            margin-top: 18px;
            padding: 10px 12px;
            border: 1px dashed #cbd5e1;
            border-radius: 6px;
            background: #f8fafc;
            color: #475569;
            font-size: 10px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 10px;
            color: #64748b;
        }
        .muted { color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">MONEA</div>
        <div class="tagline">Smart Money, Better Future</div>
        <div class="doc-title">KWITANSI TRANSAKSI</div>
        <div class="kwitansi-box">
            <strong>Nomor Kwitansi:</strong> {{ $nomorKwitansi }}
        </div>
    </div>

    <div class="section">
        <div class="section-title">Informasi Pengguna</div>
        <table class="info-table">
            <tr>
                <td class="info-label">Nama</td>
                <td class="info-sep">:</td>
                <td class="info-value">{{ $transaksi->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Email</td>
                <td class="info-sep">:</td>
                <td class="info-value">{{ $transaksi->user->email ?? '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Tanggal Transaksi</td>
                <td class="info-sep">:</td>
                <td class="info-value">{{ $transaksi->tanggal->locale('id')->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="info-label">Jenis Transaksi</td>
                <td class="info-sep">:</td>
                <td class="info-value">
                    @if ($transaksi->jenis === 'pemasukan')
                        <span class="badge badge-success">Pemasukan</span>
                    @elseif ($transaksi->jenis === 'pengeluaran')
                        <span class="badge badge-danger">Pengeluaran</span>
                    @else
                        <span class="badge badge-info">Transfer</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Rincian Transaksi</div>
        <table class="info-table">
            @if ($transaksi->jenis === 'pemasukan')
                <tr>
                    <td class="info-label">Dana Masuk Ke</td>
                    <td class="info-sep">:</td>
                    <td class="info-value">Saldo Utama</td>
                </tr>
            @elseif ($transaksi->jenis === 'pengeluaran')
                <tr>
                    <td class="info-label">Dompet Sumber</td>
                    <td class="info-sep">:</td>
                    <td class="info-value">{{ $transaksi->fromAllocation?->category?->nama ?? '-' }}</td>
                </tr>
            @else
                <tr>
                    <td class="info-label">Dompet Asal</td>
                    <td class="info-sep">:</td>
                    <td class="info-value">{{ $transaksi->fromAllocation?->category?->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="info-label">Dompet Tujuan</td>
                    <td class="info-sep">:</td>
                    <td class="info-value">{{ $transaksi->toAllocation?->category?->nama ?? '-' }}</td>
                </tr>
            @endif
            <tr>
                <td class="info-label">Keterangan</td>
                <td class="info-sep">:</td>
                <td class="info-value">{{ $transaksi->keterangan ?: '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Tanggal Cetak</td>
                <td class="info-sep">:</td>
                <td class="info-value">{{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <div class="total-box">
        <div class="total-label">Total Nominal Transaksi</div>
        <div class="total-value">Rp{{ number_format($transaksi->nominal, 0, ',', '.') }}</div>
    </div>

    <div class="note-box">
        <strong>Catatan:</strong> Kwitansi ini dihasilkan secara otomatis oleh sistem MONEA sebagai bukti pencatatan transaksi keuangan pribadi.
    </div>

    <div class="footer">
        Dokumen ini dicetak otomatis oleh sistem MONEA. Tidak memerlukan tanda tangan atau stempel.
    </div>
</body>
</html>
