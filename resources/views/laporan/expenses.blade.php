@extends('layouts.app')

@section('title', 'Analisis Pengeluaran')
@section('page-title', 'Analisis Pengeluaran')

@section('content')

@php
    $rupiah = fn (float|int $nilai): string => ((float) $nilai < 0 ? '-Rp ' : 'Rp ')
        .number_format(abs((float) $nilai), 0, ',', '.');
    $persen = fn (float|int $nilai): string => number_format((float) $nilai, 1, ',', '.').'%';
    $rataRata = $jumlahTransaksiPengeluaran > 0
        ? $totalPengeluaran / $jumlahTransaksiPengeluaran
        : 0;
    $kategoriTerbesar = $kategoriPengeluaran->first();
@endphp

<div class="container-fluid px-0">

    @include('laporan._header')

    <div class="row">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="report-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="report-stat-label mb-2">Total Pengeluaran</div>
                        <div class="report-stat-value">{{ $rupiah($totalPengeluaran) }}</div>
                    </div>

                    <div class="report-stat-icon report-icon-red">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>

                <div class="small text-muted mt-3">{{ $jumlahTransaksiPengeluaran }} transaksi</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="report-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="report-stat-label mb-2">Rata-rata Transaksi</div>
                        <div class="report-stat-value">{{ $rupiah($rataRata) }}</div>
                    </div>

                    <div class="report-stat-icon report-icon-blue">
                        <i class="fas fa-calculator"></i>
                    </div>
                </div>

                <div class="small text-muted mt-3">Per transaksi pengeluaran</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="report-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="report-stat-label mb-2">Kategori Terbesar</div>
                        <div class="report-stat-value">
                            {{ $kategoriTerbesar['nama'] ?? '-' }}
                        </div>
                    </div>

                    <div class="report-stat-icon report-icon-amber">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>

                <div class="small text-muted mt-3">
                    @if ($kategoriTerbesar)
                        {{ $rupiah($kategoriTerbesar['total']) }} ({{ $persen($kategoriTerbesar['persen']) }})
                    @else
                        Belum ada data
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="report-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="report-stat-label mb-2">Jumlah Kategori</div>
                        <div class="report-stat-value">{{ $kategoriPengeluaran->count() }}</div>
                    </div>

                    <div class="report-stat-icon report-icon-green">
                        <i class="fas fa-list-ul"></i>
                    </div>
                </div>

                <div class="small text-muted mt-3">Kategori yang memiliki pengeluaran</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-5">
            <section class="report-panel">
                <div class="report-panel-title">Komposisi Pengeluaran</div>
                <p class="report-panel-subtitle">Proporsi setiap kategori pada periode ini.</p>

                @if ($kategoriPengeluaran->isEmpty())
                    <div class="report-empty">Belum ada pengeluaran pada periode ini.</div>
                @else
                    <div class="report-chart" style="height: 260px;">
                        <canvas id="grafikKategoriPengeluaran"></canvas>
                    </div>
                @endif
            </section>
        </div>

        <div class="col-12 col-lg-7">
            <section class="report-panel">
                <div class="report-panel-title">Tren Pengeluaran</div>
                <p class="report-panel-subtitle">Pengeluaran enam bulan terakhir.</p>

                <div class="report-chart">
                    <canvas id="grafikTrenPengeluaran"></canvas>
                </div>
            </section>
        </div>
    </div>

    <section class="report-panel">
        <div class="report-panel-title">Rincian per Kategori</div>
        <p class="report-panel-subtitle">Total dan persentase pengeluaran setiap kategori.</p>

        @if ($kategoriPengeluaran->isEmpty())
            <div class="report-empty">Belum ada pengeluaran pada periode ini.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover report-table mb-0">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-right">Total</th>
                            <th class="text-right">Persentase</th>
                            <th style="min-width: 160px;">Proporsi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($kategoriPengeluaran as $kategori)
                            <tr>
                                <td>
                                    <span class="report-dot mr-2" style="background-color: {{ $kategori['warna'] }}"></span>
                                    <span class="font-weight-bold">{{ $kategori['nama'] }}</span>
                                </td>

                                <td class="text-right text-nowrap">{{ $rupiah($kategori['total']) }}</td>
                                <td class="text-right text-nowrap">{{ $persen($kategori['persen']) }}</td>

                                <td>
                                    <div class="progress report-progress">
                                        <div class="progress-bar"
                                             style="width: {{ min(100, $kategori['persen']) }}%; background-color: {{ $kategori['warna'] }}"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th class="text-right">{{ $rupiah($totalPengeluaran) }}</th>
                            <th class="text-right">100,0%</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </section>

    <section class="report-panel">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <div class="report-panel-title">Transaksi Pengeluaran</div>
                <p class="report-panel-subtitle">Daftar pengeluaran pada periode ini.</p>
            </div>

            <a href="{{ route('reports.transactions', ['bulan' => $bulan, 'tahun' => $tahun, 'jenis' => 'pengeluaran']) }}"
               class="btn btn-outline-primary btn-sm">
                Buka riwayat transaksi
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover report-table mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td class="text-nowrap">
                                {{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}
                            </td>

                            <td>
                                {{ $item->fromAllocation?->category?->nama ?? 'Tanpa kategori' }}
                            </td>

                            <td>{{ $item->keterangan ?: '-' }}</td>

                            <td class="text-right text-nowrap font-weight-bold text-danger">
                                -{{ $rupiah($item->nominal) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="report-empty">
                                Belum ada transaksi pengeluaran pada periode ini.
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

            const kanvasKategori = document.getElementById('grafikKategoriPengeluaran');

            if (kanvasKategori) {
                const dataKategori = @json($kategoriPengeluaran);

                new Chart(kanvasKategori, {
                    type: 'pie',
                    data: {
                        labels: dataKategori.map((item) => item.nama),
                        datasets: [{
                            data: dataKategori.map((item) => item.total),
                            backgroundColor: dataKategori.map((item) => item.warna),
                            borderColor: '#ffffff',
                            borderWidth: 3,
                            hoverOffset: 8,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    padding: 14,
                                    font: { size: 11 },
                                },
                            },
                            tooltip: {
                                callbacks: {
                                    label: (context) => ` ${context.label}: ${formatRupiah(context.parsed)}`,
                                },
                            },
                        },
                    },
                });
            }

            const dataBulanan = @json($chartBulan);

            new Chart(document.getElementById('grafikTrenPengeluaran'), {
                type: 'bar',
                data: {
                    labels: dataBulanan.labels,
                    datasets: [{
                        label: 'Pengeluaran',
                        data: dataBulanan.pengeluaran,
                        backgroundColor: '#EF4444',
                        borderRadius: 5,
                        maxBarThickness: 28,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (context) => ` Pengeluaran: ${formatRupiah(context.parsed.y)}`,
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
        });
    </script>
@endpush
