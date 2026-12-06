@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Ringkasan Laporan')

@section('content')

@php
    $rupiah = fn (float|int $nilai): string => ((float) $nilai < 0 ? '-Rp ' : 'Rp ')
        .number_format(abs((float) $nilai), 0, ',', '.');
    $persen = fn (float|int $nilai): string => number_format((float) $nilai, 1, ',', '.').'%';
@endphp

<div class="container-fluid px-0">

    @include('laporan._header')

    @include('laporan._summary')

    <div class="row">
        <div class="col-12 col-lg-7">
            <section class="report-panel">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <div class="report-panel-title">Pemasukan vs Pengeluaran</div>
                        <p class="report-panel-subtitle">Perbandingan enam bulan terakhir.</p>
                    </div>

                    <span class="small text-muted">{{ $labelPeriode }}</span>
                </div>

                <div class="report-chart">
                    <canvas id="grafikBulanan"></canvas>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-5">
            <section class="report-panel">
                <div class="report-panel-title">Pengeluaran per Kategori</div>
                <p class="report-panel-subtitle">Distribusi pengeluaran pada periode ini.</p>

                @if ($kategoriPengeluaran->isEmpty())
                    <div class="report-empty">Belum ada pengeluaran pada periode ini.</div>
                @else
                    <div class="report-chart" style="height: 240px;">
                        <canvas id="grafikKategori"></canvas>
                    </div>

                    <ul class="report-category-list mt-3">
                        @foreach ($kategoriPengeluaran as $kategori)
                            <li>
                                <span class="d-flex align-items-center text-truncate">
                                    <span class="report-dot mr-2" style="background-color: {{ $kategori['warna'] }}"></span>
                                    <span class="text-truncate">{{ $kategori['nama'] }}</span>
                                </span>

                                <span class="text-right text-nowrap">
                                    <span class="font-weight-bold">{{ $rupiah($kategori['total']) }}</span>
                                    <small class="text-muted ml-1">{{ $persen($kategori['persen']) }}</small>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>

    @include('laporan._budget')

    <section class="report-panel">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <div class="report-panel-title">Rincian Transaksi</div>
                <p class="report-panel-subtitle">Transaksi terbaru pada periode ini.</p>
            </div>

            <a href="{{ route('reports.transactions', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
               class="btn btn-outline-primary btn-sm">
                Lihat semua transaksi
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover report-table mb-0">
                <thead>
                    <tr>
                        <th>Transaksi</th>
                        <th>Tanggal</th>
                        <th>Dompet</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td>
                                <div class="font-weight-bold">
                                    {{ $item->keterangan ?: '-' }}
                                </div>
                                <small class="text-muted">
                                    @if ($item->jenis === 'transfer')
                                        Transfer
                                    @else
                                        {{ $item->jenis === 'pemasukan'
                                            ? ($item->toAllocation?->category?->nama ?? 'Tanpa kategori')
                                            : ($item->fromAllocation?->category?->nama ?? 'Tanpa kategori') }}
                                    @endif
                                </small>
                            </td>

                            <td class="text-nowrap">
                                {{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}
                            </td>

                            <td class="text-nowrap">
                                @if ($item->jenis === 'transfer')
                                    {{ $item->fromAllocation?->category?->nama ?? 'Dompet asal' }}
                                    <i class="fas fa-arrow-right mx-1 text-muted"></i>
                                    {{ $item->toAllocation?->category?->nama ?? 'Dompet tujuan' }}
                                @else
                                    {{ $item->jenis === 'pemasukan'
                                        ? ($item->toAllocation?->category?->nama ?? '-')
                                        : ($item->fromAllocation?->category?->nama ?? '-') }}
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
                            <td colspan="4" class="report-empty">
                                Belum ada transaksi pada periode ini.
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

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Chart === 'undefined') {
                return;
            }

            const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            }).format(angka);

            const dataBulanan = @json($chartBulan);

            new Chart(document.getElementById('grafikBulanan'), {
                type: 'bar',
                data: {
                    labels: dataBulanan.labels,
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: dataBulanan.pemasukan,
                            backgroundColor: '#16A34A',
                            borderRadius: 5,
                            maxBarThickness: 28,
                        },
                        {
                            label: 'Pengeluaran',
                            data: dataBulanan.pengeluaran,
                            backgroundColor: '#EF4444',
                            borderRadius: 5,
                            maxBarThickness: 28,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 8,
                                boxHeight: 8,
                                padding: 16,
                                font: { size: 11 },
                            },
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => ` ${context.dataset.label}: ${formatRupiah(context.parsed.y)}`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#64748B', font: { size: 11 } },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#E2E8F0' },
                            ticks: {
                                color: '#64748B',
                                font: { size: 11 },
                                callback: (nilai) => nilai >= 1000000
                                    ? `${nilai / 1000000} jt`
                                    : `${nilai / 1000} rb`,
                            },
                        },
                    },
                },
            });

            const kanvasKategori = document.getElementById('grafikKategori');

            if (kanvasKategori) {
                const dataKategori = @json($kategoriPengeluaran);

                new Chart(kanvasKategori, {
                    type: 'doughnut',
                    data: {
                        labels: dataKategori.map((item) => item.nama),
                        datasets: [{
                            data: dataKategori.map((item) => item.total),
                            backgroundColor: dataKategori.map((item) => item.warna),
                            borderWidth: 0,
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (context) => ` ${context.label}: ${formatRupiah(context.parsed)}`,
                                },
                            },
                        },
                    },
                });
            }
        });
    </script>
@endpush
