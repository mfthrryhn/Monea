@extends('layouts.app')

@section('title', 'Laporan Detail')
@section('page-title', 'Laporan Detail')

@section('content')

@php
    $rupiah = fn (float|int $nilai): string => ((float) $nilai < 0 ? '-Rp ' : 'Rp ')
        .number_format(abs((float) $nilai), 0, ',', '.');
    $persen = fn (float|int $nilai): string => number_format((float) $nilai, 1, ',', '.').'%';
    $transaksiTransfer = $transaksi->where('jenis', 'transfer');
@endphp

<div class="container-fluid px-0">

    @include('laporan._header')

    @include('laporan._summary')

    <div class="row">
        <div class="col-12 col-lg-6">
            <section class="report-panel">
                <div class="report-panel-title">Pemasukan per Kategori</div>
                <p class="report-panel-subtitle">Sumber pemasukan pada periode ini.</p>

                @if ($kategoriPemasukan->isEmpty())
                    <div class="report-empty">Belum ada pemasukan pada periode ini.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover report-table mb-0">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th class="text-right">Total</th>
                                    <th class="text-right">Persentase</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($kategoriPemasukan as $kategori)
                                    <tr>
                                        <td>
                                            <span class="report-dot mr-2" style="background-color: {{ $kategori['warna'] }}"></span>
                                            {{ $kategori['nama'] }}
                                        </td>
                                        <td class="text-right text-nowrap text-success font-weight-bold">
                                            {{ $rupiah($kategori['total']) }}
                                        </td>
                                        <td class="text-right text-nowrap">{{ $persen($kategori['persen']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th>Total Pemasukan</th>
                                    <th class="text-right text-success">{{ $rupiah($totalPemasukan) }}</th>
                                    <th class="text-right">100,0%</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        <div class="col-12 col-lg-6">
            <section class="report-panel">
                <div class="report-panel-title">Pengeluaran per Kategori</div>
                <p class="report-panel-subtitle">Tujuan pengeluaran pada periode ini.</p>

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
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($kategoriPengeluaran as $kategori)
                                    <tr>
                                        <td>
                                            <span class="report-dot mr-2" style="background-color: {{ $kategori['warna'] }}"></span>
                                            {{ $kategori['nama'] }}
                                        </td>
                                        <td class="text-right text-nowrap text-danger font-weight-bold">
                                            {{ $rupiah($kategori['total']) }}
                                        </td>
                                        <td class="text-right text-nowrap">{{ $persen($kategori['persen']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th>Total Pengeluaran</th>
                                    <th class="text-right text-danger">{{ $rupiah($totalPengeluaran) }}</th>
                                    <th class="text-right">100,0%</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>

    @include('laporan._budget')

    <div class="row">
        <div class="col-12 col-lg-6">
            <section class="report-panel">
                <div class="report-panel-title">Saldo Dompet</div>
                <p class="report-panel-subtitle">Alokasi dan sisa saldo setiap dompet.</p>

                @if ($realisasiBudget->isEmpty())
                    <div class="report-empty">Belum ada dompet untuk periode ini.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover report-table mb-0">
                            <thead>
                                <tr>
                                    <th>Dompet</th>
                                    <th class="text-right">Alokasi</th>
                                    <th class="text-right">Sisa Saldo</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($realisasiBudget as $dompet)
                                    <tr>
                                        <td class="font-weight-bold">{{ $dompet['nama'] }}</td>
                                        <td class="text-right text-nowrap">{{ $rupiah($dompet['batas']) }}</td>
                                        <td class="text-right text-nowrap font-weight-bold {{ $dompet['saldo'] <= 0 ? 'text-danger' : 'text-success' }}">
                                            {{ $rupiah($dompet['saldo']) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        <div class="col-12 col-lg-6">
            <section class="report-panel">
                <div class="report-panel-title">Ringkasan Periode</div>
                <p class="report-panel-subtitle">Angka utama pada periode yang dipilih.</p>

                <div class="table-responsive">
                    <table class="table report-table mb-0">
                        <tbody>
                            <tr>
                                <th>Total pemasukan</th>
                                <td class="text-right text-success font-weight-bold">{{ $rupiah($totalPemasukan) }}</td>
                            </tr>
                            <tr>
                                <th>Total pengeluaran</th>
                                <td class="text-right text-danger font-weight-bold">{{ $rupiah($totalPengeluaran) }}</td>
                            </tr>
                            <tr>
                                <th>Saldo bersih</th>
                                <td class="text-right font-weight-bold {{ $saldoBersih < 0 ? 'text-danger' : '' }}">
                                    {{ $rupiah($saldoBersih) }}
                                </td>
                            </tr>
                            <tr>
                                <th>Rasio tabungan</th>
                                <td class="text-right font-weight-bold">{{ $persen($rasioTabungan) }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah transaksi</th>
                                <td class="text-right font-weight-bold">{{ $jumlahTransaksi }}</td>
                            </tr>
                            <tr>
                                <th>Total transfer</th>
                                <td class="text-right font-weight-bold">{{ $rupiah($totalTransfer) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    @if ($transaksiTransfer->isNotEmpty())
        <section class="report-panel">
            <div class="report-panel-title">Transfer Antar Dompet</div>
            <p class="report-panel-subtitle">Perpindahan saldo antar dompet pada periode ini.</p>

            <div class="table-responsive">
                <table class="table table-hover report-table mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Dari Dompet</th>
                            <th>Ke Dompet</th>
                            <th>Keterangan</th>
                            <th class="text-right">Nominal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($transaksiTransfer as $transfer)
                            <tr>
                                <td class="text-nowrap">
                                    {{ $transfer->tanggal->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td>{{ $transfer->fromAllocation?->category?->nama ?? '-' }}</td>
                                <td>{{ $transfer->toAllocation?->category?->nama ?? '-' }}</td>
                                <td>{{ $transfer->keterangan ?: '-' }}</td>
                                <td class="text-right text-nowrap font-weight-bold">
                                    {{ $rupiah($transfer->nominal) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <section class="report-panel">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <div class="report-panel-title">Semua Transaksi</div>
                <p class="report-panel-subtitle">Rincian seluruh transaksi pada periode ini.</p>
            </div>

            <span class="small text-muted">{{ $transaksi->count() }} transaksi</span>
        </div>

        @if ($transaksi->isEmpty())
            <div class="report-empty">Belum ada transaksi pada periode ini.</div>
        @else
            <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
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
                        @foreach ($transaksi as $item)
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

                                <td>{{ $item->keterangan ?: '-' }}</td>

                                <td class="text-right text-nowrap font-weight-bold {{ $item->jenis === 'pemasukan' ? 'text-success' : ($item->jenis === 'pengeluaran' ? 'text-danger' : '') }}">
                                    @if ($item->jenis === 'pemasukan')
                                        +
                                    @elseif ($item->jenis === 'pengeluaran')
                                        -
                                    @endif
                                    {{ $rupiah($item->nominal) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

</div>

@endsection
