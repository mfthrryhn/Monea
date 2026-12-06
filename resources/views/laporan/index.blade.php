@extends('layouts.app')

@section('title', 'Laporan')

@php
    $rupiah = fn (float|int $nilai): string => 'Rp '.number_format((float) $nilai, 0, ',', '.');
    $persen = fn (float|int $nilai): string => number_format((float) $nilai, 1, ',', '.').'%';
    $warnaBar = fn (string $status): string => match ($status) {
        'merah' => 'bg-rose-500',
        'oranye' => 'bg-amber-500',
        default => 'bg-emerald-500',
    };
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Laporan</h1>
            <p class="mt-1 text-sm text-slate-500">Analisis keuangan kamu.</p>
        </div>

        <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-center gap-2">
            <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-500">
                {{ $labelPeriode }}
            </span>

            <label for="bulan" class="sr-only">Bulan</label>
            <select id="bulan" name="bulan" onchange="this.form.submit()" class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 focus:border-emerald-500 focus:outline-none">
                @foreach ($daftarBulan as $nomor => $nama)
                    <option value="{{ $nomor }}" @selected($nomor === $bulan)>{{ $nama }}</option>
                @endforeach
            </select>

            <label for="tahun" class="sr-only">Tahun</label>
            <select id="tahun" name="tahun" onchange="this.form.submit()" class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 focus:border-emerald-500 focus:outline-none">
                @foreach ($daftarTahun as $nomorTahun)
                    <option value="{{ $nomorTahun }}" @selected($nomorTahun === $tahun)>{{ $nomorTahun }}</option>
                @endforeach
            </select>

            <a href="{{ route('laporan.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="inline-flex items-center gap-2 rounded-full border border-emerald-600 px-3.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12M7 10l5 5 5-5" />
                    <path d="M5 21h14" />
                </svg>
                Export PDF
            </a>
        </form>
    </div>

    {{-- Ringkasan --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Pemasukan</p>
                <span class="flex size-9 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 19V5M6 11l6-6 6 6" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight">{{ $rupiah($totalPemasukan) }}</p>
            @if ($persenPemasukan === null)
                <p class="mt-1 text-xs text-slate-500">Belum ada data bulan lalu</p>
            @else
                <p class="mt-1 text-xs font-medium {{ $persenPemasukan >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                    {{ $persenPemasukan >= 0 ? '+' : '' }}{{ $persen($persenPemasukan) }} dari bulan lalu
                </p>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Pengeluaran</p>
                <span class="flex size-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14M6 13l6 6 6-6" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight">{{ $rupiah($totalPengeluaran) }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $jumlahTransaksiPengeluaran }} transaksi bulan ini</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Saldo Bersih</p>
                <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="6" width="18" height="13" rx="2.5" />
                        <path d="M16 12.5h.01M3 9.5h18" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight">{{ $rupiah($saldoBersih) }}</p>
            <p class="mt-1 text-xs text-slate-500">Pemasukan dikurangi pengeluaran</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Rasio Tabungan</p>
                <span class="flex size-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 17l6-6 4 4 7-7" />
                        <path d="M14 8h6v6" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight">{{ $persen($rasioTabungan) }}</p>
            <p class="mt-1 text-xs text-slate-500">dari total pemasukan</p>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-semibold">Pemasukan vs Pengeluaran</h2>
                <p class="text-xs text-slate-500">6 bulan terakhir</p>
            </div>
            <div class="mt-4 h-72">
                <canvas id="grafikBulanan" aria-label="Grafik pemasukan dan pengeluaran per bulan" role="img"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <h2 class="font-semibold">Pengeluaran per Kategori</h2>

            <div class="relative mx-auto mt-4 h-48 w-48">
                <canvas id="grafikKategori" aria-label="Grafik donat pengeluaran per kategori" role="img"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-xs text-slate-500">Total</span>
                    <span class="text-base font-semibold">{{ $rupiah($totalPengeluaran) }}</span>
                </div>
            </div>

            <ul class="mt-5 flex flex-col gap-2.5">
                @forelse ($kategoriPengeluaran as $kategori)
                    <li class="flex items-center justify-between gap-3 text-sm">
                        <span class="flex min-w-0 items-center gap-2">
                            <span class="size-2.5 shrink-0 rounded-full" style="background-color: {{ $kategori['warna'] }}"></span>
                            <span class="truncate">{{ $kategori['nama'] }}</span>
                        </span>
                        <span class="shrink-0 text-slate-500">{{ $persen($kategori['persen']) }}</span>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Belum ada pengeluaran pada periode ini.</li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- Realisasi budget --}}
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold">Realisasi Budget</h2>
            <span class="text-sm text-slate-500">{{ $labelPeriode }}</span>
        </div>

        <div class="grid gap-5 p-5 sm:grid-cols-2">
            @forelse ($realisasiBudget as $budget)
                <div>
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="text-sm font-medium">{{ $budget['nama'] }}</p>
                        <p class="text-xs {{ $budget['status'] === 'merah' ? 'font-medium text-rose-600' : 'text-slate-500' }}">
                            {{ $rupiah($budget['terpakai']) }} / {{ $rupiah($budget['batas']) }}
                        </p>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full {{ $warnaBar($budget['status']) }}" style="width: {{ min(100, $budget['persen']) }}%"></div>
                    </div>
                    @if ($budget['lebih'] > 0)
                        <p class="mt-1.5 text-xs text-rose-600">Melebihi budget {{ $rupiah($budget['lebih']) }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada budget untuk periode ini.</p>
            @endforelse
        </div>
    </div>

    {{-- Rincian transaksi --}}
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold">Rincian Transaksi</h2>
            <a href="{{ route('laporan.index') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">Lihat semua</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3 font-medium">Transaksi</th>
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                        <th class="px-5 py-3 text-right font-medium">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksi as $item)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full {{ $item->tipe === 'pemasukan' ? 'bg-sky-50 text-sky-600' : 'bg-rose-50 text-rose-600' }}">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            @if ($item->tipe === 'pemasukan')
                                                <path d="M12 19V5M6 11l6-6 6 6" />
                                            @else
                                                <path d="M12 5v14M6 13l6 6 6-6" />
                                            @endif
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="font-medium">{{ $item->keterangan }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->kategori?->nama ?? 'Tanpa kategori' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                {{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold {{ $item->tipe === 'pemasukan' ? 'text-emerald-600' : 'text-slate-900' }}">
                                {{ $item->tipe === 'pemasukan' ? '+' : '-' }}{{ $rupiah($item->jumlah) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-sm text-slate-500">
                                Belum ada transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksi->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $transaksi->links() }}
            </div>
        @endif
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
                            backgroundColor: '#10B981',
                            borderRadius: 4,
                            maxBarThickness: 26,
                        },
                        {
                            label: 'Pengeluaran',
                            data: dataBulanan.pengeluaran,
                            backgroundColor: '#F43F5E',
                            borderRadius: 4,
                            maxBarThickness: 26,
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
                            border: { display: false },
                            ticks: { color: '#64748B', font: { size: 11 } },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#E2E8F0' },
                            border: { display: false },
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

            const dataKategori = @json($kategoriPengeluaran);

            new Chart(document.getElementById('grafikKategori'), {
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
        });
    </script>
@endpush
