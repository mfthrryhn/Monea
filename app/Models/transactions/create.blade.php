
@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi')

@section('content')

<style>
    .transaksi-form-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .transaksi-form-card .card-header {
        padding: 16px 20px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    .transaksi-form-card .card-title {
        color: #142b4a;
        font-weight: 700;
    }

    .transaksi-form-card .card-body {
        padding: 22px;
    }

    .transaksi-form-card label {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .transaksi-form-card .form-control {
        min-height: 40px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 13px;
    }

    .transaksi-form-card .form-control:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
    }

    .saldo-utama-info {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 17px;
        margin-bottom: 22px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 9px;
    }

    .saldo-utama-info .info-label {
        color: #475569;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .saldo-utama-info .info-nominal {
        color: #1d4ed8;
        font-size: 20px;
        font-weight: 700;
    }

    .saldo-utama-info i {
        color: #2563eb;
        font-size: 24px;
    }

    .transaksi-form-footer {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 15px 20px;
        background: #fff;
        border-top: 1px solid #e2e8f0;
    }

    .btn-simpan-transaksi,
    .btn-kembali-transaksi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
    }

    .btn-simpan-transaksi {
        color: #fff;
        background: #2563eb;
        border: 1px solid #2563eb;
    }

    .btn-simpan-transaksi:hover {
        color: #fff;
        background: #1d4ed8;
    }

    .btn-kembali-transaksi {
        color: #475569 !important;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .btn-kembali-transaksi:hover {
        background: #e2e8f0;
    }

    .transaksi-info {
        padding: 12px 15px;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .transaksi-info i {
        margin-right: 5px;
    }

    @media(max-width: 575px) {
        .transaksi-form-footer {
            flex-direction: column-reverse;
        }

        .transaksi-form-footer a,
        .transaksi-form-footer button {
            width: 100%;
        }

        .saldo-utama-info .info-nominal {
            font-size: 17px;
        }
    }
</style>

<div class="container-fluid px-0">

    {{-- Pesan kesalahan --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Transaksi belum dapat disimpan:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-primary card-outline transaksi-form-card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-plus-circle mr-2"></i>
                Form Tambah Transaksi
            </h3>
        </div>

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <div class="card-body">

                {{-- Informasi Saldo Utama --}}
                <div class="saldo-utama-info">
                    <div>
                        <div class="info-label">Saldo Utama Saat Ini</div>

                        <div class="info-nominal">
                            Rp{{ number_format((float) $saldoUtama, 0, ',', '.') }}
                        </div>
                    </div>

                    <i class="fas fa-wallet"></i>
                </div>

                {{-- Jenis transaksi --}}
                <div class="form-group">
                    <label>Jenis Transaksi</label>

                    <select name="jenis"
                            id="jenis"
                            class="form-control"
                            required>

                        {{-- Pemasukan menjadi pilihan pertama dan default --}}
                        <option value="pemasukan"
                            {{ old('jenis', 'pemasukan') == 'pemasukan' ? 'selected' : '' }}>
                            Pemasukan
                        </option>

                        <option value="pengeluaran"
                            {{ old('jenis') == 'pengeluaran' ? 'selected' : '' }}>
                            Pengeluaran
                        </option>

                        <option value="transfer"
                            {{ old('jenis') == 'transfer' ? 'selected' : '' }}>
                            Transfer Antar Dompet
                        </option>

                    </select>
                </div>

                {{-- Informasi jika belum ada dompet --}}
                @if($wallets->isEmpty())
                    <div id="dompet-warning"
                         class="alert alert-warning transaksi-info"
                         style="display: none;">

                        <i class="fas fa-exclamation-triangle"></i>

                        Kamu belum memiliki dompet untuk bulan ini.
                        Buat alokasi bulanan terlebih dahulu agar bisa
                        melakukan pengeluaran atau transfer.

                        <a href="{{ route('allocations.index') }}">
                            Buat alokasi bulanan
                        </a>.
                    </div>
                @endif

                {{-- Dompet asal --}}
                <div class="form-group" id="from-group">
                    <label>Dompet Asal</label>

                    <select name="from_allocation_id"
                            id="from_allocation_id"
                            class="form-control">

                        <option value="">-- Pilih Dompet Asal --</option>

                        @foreach($wallets as $wallet)
                            <option value="{{ $wallet->id }}"
                                {{ old('from_allocation_id') == $wallet->id ? 'selected' : '' }}>

                                {{ $wallet->category->nama ?? 'Dompet' }}
                                (Saldo: Rp{{ number_format($wallet->saldo, 0, ',', '.') }})

                            </option>
                        @endforeach

                    </select>

                    @error('from_allocation_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Dompet tujuan --}}
                <div class="form-group" id="to-group">
                    <label>Dompet Tujuan</label>

                    <select name="to_allocation_id"
                            id="to_allocation_id"
                            class="form-control">

                        <option value="">-- Pilih Dompet Tujuan --</option>

                        @foreach($wallets as $wallet)
                            <option value="{{ $wallet->id }}"
                                {{ old('to_allocation_id') == $wallet->id ? 'selected' : '' }}>

                                {{ $wallet->category->nama ?? 'Dompet' }}
                                (Saldo: Rp{{ number_format($wallet->saldo, 0, ',', '.') }})

                            </option>
                        @endforeach

                    </select>

                    @error('to_allocation_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Nominal --}}
                <div class="form-group">
                    <label>Nominal (Rupiah)</label>

                    <input type="number"
                           name="nominal"
                           class="form-control"
                           min="1"
                           step="1"
                           value="{{ old('nominal') }}"
                           placeholder="Contoh: 50000"
                           required>

                    @error('nominal')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div class="form-group">
                    <label>Tanggal Transaksi</label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           required>

                    @error('tanggal')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Keterangan --}}
                <div class="form-group mb-0">
                    <label>Keterangan</label>

                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"
                              maxlength="255"
                              placeholder="Contoh: Uang kiriman orang tua atau membeli makan siang">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            {{-- Tombol --}}
            <div class="transaksi-form-footer">

                <a href="{{ route('transactions.index') }}"
                   class="btn-kembali-transaksi">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>

                <button type="submit" class="btn-simpan-transaksi">
                    <i class="fas fa-save"></i>
                    Simpan Transaksi
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')
<script>
    // Mengatur tampilan form berdasarkan jenis transaksi.
    function aturFormTransaksi() {
        const jenis = document.getElementById('jenis');

        if (!jenis) return;

        const fromGroup = document.getElementById('from-group');
        const toGroup = document.getElementById('to-group');

        const fromSelect = document.getElementById('from_allocation_id');
        const toSelect = document.getElementById('to_allocation_id');

        const pemasukanInfo = document.getElementById('pemasukan-info');
        const dompetWarning = document.getElementById('dompet-warning');

        if (jenis.value === 'pemasukan') {

            // Pemasukan langsung masuk ke Saldo Utama.
            fromGroup.style.display = 'none';
            toGroup.style.display = 'none';

            pemasukanInfo.style.display = 'block';

            fromSelect.required = false;
            toSelect.required = false;

            fromSelect.value = '';
            toSelect.value = '';

            if (dompetWarning) {
                dompetWarning.style.display = 'none';
            }

        } else if (jenis.value === 'pengeluaran') {

            // Pengeluaran menggunakan dompet asal.
            fromGroup.style.display = 'block';
            toGroup.style.display = 'none';

            pemasukanInfo.style.display = 'none';

            fromSelect.required = true;
            toSelect.required = false;

            toSelect.value = '';

            if (dompetWarning) {
                dompetWarning.style.display = 'block';
            }

        } else {

            // Transfer menggunakan dompet asal dan tujuan.
            fromGroup.style.display = 'block';
            toGroup.style.display = 'block';

            pemasukanInfo.style.display = 'none';

            fromSelect.required = true;
            toSelect.required = true;

            if (dompetWarning) {
                dompetWarning.style.display = 'block';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const jenis = document.getElementById('jenis');

        if (jenis) {
            jenis.addEventListener('change', aturFormTransaksi);

            // Jalankan saat halaman pertama kali dibuka.
            aturFormTransaksi();
        }
    });
</script>
@endpush
