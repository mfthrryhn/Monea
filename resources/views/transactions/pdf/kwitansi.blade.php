
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Transaksi</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #263445;
            font-size: 12px;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            padding-bottom: 18px;
            border-bottom: 2px solid #2563eb;
        }

        .logo {
            color: #2563eb;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .judul {
            margin-top: 5px;
            font-size: 17px;
            font-weight: bold;
            color: #142b4a;
        }

        .subjudul {
            color: #64748b;
            font-size: 10px;
        }

        .nomor {
            margin-top: 20px;
            padding: 12px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 5px;
        }

        .nomor strong {
            color: #1d4ed8;
        }

        .bagian {
            margin-top: 22px;
        }

        .bagian h3 {
            margin-bottom: 10px;
            padding-bottom: 7px;
            color: #142b4a;
            font-size: 13px;
            border-bottom: 1px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail td {
            padding: 8px 5px;
            vertical-align: top;
        }

        .detail td:first-child {
            width: 35%;
            color: #64748b;
        }

        .detail td:last-child {
            font-weight: bold;
        }

        .total {
            margin-top: 20px;
            padding: 17px;
            text-align: center;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 6px;
        }

        .total-label {
            color: #64748b;
            font-size: 11px;
        }

        .total-nominal {
            margin-top: 4px;
            color: #1d4ed8;
            font-size: 23px;
            font-weight: bold;
        }

        .keterangan {
            margin-top: 20px;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
        }

        .footer {
            margin-top: 45px;
            text-align: center;
            color: #64748b;
            font-size: 10px;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .pemasukan {
            color: #15803d;
            background: #dcfce7;
        }

        .pengeluaran {
            color: #b91c1c;
            background: #fee2e2;
        }

        .transfer {
            color: #1d4ed8;
            background: #dbeafe;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="logo">MONEA</div>
        <div class="judul">KWITANSI TRANSAKSI</div>
        <div class="subjudul">Bukti Pencatatan Transaksi Keuangan</div>
    </div>

    <div class="nomor">
        <table>
            <tr>
                <td>Nomor Kwitansi</td>
                <td align="right">
                    <strong>{{ $nomorKwitansi }}</strong>
                </td>
            </tr>
        </table>
    </div>

    <div class="bagian">
        <h3>Informasi Transaksi</h3>

        <table class="detail">
            <tr>
                <td>Nama Pengguna</td>
                <td>{{ $pengguna->name }}</td>
            </tr>

            <tr>
                <td>Email</td>
                <td>{{ $pengguna->email }}</td>
            </tr>

            <tr>
                <td>Tanggal Transaksi</td>
                <td>{{ \Carbon\Carbon::parse($transaction->tanggal)->format('d F Y') }}</td>
            </tr>

            <tr>
                <td>Jenis Transaksi</td>
                <td>
                    @if($transaction->jenis == 'pemasukan')
                        <span class="status pemasukan">PEMASUKAN</span>
                    @elseif($transaction->jenis == 'pengeluaran')
                        <span class="status pengeluaran">PENGELUARAN</span>
                    @else
                        <span class="status transfer">TRANSFER</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="bagian">
        <h3>Rincian Transaksi</h3>

        <table class="detail">
            @if($transaction->jenis == 'pemasukan')
                <tr>
                    <td>Dana Masuk Ke</td>
                    <td>Saldo Utama</td>
                </tr>
            @elseif($transaction->jenis == 'pengeluaran')
                <tr>
                    <td>Dompet Sumber</td>
                    <td>
                        {{ $transaction->fromAllocation->category->nama ?? '-' }}
                    </td>
                </tr>
            @else
                <tr>
                    <td>Dompet Asal</td>
                    <td>
                        {{ $transaction->fromAllocation->category->nama ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <td>Dompet Tujuan</td>
                    <td>
                        {{ $transaction->toAllocation->category->nama ?? '-' }}
                    </td>
                </tr>
            @endif

            <tr>
                <td>Keterangan</td>
                <td>{{ $transaction->keterangan ?: '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="total">
        <div class="total-label">TOTAL NOMINAL TRANSAKSI</div>
        <div class="total-nominal">
            Rp{{ number_format($transaction->nominal, 0, ',', '.') }}
        </div>
    </div>

    <div class="keterangan">
        <strong>Catatan:</strong><br>
        Kwitansi ini merupakan bukti pencatatan transaksi yang
        diterbitkan oleh aplikasi MONEA.
    </div>

    <div class="footer">
        <strong>MONEA - Smart Money, Better Future</strong><br>
        Kwitansi dibuat secara otomatis oleh sistem.<br>
        Tidak memerlukan tanda tangan atau stempel.
    </div>

</body>
</html>
