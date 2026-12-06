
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

    $totalAnggaran = $budgets->sum('total_uang');

    $totalDialokasikan = $budgets->sum(
        fn($budget) => $budget->allocations->sum('jumlah_alokasi')
    );

    $sisaAnggaran = $totalAnggaran - $totalDialokasikan;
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
        font-size: 24px;
        font-weight: 700;
        line-height: 1.3;
        overflow-wrap: anywhere;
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

    /* Tombol tambah */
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

    /* Tabel */
    .alokasi-table-wrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .alokasi-table {
        width: 100%;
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

    /* Detail */
    .btn-detail-alokasi {
        color: #2563eb;
        background: #dbeafe;
        border: 1px solid #bfdbfe;
    }

    .btn-detail-alokasi:hover {
        color: #fff;
        background: #2563eb;
    }

    /* Edit */
    .btn-edit-alokasi {
        color: #b45309;
        background: #fef3c7;
        border: 1px solid #fde68a;
    }

    .btn-edit-alokasi:hover {
        color: #fff;
        background: #d97706;
    }

    /* Hapus */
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
            font-size: 21px;
        }
    }
</style>

<div class="container-fluid px-0">

    {{-- RINGKASAN ALOKASI --}}
    <div class="row mb-2">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="alokasi-stat">
                <div>
                    <div class="alokasi-stat-label">Total Anggaran</div>
                    <h3>Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</h3>
                </div>

                <div class="alokasi-stat-icon alokasi-icon-blue">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="alokasi-stat">
                <div>
                    <div class="alokasi-stat-label">Total Dialokasikan</div>
                    <h3>Rp {{ number_format($totalDialokasikan, 0, ',', '.') }}</h3>
                </div>

                <div class="alokasi-stat-icon alokasi-icon-green">
                    <i class="fas fa-chart-pie"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="alokasi-stat">
                <div>
                    <div class="alokasi-stat-label">Sisa Belum Dialokasikan</div>
                    <h3>Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}</h3>
                </div>

                <div class="alokasi-stat-icon alokasi-icon-orange">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR ALOKASI --}}
    <div class="alokasi-panel">

        <div class="alokasi-panel-header">

            <div class="alokasi-heading">
                <div class="alokasi-heading-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div>
                    <h5>Daftar Alokasi Bulanan</h5>
                    <p>Kelola dan pantau pembagian anggaran bulanan.</p>
                </div>
            </div>

            <a href="{{ route('allocations.create') }}" class="btn-tambah-alokasi">
                <i class="fas fa-plus"></i>
                Tambah Alokasi
            </a>

        </div>

        <div class="alokasi-panel-body">

            <div class="alokasi-table-wrap">

                <table class="alokasi-table">

                    <thead>
                        <tr>
                            <th width="55" class="text-center">No.</th>
                            <th>Periode</th>
                            <th>Total Uang</th>
                            <th>Total Dialokasikan</th>
                            <th>Sisa Anggaran</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($budgets as $index => $budget)

                            @php
                                $totalAlokasi = $budget->allocations->sum('jumlah_alokasi');
                                $sisa = $budget->total_uang - $totalAlokasi;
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
                                    <div class="alokasi-actions">

                                        {{-- Tombol Detail --}}
                                        <a href="{{ route('allocations.show', $budget->id) }}"
                                           class="btn btn-detail-alokasi"
                                           title="Lihat detail"
                                           aria-label="Lihat detail">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('allocations.edit', $budget->id) }}"
                                           class="btn btn-edit-alokasi"
                                           title="Edit alokasi"
                                           aria-label="Edit alokasi">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('allocations.destroy', $budget->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus alokasi ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-hapus-alokasi"
                                                    title="Hapus alokasi"
                                                    aria-label="Hapus alokasi">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="alokasi-empty">

                                    <div class="alokasi-empty-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>

                                    <h6>Belum Ada Alokasi Bulanan</h6>

                                    <p>
                                        Data pembagian anggaran bulanan akan ditampilkan di sini.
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
