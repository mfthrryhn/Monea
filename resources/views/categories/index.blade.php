
@extends('layouts.app')

@section('title', 'Kategori Dompet')
@section('page-title', 'Kategori Dompet')

@section('content')

<style>
    .kategori-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .kategori-panel .card-header {
        padding: 16px 20px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    .kategori-panel .card-title {
        color: #142b4a;
        font-weight: 700;
    }

    .btn-tambah-kategori {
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

    .btn-tambah-kategori:hover {
        background: #1d4ed8;
    }

    .kategori-table {
        margin-bottom: 0;
        font-size: 13px;
    }

    .kategori-table thead th {
        padding: 13px;
        color: #142b4a;
        background: #eff6ff;
        border-bottom: 1px solid #dbeafe;
        white-space: nowrap;
    }

    .kategori-table tbody td {
        padding: 13px;
        vertical-align: middle;
    }

    .kategori-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #eff6ff;
        font-size: 16px;
    }

    .btn-edit-kategori,
    .btn-hapus-kategori {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-edit-kategori {
        color: #b45309;
        background: #fef3c7;
        border: 1px solid #fde68a;
    }

    .btn-edit-kategori:hover {
        color: #92400e;
        background: #fde68a;
    }

    .btn-hapus-kategori {
        color: #dc2626;
        background: #fee2e2;
        border: 1px solid #fecaca;
    }

    .btn-hapus-kategori:hover {
        color: #991b1b;
        background: #fecaca;
    }

    .empty-kategori {
        padding: 40px 15px !important;
        color: #94a3b8;
        text-align: center;
    }

    .kategori-footer {
        padding: 15px 20px;
        border-top: 1px solid #e2e8f0;
    }

    .warna-kategori {
        display: inline-block;
        width: 18px;
        height: 18px;
        border-radius: 5px;
        vertical-align: middle;
        border: 1px solid rgba(0,0,0,.08);
    }
</style>

<div class="container-fluid px-0">

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi kesalahan --}}
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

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

    <div class="kategori-panel">

        {{-- Header --}}
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">

            <h3 class="card-title mb-2 mb-md-0">
                <i class="fas fa-tags mr-2 text-primary"></i>
                Daftar Kategori Dompet
            </h3>

            <a href="{{ route('categories.create') }}"
               class="btn-tambah-kategori">
                <i class="fas fa-plus"></i>
                Tambah Kategori
            </a>

        </div>

        {{-- Tabel kategori --}}
        <div class="table-responsive">

            <table class="table table-hover kategori-table">

                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Nama Kategori</th>
                        <th>Ikon</th>
                        <th>Warna</th>
                        <th>Status</th>
                        <th class="text-center" width="190">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $index => $category)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            {{-- Nama kategori --}}
                            <td>
                                <strong>{{ $category->nama }}</strong>
                            </td>

                            {{-- Ikon --}}
                            <td>
                                <span class="kategori-icon">
                                    <i class="{{ $category->icon ?? 'fas fa-wallet' }}"
                                       style="color: {{ $category->warna ?? '#2878D0' }}">
                                    </i>
                                </span>

                                <small class="text-muted ml-1">
                                    {{ $category->icon ?? 'fas fa-wallet' }}
                                </small>
                            </td>

                            {{-- Warna --}}
                            <td>
                                <span class="warna-kategori"
                                      style="background: {{ $category->warna ?? '#2878D0' }}">
                                </span>

                                <small class="ml-1">
                                    {{ $category->warna ?? '#2878D0' }}
                                </small>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($category->user_id === null)
                                    <span class="badge badge-info">
                                        Kategori Bawaan
                                    </span>
                                @else
                                    <span class="badge badge-success">
                                        Kategori Saya
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="text-center">

                                @if($category->user_id === auth()->id())

                                    <button type="button"
                                            class="btn-edit-kategori"
                                            data-toggle="modal"
                                            data-target="#editCategory{{ $category->id }}">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </button>

                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-hapus-kategori">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>

                                    </form>

                                @else

                                    <span class="text-muted">
                                        <i class="fas fa-lock mr-1"></i>
                                        Terkunci
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-kategori">
                                <i class="fas fa-tags fa-3x mb-3"></i>

                                <p class="mb-0 font-weight-bold">
                                    Belum ada kategori.
                                </p>

                                <small>
                                    Silakan tambahkan kategori pertama kamu.
                                </small>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Footer --}}
        <div class="kategori-footer d-flex justify-content-between align-items-center flex-wrap">

            <small class="text-muted">
                Menampilkan {{ $categories->count() }} kategori.
            </small>

            <small class="text-muted mt-2 mt-md-0">
                <i class="fas fa-info-circle mr-1"></i>
                Kategori bawaan tidak dapat diubah.
            </small>

        </div>

    </div>

    {{-- Modal edit kategori --}}
    @foreach($categories as $category)

        @if($category->user_id === auth()->id())

            <div class="modal fade"
                 id="editCategory{{ $category->id }}"
                 tabindex="-1"
                 role="dialog"
                 aria-hidden="true">

                <div class="modal-dialog" role="document">

                    <div class="modal-content">

                        <form action="{{ route('categories.update', $category->id) }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            <div class="modal-header">
                                <h5 class="modal-title font-weight-bold">
                                    <i class="fas fa-edit mr-2 text-primary"></i>
                                    Edit Kategori
                                </h5>

                                <button type="button"
                                        class="close"
                                        data-dismiss="modal">
                                    <span>&times;</span>
                                </button>
                            </div>

                            <div class="modal-body">

                                <div class="form-group">
                                    <label>Nama Kategori</label>

                                    <input type="text"
                                           name="nama"
                                           class="form-control"
                                           value="{{ $category->nama }}"
                                           maxlength="100"
                                           required>
                                </div>

                                <div class="form-group">
                                    <label>Ikon Font Awesome</label>

                                    <input type="text"
                                           name="icon"
                                           class="form-control"
                                           value="{{ $category->icon }}">
                                </div>

                                <div class="form-group">
                                    <label>Warna Kategori</label>

                                    <input type="color"
                                           name="warna"
                                           class="form-control"
                                           value="{{ $category->warna ?? '#2878D0' }}"
                                           style="height: 42px;">
                                </div>

                            </div>

                            <div class="modal-footer">

                                <button type="button"
                                        class="btn btn-default"
                                        data-dismiss="modal">
                                    Batal
                                </button>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i>
                                    Simpan Perubahan
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        @endif

    @endforeach

</div>

@endsection
