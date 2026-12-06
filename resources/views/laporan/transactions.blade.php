@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')

@php
    $rupiah = fn (float|int $nilai): string => ((float) $nilai < 0 ? '-Rp ' : 'Rp ')
        .number_format(abs((float) $nilai), 0, ',', '.');
@endphp

<div class="container-fluid px-0">

    @include('laporan._header')

    <section class="report-panel">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <div class="report-panel-title">Filter Transaksi</div>
                <p class="report-panel-subtitle">Cari transaksi berdasarkan jenis atau keterangan.</p>
            </div>

            <span class="small text-muted">{{ $transaksi->total() }} transaksi ditemukan</span>
        </div>

        <form method="GET" action="{{ route('reports.transactions') }}" class="form-row align-items-end">
            <input type="hidden" name="bulan" value="{{ $bulan }}">
            <input type="hidden" name="tahun" value="{{ $tahun }}">

            <div class="form-group col-12 col-md-3">
                <label for="jenis" class="small font-weight-bold">Jenis Transaksi</label>
                <select id="jenis" name="jenis" class="form-control">
                    <option value="">Semua jenis</option>
                    <option value="pemasukan" @selected($filterJenis === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected($filterJenis === 'pengeluaran')>Pengeluaran</option>
                    <option value="transfer" @selected($filterJenis === 'transfer')>Transfer</option>
                </select>
            </div>

            <div class="form-group col-12 col-md-5">
                <label for="q" class="small font-weight-bold">Pencarian</label>
                <input type="text"
                       id="q"
                       name="q"
                       value="{{ $pencarian }}"
                       class="form-control"
                       placeholder="Keterangan atau nama kategori">
            </div>

            <div class="form-group col-12 col-md-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search mr-1"></i> Terapkan
                </button>

                <a href="{{ route('reports.transactions', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <section class="report-panel">
        <div class="table-responsive">
            <table class="table table-hover report-table mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Dompet / Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-right">Nominal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td class="text-nowrap">
                                {{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}
                            </td>

                            <td>
                                @if ($item->jenis === 'pemasukan')
                                    <span class="badge badge-success">Pemasukan</span>
                                @elseif ($item->jenis === 'pengeluaran')
                                    <span class="badge badge-danger">Pengeluaran</span>
                                @else
                                    <span class="badge badge-info">Transfer</span>
                                @endif
                            </td>

                            <td class="text-nowrap">
                                @if ($item->jenis === 'transfer')
                                    {{ $item->fromAllocation?->category?->nama ?? 'Dompet asal' }}
                                    <i class="fas fa-arrow-right mx-1 text-muted"></i>
                                    {{ $item->toAllocation?->category?->nama ?? 'Dompet tujuan' }}
                                @else
                                    {{ $item->jenis === 'pemasukan'
                                        ? ($item->toAllocation?->category?->nama ?? 'Tanpa kategori')
                                        : ($item->fromAllocation?->category?->nama ?? 'Tanpa kategori') }}
                                @endif
                            </td>

                            <td>
                                {{ $item->keterangan ?: '-' }}

                                @if ($item->savingsGoal)
                                    <div class="small text-muted">
                                        Target tabungan: {{ $item->savingsGoal->nama_target }}
                                    </div>
                                @endif
                            </td>

                            <td class="text-right text-nowrap font-weight-bold {{ $item->jenis === 'pemasukan' ? 'text-success' : ($item->jenis === 'pengeluaran' ? 'text-danger' : '') }}">
                                @if ($item->jenis === 'pemasukan')
                                    +
                                @elseif ($item->jenis === 'pengeluaran')
                                    -
                                @endif
                                {{ $rupiah($item->nominal) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="report-empty">
                                Tidak ada transaksi yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksi->hasPages())
            <div class="mt-3">
                {{ $transaksi->onEachSide(1)->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </section>

</div>

@endsection
