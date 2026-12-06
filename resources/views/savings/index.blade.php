 @extends('layouts.app')

@section('title', 'Tabungan')
@section('page-title', 'Target Tabungan')

@section('content')

@php
    $totalTarget = $goals->sum('target_nominal');
    $totalTerkumpul = $goals->sum('terkumpul');
    $jumlahTarget = $goals->count();
    $jumlahTercapai = $goals->where('status', 'tercapai')->count();
    $sisaKeseluruhan = max(0, $totalTarget - $totalTerkumpul);
@endphp

<style>
    /* Ringkasan */
    .tabungan-stat {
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
        transition: .2s ease;
    }

    .tabungan-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, .09);
    }

    .tabungan-stat-label {
        margin-bottom: 8px;
        color: #64748b;
        font-size: 13px;
    }

    .tabungan-stat h3 {
        margin: 0;
        color: #142b4a;
        font-size: 23px;
        font-weight: 700;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .tabungan-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 20px;
    }

    .tabungan-icon-blue {
        color: #2563eb;
        background: #dbeafe;
    }

    .tabungan-icon-green {
        color: #059669;
        background: #d1fae5;
    }

    .tabungan-icon-orange {
        color: #b45309;
        background: #fef3c7;
    }

    /* Panel utama */
    .tabungan-panel {
        margin-bottom: 22px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .05);
    }

    .tabungan-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 22px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    .tabungan-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tabungan-heading-icon {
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

    .tabungan-heading h5 {
        margin: 0 0 4px;
        color: #142b4a;
        font-size: 17px;
        font-weight: 700;
    }

    .tabungan-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .tabungan-panel-body {
        padding: 22px;
    }

    /* Tombol tambah */
    .btn-tambah-tabungan {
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

    .btn-tambah-tabungan:hover {
        color: #fff !important;
        background: #1d4ed8;
        border-color: #1d4ed8;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
    }

    /* Kartu target */
    .tabungan-card {
        height: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        transition: .2s ease;
    }

    .tabungan-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .08);
    }

    .tabungan-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .tabungan-card-title {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        color: #142b4a;
        font-size: 15px;
        font-weight: 700;
    }

    .tabungan-card-title i {
        color: #2563eb;
        flex-shrink: 0;
    }

    .tabungan-card-title span {
        overflow-wrap: anywhere;
    }

    .tabungan-card-body {
        padding: 18px 16px;
    }

    .tabungan-label {
        margin-bottom: 5px;
        color: #64748b;
        font-size: 12px;
    }

    .tabungan-terkumpul {
        margin-bottom: 18px;
        color: #059669;
        font-size: 22px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .tabungan-target {
        color: #142b4a;
        font-weight: 700;
        white-space: nowrap;
    }

    .tabungan-progress {
        height: 9px;
        overflow: hidden;
        background: #e2e8f0;
        border-radius: 20px;
    }

    .tabungan-progress .progress-bar {
        border-radius: 20px;
    }

    .tabungan-card-footer {
        padding: 13px 16px;
        background: #fff;
        border-top: 1px solid #e2e8f0;
    }

    /* Tombol detail */
    .btn-detail-tabungan {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        padding: 9px 12px;
        color: #2563eb !important;
        background: #dbeafe;
        border: 1px solid #bfdbfe;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .btn-detail-tabungan:hover {
        color: #fff !important;
        background: #2563eb;
        border-color: #2563eb;
    }

    /* Status */
    .tabungan-status {
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-tercapai {
        color: #047857;
        background: #d1fae5;
    }

    .status-berjalan {
        color: #2563eb;
        background: #dbeafe;
    }

    /* Tampilan kosong */
    .tabungan-empty {
        padding: 45px 20px;
        text-align: center;
    }

    .tabungan-empty-icon {
        margin-bottom: 12px;
        color: #94a3b8;
        font-size: 42px;
    }

    .tabungan-empty h6 {
        margin-bottom: 7px;
        color: #334155;
        font-size: 15px;
        font-weight: 700;
    }

    .tabungan-empty p {
        margin-bottom: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .tabungan-panel-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 16px;
        }

        .tabungan-panel-body {
            padding: 14px;
        }

        .tabungan-stat {
            padding: 16px;
        }

        .tabungan-stat h3 {
            font-size: 20px;
        }

        .btn-tambah-tabungan {
            width: 100%;
        }
    }
</style>

<div class="container-fluid px-0">

    {{-- RINGKASAN TABUNGAN --}}
    <div class="row mb-2">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="tabungan-stat">
                <div>
                    <div class="tabungan-stat-label">Total Target Tabungan</div>
                    <h3>{{ $jumlahTarget }}</h3>
                </div>

                <div class="tabungan-stat-icon tabungan-icon-blue">
                    <i class="fas fa-bullseye"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="tabungan-stat">
                <div>
                    <div class="tabungan-stat-label">Total Nominal Target</div>
                    <h3>Rp {{ number_format($totalTarget, 0, ',', '.') }}</h3>
                </div>

                <div class="tabungan-stat-icon tabungan-icon-orange">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="tabungan-stat">
                <div>
                    <div class="tabungan-stat-label">Total Tabungan Terkumpul</div>
                    <h3>Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</h3>
                </div>

                <div class="tabungan-stat-icon tabungan-icon-green">
                    <i class="fas fa-piggy-bank"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR TARGET TABUNGAN --}}
    <div class="tabungan-panel">

        <div class="tabungan-panel-header">

            <div class="tabungan-heading">
                <div class="tabungan-heading-icon">
                    <i class="fas fa-bullseye"></i>
                </div>

                <div>
                    <h5>Daftar Target Tabungan</h5>
                    <p>Pantau perkembangan dan capai tujuan keuanganmu.</p>
                </div>
            </div>

            <a href="{{ route('savings.create') }}" class="btn-tambah-tabungan">
                <i class="fas fa-plus"></i>
                Tambah Target
            </a>

        </div>

        <div class="tabungan-panel-body">

            <div class="row">

                @forelse($goals as $goal)

                    @php
                        $target = (float) $goal->target_nominal;
                        $terkumpul = (float) $goal->terkumpul;

                        $persentase = $target > 0
                            ? min(100, ($terkumpul / $target) * 100)
                            : 0;

                        $sisa = max(0, $target - $terkumpul);
                    @endphp

                    <div class="col-lg-6 col-xl-4 col-md-6 mb-3">

                        <div class="tabungan-card">

                            {{-- Header kartu --}}
                            <div class="tabungan-card-header">

                                <div class="tabungan-card-title">
                                    <i class="fas fa-piggy-bank"></i>
                                    <span>{{ $goal->nama_target }}</span>
                                </div>

                                @if($goal->status === 'tercapai')
                                    <span class="tabungan-status status-tercapai">
                                        Tercapai
                                    </span>
                                @else
                                    <span class="tabungan-status status-berjalan">
                                        Berjalan
                                    </span>
                                @endif

                            </div>

                            {{-- Isi kartu --}}
                            <div class="tabungan-card-body">

                                <div class="tabungan-label">
                                    Tabungan Terkumpul
                                </div>

                                <div class="tabungan-terkumpul">
                                    Rp {{ number_format($terkumpul, 0, ',', '.') }}
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="tabungan-label mb-0">
                                        Target Tabungan
                                    </span>

                                    <strong class="tabungan-target">
                                        Rp {{ number_format($target, 0, ',', '.') }}
                                    </strong>
                                </div>

                                {{-- Progress --}}
                                <div class="tabungan-progress mb-2">
                                    <div class="progress-bar bg-success"
                                         role="progressbar"
                                         style="width: {{ $persentase }}%;"
                                         aria-valuenow="{{ $persentase }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <small class="text-success font-weight-bold">
                                        {{ number_format($persentase, 1) }}% tercapai
                                    </small>

                                    <small class="text-muted">
                                        Sisa Rp {{ number_format($sisa, 0, ',', '.') }}
                                    </small>
                                </div>

                                {{-- Tanggal target --}}
                                <div class="mt-3">
                                    @if($goal->tanggal_target)
                                        <small class="text-muted">
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            Target:
                                            {{ \Carbon\Carbon::parse($goal->tanggal_target)->format('d/m/Y') }}
                                        </small>
                                    @else
                                        <small class="text-muted">
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            Tidak ada batas tanggal
                                        </small>
                                    @endif
                                </div>

                            </div>

                            {{-- Tombol detail --}}
                            <div class="tabungan-card-footer">
                                <a href="{{ route('savings.show', $goal->id) }}"
                                   class="btn-detail-tabungan">
                                    <i class="fas fa-eye"></i>
                                    Lihat Detail Target
                                </a>
                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="tabungan-empty">

                            <div class="tabungan-empty-icon">
                                <i class="fas fa-folder-open"></i>
                            </div>

                            <h6>Belum Ada Target Tabungan</h6>

                            <p>
                                Mulai rencanakan keuanganmu dengan membuat target tabungan pertama.
                            </p>

                            <a href="{{ route('savings.create') }}"
                               class="btn-tambah-tabungan mt-3">
                                <i class="fas fa-plus"></i>
                                Buat Target Tabungan
                            </a>

                        </div>
                    </div>

                @endforelse

            </div>

            {{-- Informasi jumlah target --}}
            @if($jumlahTarget > 0)
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3"
                     style="border-top: 1px solid #e2e8f0;">

                    <small class="text-muted">
                        Menampilkan {{ $jumlahTarget }} target tabungan
                    </small>

                    <small class="text-success font-weight-bold">
                        {{ $jumlahTercapai }} dari {{ $jumlahTarget }} target tercapai
                    </small>

                </div>
            @endif

        </div>

    </div>

</div>

@endsection