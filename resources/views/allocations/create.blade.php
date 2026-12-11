
@extends('layouts.app')

@section('title', 'Tambah Alokasi')
@section('page-title', 'Tambah Alokasi Bulanan')

@section('content')

@php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $saldoTersedia = (float) ($saldoUtama ?? 0);
    $alokasiLama = old('allocations', []);
    $dompetLama = array_keys($alokasiLama);
@endphp

<style>
    .input-nominal::-webkit-inner-spin-button,
    .input-nominal::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .input-nominal {
        -moz-appearance: textfield;
    }

    .small-box .inner h4 {
        font-size: 22px;
        font-weight: 700;
    }

    .small-box .inner p {
        font-size: 14px;
        margin-bottom: 0;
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
        padding: 6px 10px;
        cursor: pointer;
    }

    .btn-hapus-dompet:hover {
        background: #fecaca;
    }

    .saldo-utama-panel {
        padding: 15px 18px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
    }

    .saldo-utama-panel .saldo-label {
        color: #475569;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .saldo-utama-panel .saldo-nominal {
        color: #1d4ed8;
        font-size: 23px;
        font-weight: 700;
    }

    .saldo-utama-panel i {
        color: #2563eb;
        font-size: 27px;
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
    }
</style>

<div class="card card-primary card-outline">

    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-wallet mr-2"></i>
            Form Tambah Alokasi Bulanan
        </h3>
    </div>

    <form action="{{ route('allocations.store') }}" method="POST">
        @csrf

        <div class="card-body">

            {{-- Pesan kesalahan --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- INFORMASI ANGGARAN --}}
            <h5 class="font-weight-bold mb-3">
                <i class="fas fa-wallet text-primary mr-1"></i>
                Informasi Anggaran
            </h5>

            <div class="row">

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Bulan</label>

                        <select name="bulan" class="form-control" required>
                            <option value="">Pilih Bulan</option>

                            @foreach($namaBulan as $nomor => $nama)
                                <option value="{{ $nomor }}"
                                    {{ old('bulan', now()->month) == $nomor ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tahun</label>

                        <input type="number"
                               name="tahun"
                               class="form-control input-nominal"
                               min="2020"
                               max="2100"
                               value="{{ old('tahun', now()->year) }}"
                               required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Saldo Utama Tersedia (Rp)</label>

                        <input type="number"
                               name="total_uang"
                               id="total_uang"
                               class="form-control input-nominal"
                               value="{{ $saldoTersedia }}"
                               readonly>

                        <small class="text-muted">
                            Saldo ini akan digunakan sebagai batas maksimal alokasi.
                        </small>
                    </div>
                </div>

            </div>

            {{-- Informasi jika saldo utama kosong --}}
            @if($saldoTersedia <= 0)
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Saldo Utama kamu masih kosong. Catat pemasukan terlebih dahulu
                    sebelum membuat alokasi bulanan.
                    <a href="{{ route('transactions.create') }}">
                        Tambah pemasukan
                    </a>.
                </div>
            @endif

            <hr>

            {{-- RINGKASAN PEMBAGIAN UANG --}}
            <h5 class="font-weight-bold mb-3">
                <i class="fas fa-chart-pie text-primary mr-1"></i>
                Ringkasan Pembagian Uang
            </h5>

            <div class="row">

                <div class="col-md-4">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h4 id="tampilan-total">Rp0</h4>
                            <p>Saldo Utama</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h4 id="tampilan-alokasi">Rp0</h4>
                            <p>Total Alokasi</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="small-box bg-success" id="kotak-sisa">
                        <div class="inner">
                            <h4 id="tampilan-sisa">Rp0</h4>
                            <p id="label-sisa">Sisa Saldo Utama</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>

            </div>

            <div class="alert alert-danger"
                 id="peringatan-alokasi"
                 style="display: none;">

                <i class="fas fa-exclamation-triangle mr-1"></i>
                Total alokasi melebihi Saldo Utama yang tersedia.

            </div>

            <div class="alert alert-warning"
                 id="peringatan-total"
                 style="display: none;">

                <i class="fas fa-exclamation-circle mr-1"></i>
                Saldo Utama belum mencukupi untuk membuat alokasi.

            </div>

            <div class="alert alert-info"
                 id="peringatan-dompet"
                 style="display: none;">

                <i class="fas fa-info-circle mr-1"></i>
                Silakan pilih minimal satu dompet dan masukkan nominal alokasinya.

            </div>

            <hr>

            {{-- PEMBAGIAN UANG KE DOMPET --}}
            <h5 class="font-weight-bold mb-3">
                <i class="fas fa-layer-group text-primary mr-1"></i>
                Pembagian Uang ke Dompet
            </h5>

            {{-- PILIH DOMPET --}}
            <div class="form-group">
                <label for="pilih_dompet">Pilih Dompet</label>

                <div class="row">

                    <div class="col-md-9">
                        <select id="pilih_dompet" class="form-control">
                            <option value="">-- Pilih Dompet --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                        data-nama="{{ $category->nama }}"
                                        data-icon="{{ $category->icon ?? 'fas fa-wallet' }}"
                                        data-warna="{{ $category->warna ?? '#2878D0' }}"
                                        {{ in_array($category->id, $dompetLama) ? 'disabled' : '' }}>
                                    {{ $category->nama }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3 mt-2 mt-md-0">
                        <button type="button"
                                class="btn-tambah-alokasi"
                                id="tombol-tambah-dompet"
                                style="width: 100%;"
                                {{ $saldoTersedia <= 0 ? 'disabled' : '' }}>

                            <i class="fas fa-plus"></i>
                            Tambah Dompet

                        </button>
                    </div>

                </div>
            </div>

            {{-- TABEL DOMPET YANG DIPILIH --}}
            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="bg-light">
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
                    id="tombol-simpan"
                    disabled>

                <i class="fas fa-save"></i>
                Simpan Alokasi

            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const totalInput = document.getElementById('total_uang');

    const saldoUtama = Number(totalInput.value) || 0;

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

    // Data dompet lama jika validasi form gagal.
    const alokasiLama = @json($alokasiLama);

    function formatRupiah(angka) {
        return 'Rp' + angka.toLocaleString('id-ID');
    }

    // Memperbarui nomor urut tabel.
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

    // Menambahkan dompet ke tabel.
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

    // Menghapus dompet dari tabel.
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

    // Tombol tambah dompet.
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

    // Menghitung seluruh nominal alokasi.
    function hitungAlokasi() {

        let totalAlokasi = 0;
        let nominalTidakValid = false;

        document.querySelectorAll('.nominal-alokasi').forEach(function (input) {

            const nilai = input.value.trim();

            if (nilai === '' || Number(nilai) <= 0 || !Number.isInteger(Number(nilai))) {
                nominalTidakValid = true;
            }

            totalAlokasi += Math.max(0, Number(nilai) || 0);
        });

        const sisaUang = saldoUtama - totalAlokasi;
        const melebihiSaldo = totalAlokasi > saldoUtama;

        totalDisplay.textContent = formatRupiah(saldoUtama);
        allocationDisplay.textContent = formatRupiah(totalAlokasi);

        remainingDisplay.textContent = formatRupiah(Math.abs(sisaUang));

        if (melebihiSaldo) {

            remainingBox.classList.remove('bg-success');
            remainingBox.classList.add('bg-danger');

            remainingLabel.textContent = 'Kelebihan Alokasi';

        } else {

            remainingBox.classList.remove('bg-danger');
            remainingBox.classList.add('bg-success');

            remainingLabel.textContent = 'Sisa Saldo Utama';
        }

        warningAllocation.style.display = melebihiSaldo ? 'block' : 'none';

        warningTotal.style.display = saldoUtama <= 0 ? 'block' : 'none';

        warningWallet.style.display =
            dompetTerpilih.size === 0 ? 'block' : 'none';

        submitButton.disabled =
            saldoUtama <= 0 ||
            dompetTerpilih.size === 0 ||
            totalAlokasi <= 0 ||
            melebihiSaldo ||
            nominalTidakValid;
    }

    // Pulihkan dompet yang sebelumnya dipilih jika validasi gagal.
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
