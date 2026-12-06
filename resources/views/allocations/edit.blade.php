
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

    // Mengambil data alokasi lama atau data setelah validasi gagal.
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
        box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
    }

    .btn-tambah-alokasi:disabled {
        opacity: .55;
        cursor: not-allowed;
        box-shadow: none;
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
        border-color: #cbd5e1;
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
        transition: .2s ease;
    }

    .btn-hapus-dompet:hover {
        background: #fecaca;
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

<div class="card card-warning card-outline">

    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-edit mr-2"></i>
            Form Edit Alokasi Bulanan
        </h3>
    </div>

    <form action="{{ route('allocations.update', $budget->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            {{-- Pesan kesalahan validasi --}}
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
                            @foreach($namaBulan as $nomor => $nama)
                                <option value="{{ $nomor }}"
                                    {{ old('bulan', $budget->bulan) == $nomor ? 'selected' : '' }}>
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
                               value="{{ old('tahun', $budget->tahun) }}"
                               required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Total Uang Bulanan (Rp)</label>

                        <input type="number"
                               name="total_uang"
                               id="total_uang"
                               class="form-control input-nominal"
                               min="1"
                               step="1"
                               placeholder="Masukkan total uang bulanan"
                               value="{{ old('total_uang', $budget->total_uang) }}"
                               required>
                    </div>
                </div>

            </div>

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
                            <p>Total Uang Bulanan</p>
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
                            <p id="label-sisa">Sisa Uang</p>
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

                Total alokasi melebihi total uang bulanan.
                Silakan periksa kembali nominal alokasi.

            </div>

            <div class="alert alert-warning"
                 id="peringatan-total"
                 style="display: none;">

                <i class="fas fa-exclamation-circle mr-1"></i>

                Total uang bulanan harus lebih dari Rp0.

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
                                style="width: 100%;">

                            <i class="fas fa-plus"></i>
                            Tambah Dompet

                        </button>
                    </div>

                </div>

            </div>


            {{-- TABEL DOMPET TERPILIH --}}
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

            <div class="alert alert-warning"
                 id="peringatan-dompet"
                 style="display: none;">

                <i class="fas fa-exclamation-circle mr-1"></i>
                Minimal satu dompet harus dipilih.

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

{{-- JAVASCRIPT --}}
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

    // Menyimpan ID dompet yang sudah ditampilkan.
    const dompetTerpilih = new Set();

    // Data alokasi yang sudah tersimpan atau hasil validasi sebelumnya.
    const alokasiLama = @json($dataAlokasi);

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

    // Menambahkan dompet ke daftar.
    function tambahDompet(id, nama, icon, warna, nominal = '') {

        if (dompetTerpilih.has(String(id))) {
            return;
        }

        dompetTerpilih.add(String(id));

        const row = document.createElement('tr');
        row.className = 'baris-dompet';

        // Nomor urut.
        const nomor = document.createElement('td');
        nomor.className = 'nomor-dompet align-middle';

        // Nama dompet dan ikon.
        const namaCell = document.createElement('td');
        namaCell.className = 'align-middle';

        const ikon = document.createElement('i');
        ikon.className = icon + ' mr-2';
        ikon.style.color = warna;

        namaCell.appendChild(ikon);
        namaCell.appendChild(document.createTextNode(nama));

        // Input nominal.
        const nominalCell = document.createElement('td');

        const input = document.createElement('input');
        input.type = 'number';
        input.name = 'allocations[' + id + ']';
        input.className = 'form-control input-nominal nominal-alokasi';
        input.min = '0';
        input.step = '1';
        input.placeholder = 'Masukkan nominal';
        input.value = nominal;
        input.required = true;

        input.addEventListener('input', hitungAlokasi);

        nominalCell.appendChild(input);

        // Tombol hapus.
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

        // Gabungkan seluruh kolom.
        row.appendChild(nomor);
        row.appendChild(namaCell);
        row.appendChild(nominalCell);
        row.appendChild(aksiCell);

        daftarDompet.appendChild(row);

        // Nonaktifkan pilihan yang sudah ditambahkan.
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

    // Menghapus dompet dari daftar.
    function hapusDompet(id, row) {

        dompetTerpilih.delete(String(id));

        row.remove();

        // Aktifkan kembali pilihan dompet.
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

    // Menghitung total alokasi.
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

        // Mengubah warna sisa uang.
        if (sisaUang < 0) {

            remainingBox.classList.remove('bg-success');
            remainingBox.classList.add('bg-danger');

            remainingLabel.textContent = 'Kelebihan Alokasi';

        } else {

            remainingBox.classList.remove('bg-danger');
            remainingBox.classList.add('bg-success');

            remainingLabel.textContent = 'Sisa Uang';

        }

        // Peringatan jika alokasi melebihi anggaran.
        warningAllocation.style.display =
            totalAlokasi > totalUang && totalUang > 0
                ? 'block'
                : 'none';

        // Peringatan jika total uang belum diisi.
        warningTotal.style.display =
            totalUang <= 0
                ? 'block'
                : 'none';

        // Peringatan jika tidak ada dompet.
        warningWallet.style.display =
            dompetTerpilih.size === 0
                ? 'block'
                : 'none';

        // Validasi tombol simpan.
        submitButton.disabled =
            totalUang <= 0 ||
            dompetTerpilih.size === 0 ||
            totalAlokasi > totalUang;
    }

    // Hitung ulang jika total uang berubah.
    totalInput.addEventListener('input', hitungAlokasi);

    // Memunculkan dompet yang sebelumnya sudah tersimpan.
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
