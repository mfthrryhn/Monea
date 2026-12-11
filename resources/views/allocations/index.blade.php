
@extends('layouts.app')

@section('title', 'Alokasi Bulanan')
@section('page-title', 'Alokasi Bulanan')

@section('content')

@php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    // Saldo Utama pengguna.
    $saldoUtama = (float) (auth()->user()->saldo_utama ?? 0);

    // Mencari anggaran aktif untuk bulan berjalan.
    $anggaranAktif = $budgets->first(function ($budget) {
        return $budget->status === 'aktif'
            && (int) $budget->bulan === (int) now()->month
            && (int) $budget->tahun === (int) now()->year;
    });

    // Total alokasi dari anggaran aktif bulan berjalan.
    $totalDialokasikan = $anggaranAktif
        ? (float) $anggaranAktif->allocations->sum('jumlah_alokasi')
        : 0;

    // Total saldo yang masih tersimpan di dompet aktif.
    $totalSaldoDompet = $anggaranAktif
        ? (float) $anggaranAktif->allocations->sum('saldo')
        : 0;

    // Sisa dana yang belum dialokasikan dari anggaran aktif.
    $sisaAnggaran = $anggaranAktif
        ? max(0, (float) $anggaranAktif->total_uang - $totalDialokasikan)
        : 0;
@endphp

<style>
    .alokasi-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 125px;
        height: 100%;
        padding: 21px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .05);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .alokasi-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, .09);
    }

    .alokasi-stat-label {
        margin-bottom: 8px;
        color: #64748b;
        font-size: 13px;
    }

    .alokasi-stat h3 {
        margin: 0;
        color: #142b4a;
        font-size: 23px;
        font-weight: 700;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .alokasi-stat-description {
        display: block;
        margin-top: 5px;
        color: #94a3b8;
        font-size: 11px;
    }

    .alokasi-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 20px;
    }

    .alokasi-icon-blue {
        color: #2563eb;
        background: #dbeafe;
    }

    .alokasi-icon-green {
        color: #059669;
        background: #d1fae5;
    }

    .alokasi-icon-orange {
        color: #b45309;
        background: #fef3c7;
    }

    .alokasi-icon-purple {
        color: #9333ea;
        background: #f3e8ff;
    }

    /* Panel utama */
    .alokasi-panel {
        margin-bottom: 22px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .05);
    }

    .alokasi-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 22px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    .alokasi-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alokasi-heading-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #2563eb;
        background: #dbeafe;
        border-radius: 12px;
        font-size: 20px;
    }

    .alokasi-heading h5 {
        margin: 0 0 4px;
        color: #142b4a;
        font-size: 17px;
        font-weight: 700;
    }

    .alokasi-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .alokasi-panel-body {
        padding: 22px;
    }

    /* Tombol */
    .btn-tambah-alokasi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        color: #fff !important;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        transition: .2s ease;
    }

    .btn-tambah-alokasi:hover {
        color: #fff;
        background: #1d4ed8;
        border-color: #1d4ed8;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
    }

    .btn-alokasi-disabled {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        color: #64748b;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: not-allowed;
    }

    /* Informasi anggaran aktif */
    .alokasi-info-aktif {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        margin-bottom: 20px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
    }

    .alokasi-info-aktif i {
        margin-top: 2px;
        color: #2563eb;
    }

    .alokasi-info-aktif strong {
        display: block;
        margin-bottom: 3px;
        color: #1e40af;
        font-size: 13px;
    }

    .alokasi-info-aktif p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
    }

    /* Tabel */
    .alokasi-table-wrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .alokasi-table {
        width: 100%;
        min-width: 850px;
        margin: 0;
        background: #fff;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }

    .alokasi-table thead th {
        padding: 15px 13px;
        color: #142b4a;
        background: #eff6ff;
        border-right: 1px solid #dbeafe;
        border-bottom: 2px solid #dbeafe;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        vertical-align: middle;
    }

    .alokasi-table thead th:last-child {
        border-right: 0;
    }

    .alokasi-table tbody td {
        padding: 14px 13px;
        color: #475569;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .alokasi-table tbody td:last-child {
        border-right: 0;
    }

    .alokasi-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .alokasi-table tbody tr:hover {
        background: #f8fbff;
    }

    .alokasi-periode {
        color: #142b4a;
        font-weight: 700;
        white-space: nowrap;
    }

    .alokasi-nominal {
        color: #142b4a !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .alokasi-dialokasikan {
        color: #059669 !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .alokasi-sisa {
        color: #2563eb !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .alokasi-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-aktif {
        color: #15803d;
        background: #dcfce7;
    }

    .status-selesai {
        color: #475569;
        background: #e2e8f0;
    }

    /* Tombol aksi */
    .alokasi-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    .alokasi-actions .btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 7px;
        font-size: 12px;
        transition: .2s ease;
    }

    .btn-detail-alokasi {
        color: #2563eb;
        background: #dbeafe;
        border: 1px solid #bfdbfe;
    }

    .btn-detail-alokasi:hover {
        color: #fff;
        background: #2563eb;
    }

    .btn-edit-alokasi {
        color: #b45309;
        background: #fef3c7;
        border: 1px solid #fde68a;
    }

    .btn-edit-alokasi:hover {
        color: #fff;
        background: #d97706;
    }

    .btn-hapus-alokasi {
        color: #dc2626;
        background: #fee2e2;
        border: 1px solid #fecaca;
    }

    .btn-hapus-alokasi:hover {
        color: #fff;
        background: #dc2626;
    }

    /* Tampilan kosong */
    .alokasi-empty {
        padding: 45px 20px !important;
        text-align: center;
    }

    .alokasi-empty-icon {
        margin-bottom: 12px;
        color: #94a3b8;
        font-size: 42px;
    }

    .alokasi-empty h6 {
        margin-bottom: 7px;
        color: #334155;
        font-size: 15px;
        font-weight: 700;
    }

    .alokasi-empty p {
        margin-bottom: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .alokasi-panel-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 16px;
        }

        .alokasi-panel-body {
            padding: 14px;
        }

        .alokasi-stat {
            padding: 16px;
        }

        .alokasi-stat h3 {
            font-size: 20px;
        }

        .alokasi-panel-header > a {
            width: 100%;
        }
    }
</style>

<div class="container-fluid px-0">

    {{-- RINGKASAN KEUANGAN --}}
    <div class="row mb-2">

        {{-- SALDO UTAMA --}}
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="alokasi-stat">

                <div>
                    <div class="alokasi-stat-label">Saldo Utama</div>

                    <h3>
                        Rp {{ number_format($saldoUtama, 0, ',', '.') }}
                    </h3>

                    <span class="alokasi-stat-description">
                        Dana tersedia untuk dialokasikan
                    </span>
                </div>

                <div class="alokasi-stat-icon alokasi-icon-blue">
                    <i class="fas fa-wallet"></i>
                </div>

            </div>
        </div>

        {{-- TOTAL DIALOKASIKAN --}}
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="alokasi-stat">

                <div>
                    <div class="alokasi-stat-label">Total Dialokasikan</div>

                    <h3>
                        Rp {{ number_format($totalDialokasikan, 0, ',', '.') }}
                    </h3>

                    <span class="alokasi-stat-description">
                        Anggaran aktif bulan ini
                    </span>
                </div>

                <div class="alokasi-stat-icon alokasi-icon-green">
                    <i class="fas fa-chart-pie"></i>
                </div>

            </div>
        </div>

        {{-- SISA SALDO DOMPET --}}
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="alokasi-stat">

                <div>
                    <div class="alokasi-stat-label">Sisa Saldo Dompet</div>

                    <h3>
                        Rp {{ number_format($totalSaldoDompet, 0, ',', '.') }}
                    </h3>

                    <span class="alokasi-stat-description">
                        Belum digunakan
                    </span>
                </div>

                <div class="alokasi-stat-icon alokasi-icon-purple">
                    <i class="fas fa-piggy-bank"></i>
                </div>

            </div>
        </div>

        {{-- SISA BELUM DIALOKASIKAN --}}
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="alokasi-stat">

                <div>
                    <div class="alokasi-stat-label">Belum Dialokasikan</div>

                    <h3>
                        Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}
                    </h3>

                    <span class="alokasi-stat-description">
                        Sisa dana anggaran aktif
                    </span>
                </div>

                <div class="alokasi-stat-icon alokasi-icon-orange">
                    <i class="fas fa-coins"></i>
                </div>

            </div>
        </div>

    </div>

    {{-- INFORMASI ANGGARAN BULAN BERJALAN --}}
    @if($anggaranAktif)

        <div class="alokasi-info-aktif">

            <i class="fas fa-info-circle"></i>

            <div>
                <strong>
                    Anggaran {{ $namaBulan[$anggaranAktif->bulan] ?? '-' }}
                    {{ $anggaranAktif->tahun }} sudah dibuat.
                </strong>

                <p>
                    Kamu dapat melihat detail atau mengubah pembagian dana
                    melalui tombol aksi pada daftar alokasi.
                </p>
            </div>

        </div>

    @endif

    {{-- DAFTAR ALOKASI --}}
    <div class="alokasi-panel">

        <div class="alokasi-panel-header">

            <div class="alokasi-heading">

                <div class="alokasi-heading-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div>
                    <h5>Daftar Alokasi Bulanan</h5>

                    <p>
                        Kelola dan pantau pembagian anggaran bulanan.
                    </p>
                </div>

            </div>

            @if($anggaranAktif)

                <span class="btn-alokasi-disabled"
                      title="Anggaran bulan berjalan sudah dibuat">

                    <i class="fas fa-check-circle"></i>
                    Anggaran Bulan Ini Sudah Dibuat

                </span>

            @else

                <a href="{{ route('allocations.create') }}"
                   class="btn-tambah-alokasi">

                    <i class="fas fa-plus"></i>
                    Tambah Alokasi

                </a>

            @endif

        </div>

        <div class="alokasi-panel-body">

            <div class="alokasi-table-wrap">

                <table class="alokasi-table">

                    <thead>
                        <tr>
                            <th width="55" class="text-center">No.</th>
                            <th>Periode</th>
                            <th>Dana Anggaran</th>
                            <th>Total Dialokasikan</th>
                            <th>Belum Dialokasikan</th>
                            <th>Status</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($budgets as $index => $budget)

                            @php
                                $totalAlokasi = (float) $budget->allocations->sum('jumlah_alokasi');

                                $sisa = max(
                                    0,
                                    (float) $budget->total_uang - $totalAlokasi
                                );

                                $statusAktif = ($budget->status ?? 'aktif') === 'aktif';
                            @endphp

                            <tr>

                                <td class="text-center">
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    <div class="alokasi-periode">
                                        {{ $namaBulan[$budget->bulan] ?? '-' }}
                                        {{ $budget->tahun }}
                                    </div>
                                </td>

                                <td class="alokasi-nominal">
                                    Rp {{ number_format($budget->total_uang, 0, ',', '.') }}
                                </td>

                                <td class="alokasi-dialokasikan">
                                    Rp {{ number_format($totalAlokasi, 0, ',', '.') }}
                                </td>

                                <td class="alokasi-sisa">
                                    Rp {{ number_format($sisa, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($statusAktif)
                                        <span class="alokasi-status status-aktif">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="alokasi-status status-selesai">
                                            <i class="fas fa-lock mr-1"></i>
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                <td>

                                    <div class="alokasi-actions">

                                        {{-- DETAIL --}}
                                        <a href="{{ route('allocations.show', $budget->id) }}"
                                           class="btn btn-detail-alokasi"
                                           title="Lihat detail"
                                           aria-label="Lihat detail">

                                            <i class="fas fa-eye"></i>

                                        </a>

                                        @if($statusAktif)

                                            {{-- EDIT --}}
                                            <a href="{{ route('allocations.edit', $budget->id) }}"
                                               class="btn btn-edit-alokasi"
                                               title="Edit alokasi"
                                               aria-label="Edit alokasi">

                                                <i class="fas fa-pen"></i>

                                            </a>

                                            {{-- HAPUS --}}
                                            <form action="{{ route('allocations.destroy', $budget->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus alokasi ini? Saldo dompet yang tersisa akan dikembalikan ke Saldo Utama.')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-hapus-alokasi"
                                                        title="Hapus alokasi"
                                                        aria-label="Hapus alokasi">

                                                    <i class="fas fa-trash-alt"></i>

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="alokasi-empty">

                                    <div class="alokasi-empty-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>

                                    <h6>Belum Ada Alokasi Bulanan</h6>

                                    <p>
                                        Kamu belum membuat pembagian Saldo Utama
                                        ke dompet bulanan.
                                    </p>

                                    <a href="{{ route('allocations.create') }}"
                                       class="btn-tambah-alokasi mt-3">

                                        <i class="fas fa-plus"></i>
                                        Tambah Alokasi Pertama

                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
