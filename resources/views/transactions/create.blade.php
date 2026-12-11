@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Form Tambah Transaksi')

@section('content')
<style>
    .m-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }
    .m-card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: #fbfdff;
    }
    .m-card-title { margin: 0; font-size: 16px; font-weight: 700; color: #263445; }
    .m-card-body { padding: 22px; }
    .m-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .m-info-label { font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; }
    .m-info-value { font-size: 22px; font-weight: 700; color: #1d4ed8; }
    .m-form-group { margin-bottom: 18px; }
    .m-label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px; }
    .m-required { color: #dc2626; }
    .m-input, .m-select, .m-textarea {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 14px;
        color: #1e293b;
        background: #fff;
        min-height: 42px;
        transition: border-color .2s, box-shadow .2s;
    }
    .m-input:focus, .m-select:focus, .m-textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .m-textarea { min-height: 96px; resize: vertical; }
    .m-help { font-size: 12px; color: #64748b; margin-top: 6px; }
    .m-error { font-size: 12px; color: #dc2626; margin-top: 6px; }
    .m-alert-danger {
        background: #fef2f2; color: #991b1b; border: 1px solid #fecaca;
        border-radius: 10px; padding: 12px 16px; font-size: 13px; margin-bottom: 18px;
    }
    .m-alert-warning {
        background: #fffbeb; color: #92400e; border: 1px solid #fde68a;
        border-radius: 10px; padding: 12px 16px; font-size: 13px; margin-bottom: 18px;
    }
    .m-actions {
        display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap;
        padding-top: 8px; border-top: 1px solid #eef2f7; margin-top: 8px;
    }
    .m-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        height: 40px; padding: 0 20px; border-radius: 8px; font-size: 13px; font-weight: 600;
        border: 1px solid transparent; text-decoration: none !important; cursor: pointer; transition: all .2s;
        min-width: 120px;
    }
    .m-btn-primary { background: #2563eb; color: #fff; }
    .m-btn-primary:hover { background: #1d4ed8; color: #fff; }
    .m-btn-secondary { background: #fff; color: #475569; border-color: #cbd5e1; }
    .m-btn-secondary:hover { background: #f8fafc; color: #1e293b; }
    .is-hidden { display: none !important; }
    @media (max-width: 767px) {
        .m-card-body { padding: 16px; }
        .m-actions { flex-direction: column-reverse; }
        .m-btn { width: 100%; }
    }
</style>

@if ($errors->any())
    <div class="m-alert-danger">
        <strong><i class="fas fa-exclamation-circle mr-1"></i> Periksa kembali input Anda.</strong>
        <ul class="mb-0 mt-2 pl-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="m-card">
    <div class="m-card-header">
        <h2 class="m-card-title">Tambah Transaksi</h2>
    </div>
    <div class="m-card-body">
        <div class="m-info">
            <div>
                <div class="m-info-label">Saldo Utama Saat Ini</div>
                <div class="m-help" style="margin-top:4px;">Pemasukan akan menambah saldo ini.</div>
            </div>
            <div class="m-info-value">Rp{{ number_format($saldoUtama, 0, ',', '.') }}</div>
        </div>

        @if ($wallets->isEmpty())
            <div class="m-alert-warning">
                <i class="fas fa-info-circle mr-1"></i>
                Belum ada dompet/alokasi aktif. Transaksi pengeluaran dan transfer membutuhkan dompet.
                <a href="{{ route('allocations.index') }}" style="color:#1d4ed8; font-weight:600; text-decoration:underline;">Buka Alokasi Bulanan</a>.
            </div>
        @endif

        <form action="{{ route('transactions.store') }}" method="POST" id="form-transaksi">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="m-form-group">
                        <label for="jenis" class="m-label">Jenis Transaksi <span class="m-required">*</span></label>
                        <select name="jenis" id="jenis" class="m-select" required>
                            <option value="pemasukan" {{ old('jenis', 'pemasukan') === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="pengeluaran" {{ old('jenis') === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                            <option value="transfer" {{ old('jenis') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                        </select>
                        @error('jenis') <div class="m-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="m-form-group">
                        <label for="nominal" class="m-label">Nominal <span class="m-required">*</span></label>
                        <input type="number" name="nominal" id="nominal" class="m-input" min="1" step="1" value="{{ old('nominal') }}" placeholder="Contoh: 50000" required>
                        <div class="m-help">Masukkan nominal dalam rupiah (minimal Rp1).</div>
                        @error('nominal') <div class="m-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6" id="group-dompet-asal">
                    <div class="m-form-group">
                        <label for="from_allocation_id" class="m-label">Dompet Asal <span class="m-required" id="required-asal">*</span></label>
                        <select name="from_allocation_id" id="from_allocation_id" class="m-select">
                            <option value="">-- Pilih Dompet Asal --</option>
                            @foreach ($wallets as $wallet)
                                <option value="{{ $wallet->id }}" {{ (string) old('from_allocation_id') === (string) $wallet->id ? 'selected' : '' }}>
                                    {{ $wallet->category->nama ?? 'Dompet' }} — Saldo Rp{{ number_format($wallet->saldo, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        <div class="m-help">Digunakan untuk pengeluaran dan transfer.</div>
                        @error('from_allocation_id') <div class="m-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-6" id="group-dompet-tujuan">
                    <div class="m-form-group">
                        <label for="to_allocation_id" class="m-label">Dompet Tujuan <span class="m-required" id="required-tujuan">*</span></label>
                        <select name="to_allocation_id" id="to_allocation_id" class="m-select">
                            <option value="">-- Pilih Dompet Tujuan --</option>
                            @foreach ($wallets as $wallet)
                                <option value="{{ $wallet->id }}" {{ (string) old('to_allocation_id') === (string) $wallet->id ? 'selected' : '' }}>
                                    {{ $wallet->category->nama ?? 'Dompet' }} — Saldo Rp{{ number_format($wallet->saldo, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        <div class="m-help">Digunakan sebagai tujuan transfer.</div>
                        @error('to_allocation_id') <div class="m-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="m-form-group">
                        <label for="tanggal" class="m-label">Tanggal <span class="m-required">*</span></label>
                        <input type="date" name="tanggal" id="tanggal" class="m-input" value="{{ old('tanggal', now()->toDateString()) }}" required>
                        @error('tanggal') <div class="m-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="m-form-group">
                        <label for="keterangan" class="m-label">Keterangan</label>
                        <input type="text" name="keterangan" id="keterangan" class="m-input" maxlength="255" value="{{ old('keterangan') }}" placeholder="Contoh: Makan siang, gaji, pindah dana">
                        <div class="m-help">Opsional, maksimal 255 karakter.</div>
                        @error('keterangan') <div class="m-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="m-actions">
                <a href="{{ route('transactions.index') }}" class="m-btn m-btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="m-btn m-btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function aturFormTransaksi() {
        var jenisEl = document.getElementById('jenis');
        var groupAsal = document.getElementById('group-dompet-asal');
        var groupTujuan = document.getElementById('group-dompet-tujuan');
        var asalEl = document.getElementById('from_allocation_id');
        var tujuanEl = document.getElementById('to_allocation_id');
        var reqAsal = document.getElementById('required-asal');
        var reqTujuan = document.getElementById('required-tujuan');

        if (!jenisEl || !groupAsal || !groupTujuan || !asalEl || !tujuanEl || !reqAsal || !reqTujuan) {
            return;
        }

        var jenis = jenisEl.value;

        if (jenis === 'pemasukan') {
            groupAsal.classList.add('is-hidden');
            groupTujuan.classList.add('is-hidden');
            asalEl.required = false;
            tujuanEl.required = false;
            asalEl.value = '';
            tujuanEl.value = '';
            reqAsal.style.display = 'none';
            reqTujuan.style.display = 'none';
        } else if (jenis === 'pengeluaran') {
            groupAsal.classList.remove('is-hidden');
            groupTujuan.classList.add('is-hidden');
            asalEl.required = true;
            tujuanEl.required = false;
            tujuanEl.value = '';
            reqAsal.style.display = 'inline';
            reqTujuan.style.display = 'none';
        } else {
            groupAsal.classList.remove('is-hidden');
            groupTujuan.classList.remove('is-hidden');
            asalEl.required = true;
            tujuanEl.required = true;
            reqAsal.style.display = 'inline';
            reqTujuan.style.display = 'inline';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var jenisEl = document.getElementById('jenis');
        if (jenisEl) {
            jenisEl.addEventListener('change', aturFormTransaksi);
        }
        aturFormTransaksi();
    });
</script>
@endpush
