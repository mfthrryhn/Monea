
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<style>
    .dashboard-welcome {
        padding: 25px;
        border-radius: 16px;
        color: white;
        background: linear-gradient(120deg, #17478d, #2878d0);
        box-shadow: 0 8px 25px rgba(37, 99, 235, .12);
    }

    .dashboard-welcome h3 {
        font-weight: 700;
    }

    .dashboard-welcome p {
        color: rgba(255,255,255,.85);
        margin-bottom: 0;
    }

    .dashboard-stat,
    .dashboard-panel {
        height: 100%;
        padding: 20px;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 20px rgba(31,50,81,.05);
        margin-bottom: 20px;
    }

    .stat-label {
        color: #718096;
        font-size: 14px;
    }

    .stat-value {
        color: #172b4d;
        font-size: clamp(19px, 2vw, 27px);
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .stat-icon,
    .quick-link-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        font-size: 21px;
    }

    .icon-blue {
        background: #e0ecff;
        color: #2059c8;
    }

    .icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .icon-red {
        background: #fee2e2;
        color: #dc2626;
    }

    .icon-purple {
        background: #f0e7ff;
        color: #7e22ce;
    }

    .quick-link {
        display: flex;
        align-items: center;
        padding: 13px;
        border: 1px solid #e9eef6;
        border-radius: 11px;
        color: #263449;
        text-decoration: none !important;
        transition: .2s;
        margin-bottom: 12px;
    }

    .quick-link:hover {
        border-color: #93b4f8;
        background: #f7faff;
        color: #2059c8;
        transform: translateY(-2px);
    }

    .quick-link-icon {
        width: 42px;
        height: 42px;
        margin-right: 12px;
        background: #e8f0ff;
        color: #2059c8;
        font-size: 19px;
    }

    .dashboard-table thead th {
        background: #f7f9fc;
        color: #6b7b91;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .dashboard-table td {
        vertical-align: middle;
    }

    .empty-state {
        padding: 25px;
        color: #778399;
        text-align: center;
    }
</style>

<div class="container-fluid">

    {{-- Sambutan --}}
    <div class="dashboard-welcome mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

            <div>
                <h3 class="mb-2">
                    Selamat datang, {{ auth()->user()->name }}! 👋
                </h3>

                <p>
                    Kelola keuanganmu dengan lebih mudah bersama MONEA.
                </p>
            </div>

            <div class="small mt-3 mt-md-0">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>

        </div>
    </div>

    {{-- Statistik keuangan --}}
    <div class="row">

        {{-- Saldo Utama --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-2">Saldo Utama</div>

                        <div class="stat-value">
                            Rp {{ number_format($saldoUtama, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="stat-icon icon-green">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                </div>

                <div class="small text-muted mt-3">
                    Dana tersedia untuk dialokasikan
                </div>
            </div>
        </div>

        {{-- Total Anggaran --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-2">Total Anggaran</div>

                        <div class="stat-value">
                            Rp {{ number_format($totalAnggaran, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="stat-icon icon-blue">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>

                <div class="small text-muted mt-3">
                    Anggaran bulan ini
                </div>
            </div>
        </div>

        {{-- Pengeluaran --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-2">Pengeluaran</div>

                        <div class="stat-value">
                            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="stat-icon icon-red">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>

                <div class="small text-muted mt-3">
                    Pengeluaran bulan ini
                </div>
            </div>
        </div>

        {{-- Pemasukan --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-2">Pemasukan</div>

                        <div class="stat-value">
                            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="stat-icon icon-purple">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>

                <div class="small text-muted mt-3">
                    Pemasukan bulan ini
                </div>
            </div>
        </div>

    </div>

    {{-- Dompet dan akses cepat --}}
    <div class="row">

        <div class="col-12 col-lg-7">
            <section class="dashboard-panel">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="font-weight-bold mb-1">
                            Ringkasan Dompet
                        </h5>

                        <p class="text-muted small mb-0">
                            Kondisi saldo setiap dompet.
                        </p>
                    </div>

                    <a href="{{ route('wallets.index') }}"
                       class="btn btn-outline-primary btn-sm">
                        Lihat Semua
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover dashboard-table mb-0">

                        <thead>
                            <tr>
                                <th>Dompet</th>
                                <th>Alokasi</th>
                                <th>Saldo</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($wallets as $wallet)
                                <tr>
                                    <td>
                                        <i class="{{ $wallet->category->icon ?? 'fas fa-wallet' }} mr-1"
                                           style="color: {{ $wallet->category->warna ?? '#2878D0' }}">
                                        </i>

                                        {{ $wallet->category->nama ?? 'Lainnya' }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($wallet->jumlah_alokasi, 0, ',', '.') }}
                                    </td>

                                    <td class="font-weight-bold text-success">
                                        Rp {{ number_format($wallet->saldo, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        Belum ada dompet bulan ini.
                                        <br>

                                        <a href="{{ route('allocations.index') }}">
                                            Buat alokasi anggaran
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Total saldo dompet --}}
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <span class="text-muted small font-weight-bold">
                        Total Saldo Dompet
                    </span>

                    <strong class="text-success">
                        Rp {{ number_format($totalSaldoDompet, 0, ',', '.') }}
                    </strong>
                </div>

            </section>
        </div>

        {{-- Akses cepat --}}
        <div class="col-12 col-lg-5">
            <section class="dashboard-panel">

                <h5 class="font-weight-bold mb-1">
                    Akses Cepat
                </h5>

                <p class="text-muted small mb-3">
                    Pilih fitur yang ingin kamu gunakan.
                </p>

                <a href="{{ route('allocations.index') }}" class="quick-link">
                    <span class="quick-link-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </span>

                    <span>
                        <strong class="d-block">Alokasi Bulanan</strong>
                        <small class="text-muted">
                            Atur anggaran bulanan
                        </small>
                    </span>
                </a>

                <a href="{{ route('wallets.index') }}" class="quick-link">
                    <span class="quick-link-icon">
                        <i class="fas fa-wallet"></i>
                    </span>

                    <span>
                        <strong class="d-block">Dompet Saya</strong>
                        <small class="text-muted">
                            Pantau saldo dompet
                        </small>
                    </span>
                </a>

                <a href="{{ route('transactions.index') }}" class="quick-link">
                    <span class="quick-link-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </span>

                    <span>
                        <strong class="d-block">Transaksi</strong>
                        <small class="text-muted">
                            Catat pemasukan dan pengeluaran
                        </small>
                    </span>
                </a>

                <a href="{{ route('savings.index') }}" class="quick-link">
                    <span class="quick-link-icon">
                        <i class="fas fa-piggy-bank"></i>
                    </span>

                    <span>
                        <strong class="d-block">Tabungan</strong>
                        <small class="text-muted">
                            Kelola target tabungan
                        </small>
                    </span>
                </a>

                <a href="{{ route('reports.index') }}" class="quick-link mb-0">
                    <span class="quick-link-icon">
                        <i class="fas fa-chart-pie"></i>
                    </span>

                    <span>
                        <strong class="d-block">Laporan Keuangan</strong>
                        <small class="text-muted">
                            Lihat ringkasan keuangan
                        </small>
                    </span>
                </a>

            </section>
        </div>

    </div>

    {{-- Transaksi terbaru --}}
    <section class="dashboard-panel">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-3">

            <div>
                <h5 class="font-weight-bold mb-1">
                    Transaksi Terbaru
                </h5>

                <p class="text-muted small mb-0">
                    Enam aktivitas transaksi terakhir bulan ini.
                </p>
            </div>

            <a href="{{ route('transactions.index') }}"
               class="btn btn-outline-primary btn-sm mt-2 mt-sm-0">
                Lihat Semua
            </a>

        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover dashboard-table mb-0">

                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Nominal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentTransactions as $transaction)
                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($transaction->tanggal)->format('d/m/Y') }}
                            </td>

                            <td>
                                @if($transaction->jenis == 'pemasukan')
                                    <span class="badge badge-success">
                                        Pemasukan
                                    </span>
                                @elseif($transaction->jenis == 'pengeluaran')
                                    <span class="badge badge-danger">
                                        Pengeluaran
                                    </span>
                                @else
                                    <span class="badge badge-info">
                                        Transfer
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($transaction->jenis == 'transfer')
                                    {{ $transaction->fromAllocation?->category?->nama ?? 'Dompet asal' }}

                                    <i class="fas fa-arrow-right mx-1"></i>

                                    {{ $transaction->toAllocation?->category?->nama ?? 'Dompet tujuan' }}
                                @else
                                    {{ $transaction->keterangan ?: '-' }}
                                @endif
                            </td>

                            <td class="font-weight-bold">
                                @if($transaction->jenis == 'pemasukan')
                                    <span class="text-success">+</span>
                                @elseif($transaction->jenis == 'pengeluaran')
                                    <span class="text-danger">-</span>
                                @endif

                                Rp {{ number_format($transaction->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                Belum ada transaksi bulan ini.
                                <br>

                                <a href="{{ route('transactions.index') }}">
                                    Tambahkan transaksi
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </section>

    {{-- Grafik pengeluaran --}}
    <div class="row">
        <div class="col-12 col-lg-6">
            <section class="dashboard-panel">

                <h5 class="font-weight-bold mb-1">
                    Pengeluaran per Kategori
                </h5>

                <p class="text-muted small">
                    Distribusi pengeluaran bulan ini.
                </p>

                @if(count($expenseValues) > 0)
                    <div style="position:relative; height:340px; width:100%;">
                        <canvas id="dashboardExpenseChart"></canvas>
                    </div>
                @else
                    <div class="empty-state">
                        Belum ada data pengeluaran untuk ditampilkan.
                    </div>
                @endif

            </section>
        </div>
    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@if(count($expenseValues) > 0)
<script>
    const dashboardLabels = @json($expenseLabels);
    const dashboardValues = @json($expenseValues);

    const totalExpense = dashboardValues.reduce(
        (total, value) => total + Number(value), 0
    );

    const rupiah = (value) => {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    };

    const centerTextPlugin = {
        id: 'centerText',

        afterDraw(chart) {
            const { ctx, chartArea } = chart;

            if (!chartArea) return;

            const centerX = (chartArea.left + chartArea.right) / 2;
            const centerY = (chartArea.top + chartArea.bottom) / 2;

            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            ctx.font = '13px Arial';
            ctx.fillStyle = '#8793a5';
            ctx.fillText('TOTAL KELUAR', centerX, centerY - 16);

            ctx.font = 'bold 21px Arial';
            ctx.fillStyle = '#142d4e';

            ctx.fillText(rupiah(totalExpense), centerX, centerY + 15);

            ctx.restore();
        }
    };

    const expenseColors = [
        '#2878D0',
        '#16A34A',
        '#F59E0B',
        '#EF4444',
        '#8B5CF6',
        '#EC4899',
        '#0D9488',
        '#64748B'
    ];

    const expenseCanvas = document.getElementById('dashboardExpenseChart');

    new Chart(expenseCanvas, {
        type: 'doughnut',
        plugins: [centerTextPlugin],

        data: {
            labels: dashboardLabels,

            datasets: [{
                data: dashboardValues,

                backgroundColor: dashboardLabels.map(
                    (_, index) => expenseColors[index % expenseColors.length]
                ),

                borderColor: '#ffffff',
                borderWidth: 4,
                borderRadius: 8,
                spacing: 3,
                hoverOffset: 12
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',

            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1200,
                easing: 'easeOutQuart'
            },

            plugins: {
                legend: {
                    position: 'bottom',

                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 20,
                        color: '#526276',
                        font: {
                            size: 12
                        }
                    }
                },

                tooltip: {
                    backgroundColor: '#142d4e',
                    padding: 12,
                    cornerRadius: 8,

                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + rupiah(context.raw);
                        }
                    }
                }
            }
        }
    });
</script>
@endif

@endsection
