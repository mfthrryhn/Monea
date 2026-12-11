
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Setoran Tabungan</title>

    <style>
        @page {
            margin: 35px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #263445;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }

        .receipt {
            border: 1px solid #dbe4ef;
            padding: 28px;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .brand {
            color: #17478d;
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .tagline {
            color: #64748b;
            font-size: 10px;
            margin-top: 5px;
        }

        .receipt-title {
            text-align: right;
            color: #17478d;
            font-size: 17px;
            font-weight: bold;
        }

        .receipt-number {
            text-align: right;
            color: #64748b;
            font-size: 10px;
            margin-top: 8px;
        }

        .section-title {
            color: #17478d;
            font-size: 12px;
            font-weight: bold;
            margin-top: 23px;
            margin-bottom: 10px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 10px 6px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: top;
        }

        .label {
            width: 35%;
            color: #64748b;
        }

        .separator {
            width: 15px;
            text-align: center;
        }

        .value {
            color: #263445;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            padding: 5px 10px;
            font-size: 10px;
            font-weight: bold;
        }

        .amount-box {
            margin-top: 25px;
            padding: 20px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }

        .amount-label {
            color: #475569;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .amount {
            color: #17478d;
            font-size: 25px;
            font-weight: bold;
        }

        .description {
            margin-top: 20px;
            padding: 13px;
            background: #f8fafc;
            border-left: 3px solid #2563eb;
            color: #475569;
            line-height: 1.7;
        }

        .footer {
            margin-top: 40px;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signature {
            width: 50%;
            text-align: center;
            color: #64748b;
            font-size: 10px;
            vertical-align: top;
        }

        .signature-space {
            height: 65px;
        }

        .signature-name {
            display: inline-block;
            min-width: 130px;
            padding-top: 8px;
            border-top: 1px solid #94a3b8;
            color: #263445;
            font-weight: bold;
        }

        .footer-note {
            text-align: center;
            margin-top: 35px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 9px;
            line-height: 1.7;
        }
    </style>
</head>

<body>

<div class="receipt">

    {{-- HEADER --}}
    <div class="header">
        <table class="header-table">
            <tr>
                <td width="55%">
                    <div class="brand">MONEA</div>
                    <div class="tagline">
                        Smart Money, Better Future
                    </div>
                </td>

                <td width="45%">
                    <div class="receipt-title">
                        KWITANSI SETORAN
                    </div>

                    <div class="receipt-number">
                        Nomor: {{ $nomorKwitansi }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- INFORMASI PENYETOR --}}
    <div class="section-title">
        INFORMASI PENYETOR
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Nama Pengguna</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $pengguna->name }}
            </td>
        </tr>

        <tr>
            <td class="label">Email</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $pengguna->email }}
            </td>
        </tr>

        <tr>
            <td class="label">Tanggal Setoran</td>
            <td class="separator">:</td>
            <td class="value">
                {{ \Carbon\Carbon::parse($transaction->tanggal)->locale('id')->translatedFormat('d F Y') }}
            </td>
        </tr>

        <tr>
            <td class="label">Status Transaksi</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="status">BERHASIL</span>
            </td>
        </tr>
    </table>

    {{-- INFORMASI TABUNGAN --}}
    <div class="section-title">
        INFORMASI TABUNGAN
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Nama Target</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $goal->nama_target }}
            </td>
        </tr>

        <tr>
            <td class="label">Dompet Sumber</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $transaction->fromAllocation?->category?->nama ?? '-' }}
            </td>
        </tr>

        <tr>
            <td class="label">Target Tabungan</td>
            <td class="separator">:</td>
            <td class="value">
                Rp {{ number_format((float) $goal->target_nominal, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td class="label">Total Terkumpul</td>
            <td class="separator">:</td>
            <td class="value">
                Rp {{ number_format((float) $goal->terkumpul, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td class="label">Status Target</td>
            <td class="separator">:</td>
            <td class="value">
                {{ ucfirst($goal->status) }}
            </td>
        </tr>
    </table>

    {{-- NOMINAL SETORAN --}}
    <div class="amount-box">
        <div class="amount-label">
            TOTAL NOMINAL SETORAN
        </div>

        <div class="amount">
            Rp {{ number_format((float) $transaction->nominal, 0, ',', '.') }}
        </div>
    </div>

    {{-- KETERANGAN --}}
    <div class="description">
        <strong>Keterangan Setoran:</strong><br>

        {{ $transaction->keterangan ?: 'Setoran tabungan ' . $goal->nama_target }}
    </div>

    {{-- TANDA TANGAN --}}
    <div class="footer">
        <table class="footer-table">
            <tr>
                <td class="signature">
                    Penyetor,

                    <div class="signature-space"></div>

                    <div class="signature-name">
                        {{ $pengguna->name }}
                    </div>
                </td>

                <td class="signature">
                    Penerima,

                    <div class="signature-space"></div>

                    <div class="signature-name">
                        MONEA
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="footer-note">
        Kwitansi ini dibuat secara otomatis oleh sistem MONEA.<br>
        Simpan dokumen ini sebagai bukti setoran tabungan Anda.
        <br>
        Smart Money, Better Future.
    </div>

</div>

</body>
</html>
