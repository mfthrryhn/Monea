@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan keuangan kamu bulan ini.</p>
        </div>
        <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-500">
            1 Des – 6 Des 2026
        </span>
    </div>

    {{-- Ringkasan --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Saldo</p>
                <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="6" width="18" height="13" rx="2.5" />
                        <path d="M16 12.5h.01M3 9.5h18" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight">Rp 12.450.000</p>
            <p class="mt-1 text-xs font-medium text-emerald-600">+8,2% dari bulan lalu</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Pemasukan</p>
                <span class="flex size-9 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 19V5M6 11l6-6 6 6" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight">Rp 8.200.000</p>
            <p class="mt-1 text-xs text-slate-500">1 transaksi bulan ini</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Pengeluaran</p>
                <span class="flex size-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14M6 13l6 6 6-6" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight">Rp 3.750.000</p>
            <p class="mt-1 text-xs text-slate-500">4 transaksi bulan ini</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Sisa Budget</p>
                <span class="flex size-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v18M7 8h7.5a2.5 2.5 0 0 1 0 5H8.5a2.5 2.5 0 0 0 0 5H17" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight">Rp 1.250.000</p>
            <p class="mt-1 text-xs text-slate-500">dari total budget Rp 3.900.000</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Transaksi terbaru --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold">Transaksi Terbaru</h2>
                <a href="#" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">Lihat semua</a>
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
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-sky-50 text-sky-600">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 19V5M6 11l6-6 6 6" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="font-medium">Gaji Bulanan</p>
                                        <p class="text-xs text-slate-500">Pemasukan</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">01 Des 2026</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-emerald-600">+Rp 8.200.000</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14M6 13l6 6 6-6" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="font-medium">Belanja Mingguan</p>
                                        <p class="text-xs text-slate-500">Makanan</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">03 Des 2026</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold">-Rp 450.000</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-violet-50 text-violet-600">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14M6 13l6 6 6-6" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="font-medium">Tagihan Internet</p>
                                        <p class="text-xs text-slate-500">Utilitas</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">04 Des 2026</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold">-Rp 350.000</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14M6 13l6 6 6-6" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="font-medium">Kopi &amp; Snack</p>
                                        <p class="text-xs text-slate-500">Hiburan</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">05 Des 2026</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold">-Rp 85.000</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14M6 13l6 6 6-6" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="font-medium">Transfer ke Tabungan</p>
                                        <p class="text-xs text-slate-500">Tabungan</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">06 Des 2026</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold">-Rp 1.000.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Budget --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold">Budget Bulan Ini</h2>
                <a href="#" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">Atur</a>
            </div>

            <div class="flex flex-col gap-5 p-5">
                <div>
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="text-sm font-medium">Makanan</p>
                        <p class="text-xs text-slate-500">Rp 1.450.000 / Rp 2.000.000</p>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-[72%] rounded-full bg-emerald-500"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="text-sm font-medium">Transportasi</p>
                        <p class="text-xs text-slate-500">Rp 420.000 / Rp 800.000</p>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-[52%] rounded-full bg-emerald-500"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="text-sm font-medium">Hiburan</p>
                        <p class="text-xs text-slate-500">Rp 310.000 / Rp 500.000</p>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-[62%] rounded-full bg-amber-500"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="text-sm font-medium">Belanja</p>
                        <p class="text-xs font-medium text-rose-600">Rp 780.000 / Rp 600.000</p>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-full rounded-full bg-rose-500"></div>
                    </div>
                    <p class="mt-1.5 text-xs text-rose-600">Melebihi budget Rp 180.000</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Pengeluaran mingguan --}}
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold">Pengeluaran 7 Hari Terakhir</h2>
            <p class="text-sm text-slate-500">Total Rp 1.885.000</p>
        </div>

        <div class="mt-6 flex h-40 items-end gap-3">
            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                <div class="w-full rounded-t-md bg-slate-200" style="height: 35%" title="Senin · Rp 120.000"></div>
                <span class="text-xs text-slate-500">Sen</span>
            </div>
            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                <div class="w-full rounded-t-md bg-slate-200" style="height: 55%" title="Selasa · Rp 240.000"></div>
                <span class="text-xs text-slate-500">Sel</span>
            </div>
            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                <div class="w-full rounded-t-md bg-slate-200" style="height: 30%" title="Rabu · Rp 95.000"></div>
                <span class="text-xs text-slate-500">Rab</span>
            </div>
            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                <div class="w-full rounded-t-md bg-slate-200" style="height: 70%" title="Kamis · Rp 350.000"></div>
                <span class="text-xs text-slate-500">Kam</span>
            </div>
            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                <div class="w-full rounded-t-md bg-slate-200" style="height: 45%" title="Jumat · Rp 180.000"></div>
                <span class="text-xs text-slate-500">Jum</span>
            </div>
            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                <div class="w-full rounded-t-md bg-slate-200" style="height: 85%" title="Sabtu · Rp 450.000"></div>
                <span class="text-xs text-slate-500">Sab</span>
            </div>
            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                <div class="w-full rounded-t-md bg-emerald-500" style="height: 90%" title="Minggu · Rp 450.000"></div>
                <span class="text-xs font-medium text-slate-900">Min</span>
            </div>
        </div>
    </div>
@endsection
