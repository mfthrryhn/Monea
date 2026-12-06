<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') · Monea</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar (desktop) --}}
        <aside class="hidden w-64 shrink-0 flex-col border-r border-slate-200 bg-white lg:flex">
            <div class="flex h-16 items-center gap-2.5 border-b border-slate-200 px-6">
                <span class="flex size-9 items-center justify-center rounded-xl bg-emerald-600 text-white">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 7V5a2 2 0 0 0-2-2H6.5A2.5 2.5 0 0 0 4 5.5v13A2.5 2.5 0 0 0 6.5 21H19a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1Z" />
                        <path d="M16 14h.01" />
                    </svg>
                </span>
                <span class="text-lg font-semibold tracking-tight">Monea</span>
            </div>

            <nav class="flex flex-1 flex-col gap-1 p-4">
                <p class="px-3 pb-2 pt-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Menu</p>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 10.5 12 3l9 7.5" />
                        <path d="M5 9.5V21h14V9.5" />
                        <path d="M9.5 21v-6h5v6" />
                    </svg>
                    Dashboard
                </a>

                <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="6" width="18" height="13" rx="2.5" />
                        <path d="M16 12.5h.01M3 9.5h18" />
                    </svg>
                    Dompet
                </a>

                <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3.5 6.5h17M3.5 12h17M3.5 17.5h11" />
                    </svg>
                    Kategori
                </a>

                <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 7h10l1.5 13.5a1 1 0 0 1-1 1.1H6.5a1 1 0 0 1-1-1.1L7 7Z" />
                        <path d="M9 7V5.5a3 3 0 0 1 6 0V7" />
                    </svg>
                    Transaksi
                </a>

                <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v18M7 8h7.5a2.5 2.5 0 0 1 0 5H8.5a2.5 2.5 0 0 0 0 5H17" />
                    </svg>
                    Budget
                </a>

                <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('laporan.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20V10M10 20V4M16 20v-6M22 20H2" />
                    </svg>
                    Laporan
                </a>
            </nav>

            <div class="flex items-center gap-3 border-t border-slate-200 p-4">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-slate-200 text-sm font-semibold text-slate-600">M</span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium">Pengguna</p>
                    <p class="truncate text-xs text-slate-500">pengguna@monea.test</p>
                </div>
            </div>
        </aside>

        {{-- Konten --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/90 backdrop-blur">
                <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-2.5 lg:hidden">
                        <span class="flex size-8 items-center justify-center rounded-lg bg-emerald-600 text-white">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 7V5a2 2 0 0 0-2-2H6.5A2.5 2.5 0 0 0 4 5.5v13A2.5 2.5 0 0 0 6.5 21H19a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1Z" />
                                <path d="M16 14h.01" />
                            </svg>
                        </span>
                        <span class="text-lg font-semibold tracking-tight">Monea</span>
                    </div>

                    <p class="hidden text-sm text-slate-500 lg:block">{{ now()->format('d/m/Y') }}</p>

                    <a href="#" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah Transaksi
                    </a>
                </div>

                {{-- Navigasi (mobile) --}}
                <nav class="flex gap-1 overflow-x-auto px-4 pb-3 lg:hidden">
                    <a href="{{ route('dashboard') }}" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600' }}">Dashboard</a>
                    <a href="#" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium text-slate-600">Dompet</a>
                    <a href="#" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium text-slate-600">Kategori</a>
                    <a href="#" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium text-slate-600">Transaksi</a>
                    <a href="#" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium text-slate-600">Budget</a>
                    <a href="{{ route('laporan.index') }}" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium {{ request()->routeIs('laporan.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600' }}">Laporan</a>
                </nav>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
