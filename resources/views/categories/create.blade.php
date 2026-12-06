
@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

@php
    // Daftar ikon Font Awesome berdasarkan kelompok
    $iconGroups = [
        'Keuangan' => [
            'wallet', 'money-bill', 'money-bill-wave', 'money-bill-transfer',
            'coins', 'piggy-bank', 'credit-card', 'landmark',
            'sack-dollar', 'hand-holding-dollar', 'chart-line',
            'chart-pie', 'vault', 'receipt', 'calculator', 'cash-register'
        ],

        'Makanan & Minuman' => [
            'utensils', 'pizza-slice', 'burger', 'bowl-food',
            'ice-cream', 'cake-candles', 'mug-hot', 'apple-whole',
            'lemon', 'carrot', 'fish', 'egg', 'bread-slice',
            'cookie', 'wine-glass', 'bottle-water'
        ],

        'Transportasi' => [
            'car', 'car-side', 'motorcycle', 'bus',
            'train', 'plane', 'bicycle', 'taxi',
            'ship', 'truck', 'gas-pump', 'charging-station',
            'plane-departure', 'road', 'traffic-light'
        ],

        'Pendidikan & Pekerjaan' => [
            'book', 'book-open', 'book-open-reader',
            'graduation-cap', 'school', 'laptop', 'computer',
            'pen', 'pencil', 'file', 'folder', 'briefcase',
            'chalkboard', 'user-graduate', 'clipboard',
            'business-time'
        ],

        'Kesehatan & Perawatan' => [
            'heart', 'hospital', 'kit-medical', 'stethoscope',
            'pills', 'syringe', 'user-doctor', 'dumbbell',
            'spa', 'hand-holding-heart', 'bandage',
            'capsules', 'eye', 'tooth'
        ],

        'Rumah & Kebutuhan' => [
            'house', 'bed', 'couch', 'bath',
            'lightbulb', 'shirt', 'basket-shopping',
            'cart-shopping', 'bag-shopping', 'soap',
            'toilet-paper', 'fan', 'chair', 'sink',
            'blender', 'plug'
        ],

        'Hiburan & Hobi' => [
            'gamepad', 'film', 'music', 'headphones',
            'camera', 'futbol', 'basketball', 'volleyball',
            'dice', 'ticket', 'guitar', 'palette',
            'paintbrush', 'masks-theater', 'book-open-reader'
        ],

        'Teknologi & Komunikasi' => [
            'mobile-screen', 'phone', 'wifi', 'desktop',
            'keyboard', 'mouse', 'tablet-screen-button',
            'printer', 'tv', 'envelope', 'comment',
            'message', 'video', 'cloud', 'database'
        ],

        'Belanja & Gaya Hidup' => [
            'store', 'store-shopping', 'tags', 'tag',
            'gift', 'gem', 'glasses', 'watch',
            'ring', 'spray-can', 'scissors',
            'shopping-bag', 'basket-shopping'
        ],

        'Lainnya' => [
            'paw', 'leaf', 'tree', 'sun',
            'moon', 'bell', 'star', 'fire',
            'umbrella', 'globe', 'plane-departure',
            'calendar', 'clock', 'flag', 'ellipsis',
            'circle-question', 'gift', 'handshake'
        ],
    ];
@endphp

<style>
    .kategori-form-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .kategori-form-panel .card-header {
        padding: 16px 20px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    .kategori-form-panel .card-title {
        color: #142b4a;
        font-weight: 700;
    }

    .kategori-form-panel .card-body {
        padding: 22px;
    }

    .kategori-form-panel label {
        color: #142b4a;
        font-size: 13px;
        font-weight: 600;
    }

    .kategori-form-panel .form-control {
        border-radius: 7px;
    }

    .btn-simpan-kategori {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        color: #fff !important;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
    }

    .btn-simpan-kategori:hover {
        background: #1d4ed8;
    }

    .icon-preview {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .icon-preview-box {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 8px;
        font-size: 20px;
    }

    .icon-preview-info {
        flex: 1;
    }

    .icon-preview-info strong {
        display: block;
        color: #142b4a;
        font-size: 13px;
    }

    .icon-preview-info small {
        color: #64748b;
    }

    .btn-pilih-ikon {
        padding: 8px 12px;
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-pilih-ikon:hover {
        background: #dbeafe;
    }

    /* Tampilan pilihan ikon di dalam modal */
    .icon-picker-search {
        position: relative;
        margin-bottom: 18px;
    }

    .icon-picker-search i {
        position: absolute;
        left: 12px;
        top: 12px;
        color: #94a3b8;
    }

    .icon-picker-search input {
        padding-left: 36px;
    }

    .icon-group-title {
        color: #142b4a;
        font-size: 13px;
        font-weight: 700;
        margin: 18px 0 10px;
    }

    .icon-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 9px;
    }

    .icon-option {
        min-height: 76px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: #fff;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        transition: .2s;
    }

    .icon-option i {
        font-size: 21px;
    }

    .icon-option span {
        font-size: 10px;
        text-align: center;
    }

    .icon-option:hover,
    .icon-option.active {
        background: #eff6ff;
        color: #2563eb;
        border-color: #2563eb;
    }

    .icon-picker-empty {
        display: none;
        padding: 25px 10px;
        color: #64748b;
        text-align: center;
        font-size: 13px;
    }

    .icon-picker-empty.show {
        display: block;
    }

    .icon-picker-body {
        max-height: 480px;
        overflow-y: auto;
    }

    @media (max-width: 576px) {
        .icon-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
</style>

<div class="container-fluid px-0">

    <div class="mb-3">
        <a href="{{ route('categories.index') }}" class="text-muted">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali ke Daftar Kategori
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">

            <div class="kategori-form-panel">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus-circle mr-2 text-primary"></i>
                        Form Tambah Kategori
                    </h3>
                </div>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        {{-- Nama kategori --}}
                        <div class="form-group">
                            <label>Nama Kategori</label>

                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="{{ old('nama') }}"
                                   placeholder="Contoh: Kesehatan"
                                   maxlength="100"
                                   required>
                        </div>

                        {{-- Pilih ikon --}}
                        <div class="form-group">
                            <label>Ikon Kategori</label>

                            <input type="hidden"
                                   name="icon"
                                   id="selectedIcon"
                                   value="{{ old('icon', 'fas fa-wallet') }}">

                            <div class="icon-preview">

                                <div class="icon-preview-box">
                                    <i id="previewIcon"
                                       class="{{ old('icon', 'fas fa-wallet') }}"></i>
                                </div>

                                <div class="icon-preview-info">
                                    <strong>Ikon Terpilih</strong>
                                    <small id="selectedIconName">
                                        {{ old('icon', 'fas fa-wallet') }}
                                    </small>
                                </div>

                                <button type="button"
                                        class="btn-pilih-ikon"
                                        data-toggle="modal"
                                        data-target="#iconPickerModal">
                                    <i class="fas fa-icons mr-1"></i>
                                    Pilih Ikon
                                </button>

                            </div>
                        </div>

                        {{-- Warna kategori --}}
                        <div class="form-group">
                            <label>Warna Kategori</label>

                            <input type="color"
                                   name="warna"
                                   class="form-control"
                                   value="{{ old('warna', '#2878D0') }}"
                                   style="height: 42px;">
                        </div>

                    </div>

                    <div class="card-footer bg-white">

                        <button type="submit" class="btn-simpan-kategori">
                            <i class="fas fa-save"></i>
                            Simpan Kategori
                        </button>

                        <a href="{{ route('categories.index') }}"
                           class="btn btn-default">
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

{{-- Modal pilihan ikon --}}
<div class="modal fade" id="iconPickerModal" tabindex="-1" role="dialog">

    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-icons text-primary mr-2"></i>
                    Pilih Ikon Kategori
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <p class="text-muted small mb-3">
                    Pilih ikon yang sesuai dengan kategori kamu.
                </p>

                {{-- Pencarian ikon --}}
                <div class="icon-picker-search">
                    <i class="fas fa-search"></i>

                    <input type="text"
                           id="iconSearch"
                           class="form-control"
                           placeholder="Cari ikon, contoh: wallet, car, book...">
                </div>

                <div class="icon-picker-body" id="iconPickerBody">

                    @foreach($iconGroups as $groupName => $icons)

                        <div class="icon-group"
                             data-group="{{ $groupName }}">

                            <div class="icon-group-title">
                                {{ $groupName }}
                            </div>

                            <div class="icon-grid">

                                @foreach($icons as $icon)

                                    <button type="button"
                                            class="icon-option"
                                            data-icon="fas fa-{{ $icon }}"
                                            data-name="{{ str_replace('-', ' ', $icon) }}">

                                        <i class="fas fa-{{ $icon }}"></i>

                                        <span>
                                            {{ ucwords(str_replace('-', ' ', $icon)) }}
                                        </span>

                                    </button>

                                @endforeach

                            </div>

                        </div>

                    @endforeach

                    <div class="icon-picker-empty" id="iconEmpty">
                        <i class="fas fa-search mb-2"></i>
                        <div>Ikon tidak ditemukan.</div>
                        <small>Coba gunakan kata pencarian lainnya.</small>
                    </div>

                </div>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-default"
                        data-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectedInput = document.getElementById('selectedIcon');
    const previewIcon = document.getElementById('previewIcon');
    const selectedIconName = document.getElementById('selectedIconName');

    const iconOptions = document.querySelectorAll('.icon-option');
    const searchInput = document.getElementById('iconSearch');
    const iconGroups = document.querySelectorAll('.icon-group');
    const iconEmpty = document.getElementById('iconEmpty');

    // Memperbarui ikon yang dipilih
    function updateIcon(iconClass) {

        selectedInput.value = iconClass;
        previewIcon.className = iconClass;
        selectedIconName.textContent = iconClass;

        iconOptions.forEach(function (button) {

            button.classList.toggle(
                'active',
                button.dataset.icon === iconClass
            );

        });
    }

    // Memilih ikon dari modal
    iconOptions.forEach(function (button) {

        button.addEventListener('click', function () {

            updateIcon(this.dataset.icon);

            // Tutup modal setelah ikon dipilih
            $('#iconPickerModal').modal('hide');

        });

    });

    // Pencarian ikon berdasarkan nama
    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();
        let totalFound = 0;

        iconGroups.forEach(function (group) {

            const buttons = group.querySelectorAll('.icon-option');
            let groupFound = 0;

            buttons.forEach(function (button) {

                const iconName = button.dataset.name.toLowerCase();
                const iconClass = button.dataset.icon.toLowerCase();

                const match =
                    iconName.includes(keyword) ||
                    iconClass.includes(keyword);

                button.style.display = match ? 'flex' : 'none';

                if (match) {
                    groupFound++;
                    totalFound++;
                }

            });

            // Sembunyikan kelompok jika tidak ada hasil
            group.style.display = groupFound > 0 ? 'block' : 'none';

        });

        iconEmpty.classList.toggle('show', totalFound === 0);

    });

    // Bersihkan pencarian setiap kali modal dibuka
    $('#iconPickerModal').on('shown.bs.modal', function () {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('input'));
    });

    // Menampilkan ikon awal
    updateIcon(selectedInput.value);

});
</script>

@endsection
