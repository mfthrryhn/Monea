<style>
    .report-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .report-period-label {
        display: inline-flex;
        align-items: center;
        padding: 8px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        background: #fff;
        color: #526276;
        font-size: 13px;
        font-weight: 600;
    }

    .report-nav {
        gap: 8px;
        margin-bottom: 22px;
    }

    .report-nav .nav-link {
        padding: 9px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        background: #fff;
        color: #526276;
        font-size: 13px;
        font-weight: 600;
    }

    .report-nav .nav-link:hover {
        border-color: #93b4f8;
        color: #2059c8;
    }

    .report-nav .nav-link.active {
        border-color: var(--monea-primary);
        background: var(--monea-primary);
        color: #fff;
    }

    .report-stat,
    .report-panel {
        height: 100%;
        padding: 20px;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(31, 50, 81, .05);
        margin-bottom: 20px;
    }

    .report-stat-label {
        color: #718096;
        font-size: 14px;
    }

    .report-stat-value {
        color: #172b4d;
        font-size: clamp(19px, 2vw, 25px);
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .report-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 21px;
    }

    .report-icon-blue {
        background: #e0ecff;
        color: #2059c8;
    }

    .report-icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .report-icon-red {
        background: #fee2e2;
        color: #dc2626;
    }

    .report-icon-amber {
        background: #fef3c7;
        color: #b45309;
    }

    .report-panel-title {
        color: #142b4a;
        font-size: 17px;
        font-weight: 700;
    }

    .report-panel-subtitle {
        margin-bottom: 0;
        color: #8793a5;
        font-size: 13px;
    }

    .report-table thead th {
        background: #f7f9fc;
        color: #6b7b91;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .report-table td {
        vertical-align: middle;
    }

    .report-empty {
        padding: 28px;
        color: #778399;
        text-align: center;
    }

    .report-progress {
        height: 8px;
        border-radius: 999px;
        background: #eef2f7;
    }

    .report-progress .progress-bar {
        border-radius: 999px;
    }

    .report-category-list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .report-category-list li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }

    .report-category-list li:last-child {
        border-bottom: 0;
    }

    .report-dot {
        width: 10px;
        height: 10px;
        display: inline-block;
        flex-shrink: 0;
        border-radius: 50%;
    }

    .report-chart {
        position: relative;
        height: 320px;
        width: 100%;
    }

    @media (max-width: 576px) {
        .report-toolbar {
            align-items: stretch;
        }

        .report-toolbar form {
            width: 100%;
        }
    }
</style>

<div class="report-toolbar">
    <span class="report-period-label">
        <i class="far fa-calendar-alt mr-2"></i>
        {{ $labelPeriode }}
    </span>

    <form method="GET" action="{{ request()->url() }}" class="form-inline">
        @foreach (request()->except(['bulan', 'tahun', 'page']) as $key => $value)
            @if (is_scalar($value) && $value !== '')
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endif
        @endforeach

        <label for="bulan" class="sr-only">Bulan</label>
        <select id="bulan" name="bulan" class="form-control form-control-sm mr-sm-2 mb-2 mb-sm-0" onchange="this.form.submit()">
            @foreach ($daftarBulan as $nomor => $nama)
                <option value="{{ $nomor }}" @selected($nomor === $bulan)>{{ $nama }}</option>
            @endforeach
        </select>

        <label for="tahun" class="sr-only">Tahun</label>
        <select id="tahun" name="tahun" class="form-control form-control-sm mr-sm-2 mb-2 mb-sm-0" onchange="this.form.submit()">
            @foreach ($daftarTahun as $nomorTahun)
                <option value="{{ $nomorTahun }}" @selected($nomorTahun === $tahun)>{{ $nomorTahun }}</option>
            @endforeach
        </select>

        <a href="{{ route('reports.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-outline-success btn-sm">
            <i class="fas fa-file-pdf mr-1"></i>
            Export PDF
        </a>
    </form>
</div>

<ul class="nav nav-pills report-nav">
    <li class="nav-item">
        <a href="{{ route('reports.index', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
           class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">
            <i class="fas fa-chart-pie mr-1"></i> Ringkasan
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('reports.expenses', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
           class="nav-link {{ request()->routeIs('reports.expenses') ? 'active' : '' }}">
            <i class="fas fa-shopping-cart mr-1"></i> Analisis Pengeluaran
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('reports.transactions', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
           class="nav-link {{ request()->routeIs('reports.transactions') ? 'active' : '' }}">
            <i class="fas fa-exchange-alt mr-1"></i> Riwayat Transaksi
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('reports.detail', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
           class="nav-link {{ request()->routeIs('reports.detail') ? 'active' : '' }}">
            <i class="fas fa-file-alt mr-1"></i> Laporan Detail
        </a>
    </li>
</ul>
