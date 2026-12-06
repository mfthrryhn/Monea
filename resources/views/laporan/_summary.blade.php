@php
    $rupiah = fn (float|int $nilai): string => ((float) $nilai < 0 ? '-Rp ' : 'Rp ')
        .number_format(abs((float) $nilai), 0, ',', '.');
    $persen = fn (float|int $nilai): string => number_format((float) $nilai, 1, ',', '.').'%';
@endphp

<div class="row">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="report-stat">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="report-stat-label mb-2">Total Pemasukan</div>
                    <div class="report-stat-value">{{ $rupiah($totalPemasukan) }}</div>
                </div>

                <div class="report-stat-icon report-icon-green">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>

            @if ($persenPemasukan === null)
                <div class="small text-muted mt-3">Belum ada data bulan lalu</div>
            @else
                <div class="small mt-3 {{ $persenPemasukan >= 0 ? 'text-success' : 'text-danger' }}">
                    <i class="fas {{ $persenPemasukan >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1"></i>
                    {{ $persenPemasukan >= 0 ? '+' : '' }}{{ $persen($persenPemasukan) }} dari bulan lalu
                </div>
            @endif
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="report-stat">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="report-stat-label mb-2">Total Pengeluaran</div>
                    <div class="report-stat-value">{{ $rupiah($totalPengeluaran) }}</div>
                </div>

                <div class="report-stat-icon report-icon-red">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>

            <div class="small text-muted mt-3">{{ $jumlahTransaksiPengeluaran }} transaksi pengeluaran</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="report-stat">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="report-stat-label mb-2">Saldo Bersih</div>
                    <div class="report-stat-value {{ $saldoBersih < 0 ? 'text-danger' : '' }}">
                        {{ $rupiah($saldoBersih) }}
                    </div>
                </div>

                <div class="report-stat-icon report-icon-blue">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>

            <div class="small text-muted mt-3">Pemasukan dikurangi pengeluaran</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="report-stat">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="report-stat-label mb-2">Rasio Tabungan</div>
                    <div class="report-stat-value">{{ $persen($rasioTabungan) }}</div>
                </div>

                <div class="report-stat-icon report-icon-amber">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>

            <div class="small text-muted mt-3">Dari total pemasukan</div>
        </div>
    </div>
</div>
