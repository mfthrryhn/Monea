
@extends('layouts.app')

@section('title', 'Detail Target Tabungan')
@section('page-title', 'Detail Target Tabungan')

@section('content')

<style>
    .saving-detail-card {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.035);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .saving-detail-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f4;
    }

    .saving-detail-icon {
        width: 42px;
        height: 42px;
        background: #eaf2ff;
        color: #2563eb;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .saving-detail-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: #263445;
        margin-bottom: 3px;
    }

    .saving-detail-header p {
        font-size: 12px;
        color: #8994a3;
        margin: 0;
    }

    .saving-detail-body {
        padding: 22px;
    }

    .saving-summary-card {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.025);
        height: 100%;
    }

    .saving-summary-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .saving-summary-label {
        color: #8994a3;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .saving-summary-value {
        color: #263445;
        font-size: 19px;
        font-weight: 700;
        margin: 0;
        word-break: break-word;
    }

    .saving-summary-icon {
        width: 43px;
        height: 43px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .saving-blue {
        background: #eaf2ff;
        color: #2563eb;
    }

    .saving-green {
        background: #e8f8ef;
        color: #16a34a;
    }

    .saving-orange {
        background: #fff4e5;
        color: #ea8a16;
    }

    .saving-progress {
        height: 13px;
        border-radius: 20px;
        background: #edf1f5;
        overflow: hidden;
    }

    .saving-progress .progress-bar {
        border-radius: 20px;
    }

    .saving-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .saving-info-row:last-child {
        margin-bottom: 0;
    }

    .saving-table {
        margin-bottom: 0;
    }

    .saving-table thead th {
        background: #f0f5ff;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        border-top: none;
        border-bottom: 1px solid #e5eaf0;
        padding: 13px 15px;
        white-space: nowrap;
    }

    .saving-table tbody td {
        font-size: 13px;
        color: #475569;
        padding: 13px 15px;
        vertical-align: middle;
        border-top: 1px solid #edf0f4;
    }

    .saving-detail-footer {
        padding: 13px 20px;
        background: #fafbfc;
        border-top: 1px solid #edf0f4;
        font-size: 12px;
        color: #8994a3;
    }

    .btn-saving-primary {
        background: #2563eb;
        border: 1px solid #2563eb;
        color: #fff;
        border-radius: 7px;
        padding: 9px 16px;
        font-size: 13px;
    }

    .btn-saving-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-saving-secondary {
        background: #fff;
        border: 1px solid #dce3ec;
        color: #64748b;
        border-radius: 7px;
        padding: 9px 16px;
        font-size: 13px;
    }

    .btn-saving-secondary:hover {
        background: #f1f5f9;
        color: #334155;
    }

    .btn-saving-receipt {
        display: inline-block;
        background: #fff;
        border: 1px solid #2563eb;
        color: #2563eb;
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        text-decoration: none;
    }

    .btn-saving-receipt:hover {
        background: #2563eb;
        color: #fff;
        text-decoration: none;
    }

    @media (max-width: 576px) {
        .saving-detail-body {
            padding: 16px;
        }

        .saving-summary-value {
            font-size: 16px;
        }

        .saving-page-actions {
            width: 100%;
            display: flex;
            gap: 8px;
        }

        .saving-page-actions .btn {
            flex: 1;
        }
    }
</style>

<div class="container-fluid">

    @php
        $target = (float) $goal->target_nominal;
        $terkumpul = (float) $goal->terkumpul;

        $persentase = $target > 0
            ? min(100, ($terkumpul / $target) * 100)
            : 0;

        $sisa = max(0, $target - $terkumpul);
    @endphp

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Header halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

        <div>
            <h5 class="font-weight-bold mb-1">
                {{ $goal->nama_target }}
            </h5>

            <p class="text-muted mb-0">
                Informasi dan perkembangan target tabungan.
            </p>
        </div>

        <div class="mt-2 saving-page-actions">

            <a href="{{ route('savings.index') }}"
               class="btn btn-saving-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali
            </a>

            @if($goal->status === 'aktif')
                <a href="{{ route('savings.contribute.form', $goal->id) }}"
                   class="btn btn-saving-primary">
                    <i class="fas fa-plus-circle mr-1"></i>
                    Tambah Setoran
                </a>
            @endif

        </div>

    </div>

    {{-- Ringkasan target --}}
    <div class="row">

        {{-- Target nominal --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="saving-summary-card">
                <div class="saving-summary-content">
                    <div>
                        <div class="saving-summary-label">
                            Nominal Target
                        </div>

                        <h5 class="saving-summary-value">
                            Rp {{ number_format($target, 0, ',', '.') }}
                        </h5>
                    </div>

                    <div class="saving-summary-icon saving-blue">
                        <i class="fas fa-bullseye"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Terkumpul --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="saving-summary-card">
                <div class="saving-summary-content">
                    <div>
                        <div class="saving-summary-label">
                            Tabungan Terkumpul
                        </div>

                        <h5 class="saving-summary-value">
                            Rp {{ number_format($terkumpul, 0, ',', '.') }}
                        </h5>
                    </div>

                    <div class="saving-summary-icon saving-green">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sisa target --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="saving-summary-card">
                <div class="saving-summary-content">
                    <div>
                        <div class="saving-summary-label">
                            Sisa Target
                        </div>

                        <h5 class="saving-summary-value">
                            Rp {{ number_format($sisa, 0, ',', '.') }}
                        </h5>
                    </div>

                    <div class="saving-summary-icon saving-orange">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        {{-- Perkembangan tabungan --}}
        <div class="col-lg-5">

            <div class="saving-detail-card">

                <div class="saving-detail-header">
                    <div class="saving-detail-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <div>
                        <h5>Perkembangan Tabungan</h5>
                        <p>Pantau pencapaian target tabunganmu.</p>
                    </div>
                </div>

                <div class="saving-detail-body">

                    <div class="text-center mb-4">
                        <h2 class="font-weight-bold mb-1"
                            style="color: #2563eb;">
                            {{ number_format($persentase, 1) }}%
                        </h2>

                        <span class="text-muted" style="font-size: 13px;">
                            Pencapaian Target
                        </span>
                    </div>

                    {{-- Progress bar --}}
                    <div class="progress saving-progress mb-3">
                        <div class="progress-bar bg-success"
                             role="progressbar"
                             style="width: {{ $persentase }}%;"
                             aria-valuenow="{{ $persentase }}"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                        <small class="text-muted">
                            Rp {{ number_format($terkumpul, 0, ',', '.') }}
                        </small>

                        <small class="text-muted">
                            Rp {{ number_format($target, 0, ',', '.') }}
                        </small>
                    </div>

                    <hr>

                    {{-- Status target --}}
                    <div class="saving-info-row">
                        <span class="text-muted">Status Target</span>

                        @if($goal->status === 'tercapai')
                            <span class="badge badge-success">
                                <i class="fas fa-check-circle mr-1"></i>
                                Target Tercapai
                            </span>
                        @else
                            <span class="badge badge-primary">
                                <i class="fas fa-spinner mr-1"></i>
                                Sedang Berjalan
                            </span>
                        @endif
                    </div>

                    {{-- Tanggal target --}}
                    <div class="saving-info-row">
                        <span class="text-muted">Tanggal Target</span>

                        <strong>
                            @if($goal->tanggal_target)
                                {{ \Carbon\Carbon::parse($goal->tanggal_target)->format('d/m/Y') }}
                            @else
                                -
                            @endif
                        </strong>
                    </div>

                    @if($goal->status === 'tercapai')
                        <div class="alert alert-success mt-4 mb-0">
                            <i class="fas fa-trophy mr-1"></i>
                            <strong>Selamat!</strong>
                            Kamu telah berhasil mencapai target tabungan ini.
                        </div>
                    @endif

                </div>
            </div>

        </div>

        {{-- Riwayat setoran --}}
        <div class="col-lg-7">

            <div class="saving-detail-card">

                <div class="saving-detail-header">
                    <div class="saving-detail-icon">
                        <i class="fas fa-history"></i>
                    </div>

                    <div>
                        <h5>Riwayat Setoran</h5>
                        <p>Daftar transaksi setoran target tabungan.</p>
                    </div>
                </div>

                <div class="table-responsive">

                    <table class="table table-hover saving-table">

                        <thead>
                            <tr>
                                <th style="width: 50px;">No.</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-right">Nominal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($transactions as $transaction)

                                <tr>
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($transaction->tanggal)->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        {{ $transaction->keterangan ?: 'Setoran tabungan' }}
                                    </td>

                                    <td class="text-right font-weight-bold text-success">
                                        Rp {{ number_format((float) $transaction->nominal, 0, ',', '.') }}
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('savings.kwitansi-setoran', $transaction->id) }}"
                                           class="btn-saving-receipt"
                                           title="Unduh kwitansi setoran PDF">

                                            <i class="fas fa-file-pdf mr-1"></i>
                                            Cetak Kwitansi

                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center py-5">

                                        <i class="fas fa-receipt fa-2x text-muted mb-3"></i>

                                        <h6 class="font-weight-bold">
                                            Belum Ada Setoran
                                        </h6>

                                        <p class="text-muted mb-0">
                                            Riwayat setoran akan muncul setelah kamu menambahkan tabungan.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if($transactions->isNotEmpty())
                    <div class="saving-detail-footer">
                        Total {{ $transactions->count() }} catatan setoran.
                        Klik tombol Cetak Kwitansi untuk mengunduh bukti setoran PDF.
                    </div>
                @endif

            </div>

        </div>

    </div>

</div>

@endsection