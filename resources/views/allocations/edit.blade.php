
@extends('layouts.app')

@section('title', 'Edit Alokasi')
@section('page-title', 'Edit Alokasi Bulanan')

@section('content')

@php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $alokasiLama = $budget->allocations->keyBy('category_id');

    /*
     * Saldo tersedia untuk edit:
     * Saldo Utama sekarang + saldo seluruh dompet anggaran lama.
     *
     * Controller melarang edit anggaran yang sudah memiliki transaksi,
     * sehingga saldo dompet lama dapat dikembalikan terlebih dahulu.
     */
    $saldoTersedia = (float) (auth()->user()->saldo_utama ?? 0)
        + (float) $budget->allocations->sum('saldo');

    $dataAlokasi = old('allocations');

    if (!is_array($dataAlokasi)) {
        $dataAlokasi = $alokasiLama->mapWithKeys(function ($alokasi) {
            return [
                $alokasi->category_id => $alokasi->jumlah_alokasi
            ];
        })->all();
    }
@endphp

<style>
    .alokasi-edit-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .alokasi-edit-card .card-header {
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
        padding: 17px 20px;
    }

    .alokasi-edit-card .card-title {
        color: #263445;
        font-size: 16px;
    }

    .alokasi-edit-card .card-body {
        padding: 22px;
    }

    .alokasi-section-title {
        color: #263445;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .alokasi-section-title i {
        color: #2563eb;
    }

    .alokasi-edit-card .form-control {
        border: 1px solid #dbe3ed;
        border-radius: 7px;
        height: 40px;
        font-size: 13px;
    }

    .alokasi-edit-card .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, .10);
    }

    .alokasi-edit-card label {
        color: #475569;
        font-size: 13px;
        font-weight: 600;
    }

    .input-nominal::-webkit-inner-spin-button,
    .input-nominal::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .input-nominal {
        -moz-appearance: textfield;
    }

    .saldo-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 9px;
        padding: 13px 15px;
        margin-bottom: 20px;
    }

    .saldo-info i {
        color: #2563eb;
    }

    .saldo-info strong {
        color: #1d4ed8;
    }

    .saldo-info p {
        color: #64748b;
        font-size: 12px;
        margin: 4px 0 0;
    }

    .alokasi-summary {
        border-radius: 10px;
        padding: 17px;
        min-height: 105px;
        position: relative;
        overflow: hidden;
        margin-bottom: 15px;
    }

    .alokasi-summary h4 {
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 5px;
        position: relative;
        z-index: 1;
    }

    .alokasi-summary p {
        font-size: 13px;
        margin-bottom: 0;
        position: relative;
        z-index: 1;
    }

    .alokasi-summary .summary-icon {
        position: absolute;
        right: 13px;
        top: 20px;
        font-size: 35px;
        opacity: .18;
    }

    .summary-primary {
        background: #2563eb;
        color: #fff;
    }

    .summary-info {
        background: #0ea5e9;
        color: #fff;
    }

    .summary-success {
        background: #16a34a;
        color: #fff;
    }

    .summary-danger {
        background: #dc2626;
        color: #fff;
    }

    .btn-tambah-alokasi {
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
        transition: .2s ease;
        cursor: pointer;
    }

    .btn-tambah-alokasi:hover {
        color: #fff !important;
        background: #1d4ed8;
        border-color: #1d4ed8;
    }

    .btn-tambah-alokasi:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .btn-kembali-alokasi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        color: #475569 !important;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .btn-kembali-alokasi:hover {
        color: #334155 !important;
        background: #e2e8f0;
    }

    .alokasi-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 15px 20px;
        background: #fff;
        border-top: 1px solid #e2e8f0;
    }

    .btn-hapus-dompet {
        border: none;
        background: #fee2e2;
        color: #dc2626;
        border-radius: 6px;
        padding: 7px 11px;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-hapus-dompet:hover {
        background: #fecaca;
    }

    .table-alokasi thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        vertical-align: middle;
    }

    .table-alokasi tbody td {
        font-size: 13px;
        vertical-align: middle;
    }

    @media (max-width: 575px) {
        .alokasi-form-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .alokasi-form-footer a,
        .alokasi-form-footer button {
            width: 100%;
        }

        .alokasi-edit-card .card-body {
            padding: 15px;
        }
    }
</style>

<div class="card alokasi-edit-card">

    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-edit mr-2 text-primary"></i>
            Form Edit Alokasi Bulanan
        </h3>
    </div>

    <form action="{{ route('allocations.update', $budget->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            {{-- PESAN VALIDASI --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- INFORMASI SALDO --}}
            <div class="saldo-info">
                <div class="d-flex align-items-center">
                    <i class="fas fa-wallet mr-2"></i>
                    <strong>Saldo Utama Tersedia</strong>
                </div>

                <h4 class="font-weight-bold mb-0 mt-2">
                    Rp{{ number_format($saldoTersedia, 0, ',', '.') }}
                </h4>

                <p>
                    Saldo ini sudah memperhitungkan pengembalian saldo dompet dari anggaran yang sedang diedit.
                </p>
            </div>

            {{-- INFORMASI ANGGARAN --}}
            <h5 class="alokasi-section-title">
                <i class="fas fa-calendar-alt mr-1"></i>
                Informasi Anggaran
            </h5>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Bulan Anggaran</label>

                        <select name="bulan" class="form-control" required>
                            @foreach($namaBulan as $nomor => $nama)
                                <option value="{{ $nomor }}"
                                    {{ old('bulan', $budget->bulan) == $nomor ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tahun Anggaran</label>

                        <input type="number"
                               name="tahun"
                               class="form-control input-nominal"
                               min="2020"
                               max="2100"
                               value="{{ old('tahun', $budget->tahun) }}"
                               required>
                    </div>
                </div>

            </div>

            {{-- SALDO TERSEDIA --}}
            <div class="form-group">
                <label>Saldo Utama untuk Dialokasikan (Rp)</label>

                <input type="number"
                       name="total_uang"
                       id="total_uang"
                       class="form-control input-nominal"
                       value="{{ old('total_uang', $saldoTersedia) }}"
                       min="1"
                       step="1"
                       readonly>

                <small class="text-muted">
                    Nilai ini dihitung otomatis berdasarkan Saldo Utama dan saldo dompet anggaran lama.
                </small>
            </div>

            <hr>

            {{-- RINGKASAN --}}
            <h5 class="alokasi-section-title">
                <i class="fas fa-chart-pie mr-1"></i>
                Ringkasan Pembagian Uang
            </h5>

            <div class="row">

                <div class="col-md-4">
                    <div class="alokasi-summary summary-primary">
                        <h4 id="tampilan-total">Rp0</h4>
                        <p>Saldo Utama Tersedia</p>
                        <i class="fas fa-wallet summary-icon"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="alokasi-summary summary-info">
                        <h4 id="tampilan-alokasi">Rp0</h4>
                        <p>Total Alokasi</p>
                        <i class="fas fa-chart-pie summary-icon"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="alokasi-summary summary-success" id="kotak-sisa">
                        <h4 id="tampilan-sisa">Rp0</h4>
                        <p id="label-sisa">Sisa Saldo Utama</p>
                        <i class="fas fa-coins summary-icon"></i>
                    </div>
                </div>

            </div>

            <div class="alert alert-danger"
                 id="peringatan-alokasi"
                 style="display:none;">

                <i class="fas fa-exclamation-triangle mr-1"></i>
                Total alokasi melebihi Saldo Utama yang tersedia.
                Silakan periksa kembali nominal alokasi.

            </div>

            <div class="alert alert-warning"
                 id="peringatan-total"
                 style="display:none;">

                <i class="fas fa-exclamation-circle mr-1"></i>
                Saldo Utama harus lebih dari Rp0.

            </div>

            <div class="alert alert-warning"
                 id="peringatan-dompet"
                 style="display:none;">

                <i class="fas fa-exclamation-circle mr-1"></i>
                Minimal satu dompet harus dipilih.

            </div>

            <hr>

            {{-- PEMBAGIAN KE DOMPET --}}
            <h5 class="alokasi-section-title">
                <i class="fas fa-layer-group mr-1"></i>
                Pembagian Uang ke Dompet
            </h5>

            <div class="form-group">

                <label for="pilih_dompet">Pilih Dompet</label>

                <div class="row">

                    <div class="col-md-9">
                        <select id="pilih_dompet" class="form-control">

                            <option value="">-- Pilih Dompet --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                        data-nama="{{ $category->nama }}"
                                        data-icon="{{ $category->icon }}"
                                        data-warna="{{ $category->warna }}"
                                        {{ array_key_exists($category->id, $dataAlokasi) ? 'disabled' : '' }}>
                                    {{ $category->nama }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3 mt-2 mt-md-0">
                        <button type="button"
                                class="btn-tambah-alokasi"
                                id="tombol-tambah-dompet"
                                style="width:100%;">

                            <i class="fas fa-plus"></i>
                            Tambah Dompet

                        </button>
                    </div>

                </div>

            </div>

            {{-- DAFTAR DOMPET --}}
            <div class="table-responsive">

                <table class="table table-bordered table-alokasi">

                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Dompet</th>
                            <th width="250">Nominal Alokasi (Rp)</th>
                            <th width="80" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="daftar-dompet">

                        <tr id="dompet-kosong">
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-wallet fa-2x mb-2 d-block"></i>
                                Belum ada dompet yang dipilih.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="alokasi-form-footer">

            <a href="{{ route('allocations.index') }}"
               class="btn-kembali-alokasi">

                <i class="fas fa-arrow-left"></i>
                Kembali

            </a>

            <button type="submit"
                    class="btn-tambah-alokasi"
                    id="tombol-simpan">

                <i class="fas fa-save"></i>
                Perbarui Alokasi

            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const totalInput = document.getElementById('total_uang');
    const pilihDompet = document.getElementById('pilih_dompet');
    const tombolTambah = document.getElementById('tombol-tambah-dompet');
    const daftarDompet = document.getElementById('daftar-dompet');

    const totalDisplay = document.getElementById('tampilan-total');
    const allocationDisplay = document.getElementById('tampilan-alokasi');
    const remainingDisplay = document.getElementById('tampilan-sisa');

    const remainingBox = document.getElementById('kotak-sisa');
    const remainingLabel = document.getElementById('label-sisa');

    const warningAllocation = document.getElementById('peringatan-alokasi');
    const warningTotal = document.getElementById('peringatan-total');
    const warningWallet = document.getElementById('peringatan-dompet');

    const submitButton = document.getElementById('tombol-simpan');

    const dompetTerpilih = new Set();

    const alokasiLama = @json($dataAlokasi);

    function formatRupiah(angka) {
        return 'Rp' + angka.toLocaleString('id-ID');
    }

    function perbaruiNomor() {

        const rows = daftarDompet.querySelectorAll('.baris-dompet');

        rows.forEach(function (row, index) {
            row.querySelector('.nomor-dompet').textContent = index + 1;
        });

        const barisKosong = document.getElementById('dompet-kosong');

        if (barisKosong) {
            barisKosong.style.display = rows.length === 0 ? '' : 'none';
        }
    }

    function tambahDompet(id, nama, icon, warna, nominal = '') {

        if (dompetTerpilih.has(String(id))) {
            return;
        }

        dompetTerpilih.add(String(id));

        const row = document.createElement('tr');
        row.className = 'baris-dompet';

        const nomor = document.createElement('td');
        nomor.className = 'nomor-dompet align-middle';

        const namaCell = document.createElement('td');
        namaCell.className = 'align-middle';

        const ikon = document.createElement('i');
        ikon.className = icon + ' mr-2';
        ikon.style.color = warna;

        namaCell.appendChild(ikon);
        namaCell.appendChild(document.createTextNode(nama));

        const nominalCell = document.createElement('td');

        const input = document.createElement('input');
        input.type = 'number';
        input.name = 'allocations[' + id + ']';
        input.className = 'form-control input-nominal nominal-alokasi';
        input.min = '1';
        input.step = '1';
        input.placeholder = 'Masukkan nominal';
        input.value = nominal;
        input.required = true;

        input.addEventListener('input', hitungAlokasi);

        nominalCell.appendChild(input);

        const aksiCell = document.createElement('td');
        aksiCell.className = 'text-center align-middle';

        const tombolHapus = document.createElement('button');
        tombolHapus.type = 'button';
        tombolHapus.className = 'btn-hapus-dompet';
        tombolHapus.innerHTML = '<i class="fas fa-trash"></i>';
        tombolHapus.title = 'Hapus dompet';

        tombolHapus.addEventListener('click', function () {
            hapusDompet(id, row);
        });

        aksiCell.appendChild(tombolHapus);

        row.appendChild(nomor);
        row.appendChild(namaCell);
        row.appendChild(nominalCell);
        row.appendChild(aksiCell);

        daftarDompet.appendChild(row);

        const option = pilihDompet.querySelector(
            'option[value="' + id + '"]'
        );

        if (option) {
            option.disabled = true;
        }

        pilihDompet.value = '';

        perbaruiNomor();
        hitungAlokasi();
    }

    function hapusDompet(id, row) {

        dompetTerpilih.delete(String(id));
        row.remove();

        const option = pilihDompet.querySelector(
            'option[value="' + id + '"]'
        );

        if (option) {
            option.disabled = false;
        }

        perbaruiNomor();
        hitungAlokasi();
    }

    tombolTambah.addEventListener('click', function () {

        const id = pilihDompet.value;

        if (!id) {
            alert('Silakan pilih dompet terlebih dahulu.');
            return;
        }

        const option = pilihDompet.options[pilihDompet.selectedIndex];

        tambahDompet(
            id,
            option.dataset.nama,
            option.dataset.icon,
            option.dataset.warna
        );
    });

    function hitungAlokasi() {

        const totalUang = Math.max(
            0,
            Number(totalInput.value) || 0
        );

        let totalAlokasi = 0;

        document.querySelectorAll('.nominal-alokasi').forEach(function (input) {
            totalAlokasi += Math.max(0, Number(input.value) || 0);
        });

        const sisaUang = totalUang - totalAlokasi;

        totalDisplay.textContent = formatRupiah(totalUang);
        allocationDisplay.textContent = formatRupiah(totalAlokasi);

        remainingDisplay.textContent = formatRupiah(
            Math.abs(sisaUang)
        );

        if (sisaUang < 0) {

            remainingBox.classList.remove('summary-success');
            remainingBox.classList.add('summary-danger');

            remainingLabel.textContent = 'Kelebihan Alokasi';

        } else {

            remainingBox.classList.remove('summary-danger');
            remainingBox.classList.add('summary-success');

            remainingLabel.textContent = 'Sisa Saldo Utama';
        }

        warningAllocation.style.display =
            totalAlokasi > totalUang && totalUang > 0
                ? 'block'
                : 'none';

        warningTotal.style.display =
            totalUang <= 0
                ? 'block'
                : 'none';

        warningWallet.style.display =
            dompetTerpilih.size === 0
                ? 'block'
                : 'none';

        submitButton.disabled =
            totalUang <= 0 ||
            dompetTerpilih.size === 0 ||
            totalAlokasi <= 0 ||
            totalAlokasi > totalUang;
    }

    // Memunculkan kembali dompet yang sudah tersimpan.
    Object.keys(alokasiLama).forEach(function (id) {

        const option = pilihDompet.querySelector(
            'option[value="' + id + '"]'
        );

        if (option) {

            tambahDompet(
                id,
                option.dataset.nama,
                option.dataset.icon,
                option.dataset.warna,
                alokasiLama[id]
            );
        }
    });

    perbaruiNomor();
    hitungAlokasi();

});
</script>
@endpush
