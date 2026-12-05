
@extends('layouts.admins.admin')

@section('title', 'Kategori - BorrowHub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
@endpush

@section('content')

<div class="kategori-page">

    {{-- Header halaman --}}
    <div class="kategori-heading">
        <div>
            <div class="kategori-eyebrow">
                <span></span>
                SARANA DAN PRASARANA
            </div>

            <h1>Kategori</h1>
            <p>Kelola kategori aset dan fasilitas kampus.</p>
        </div>

        <button type="button" class="kategori-add-btn" id="add-category-btn">
            <span class="material-symbols-outlined">add</span>
            Tambah Kategori
        </button>
    </div>

    {{-- Ringkasan kategori dari database --}}
    <div class="kategori-stats">

        <div class="kategori-stat-card">
            <div class="kategori-stat-icon blue">
                <span class="material-symbols-outlined">category</span>
            </div>
            <div>
                <span>Total Kategori</span>
                <strong id="total-categories">0</strong>
            </div>
        </div>

        <div class="kategori-stat-card">
            <div class="kategori-stat-icon green">
                <span class="material-symbols-outlined">inventory_2</span>
            </div>
            <div>
                <span>Kategori Barang</span>
                <strong id="total-items">0</strong>
            </div>
        </div>

        <div class="kategori-stat-card">
            <div class="kategori-stat-icon orange">
                <span class="material-symbols-outlined">meeting_room</span>
            </div>
            <div>
                <span>Kategori Ruangan</span>
                <strong id="total-facilities">0</strong>
            </div>
        </div>

    </div>

    {{-- Pencarian dan filter --}}
    <div class="kategori-toolbar">

        <div class="kategori-search">
            <span class="material-symbols-outlined">search</span>
            <input
                type="text"
                id="search-input"
                placeholder="Cari nama kategori..."
                autocomplete="off"
            >
        </div>

        <div class="kategori-filters">

            <button
                type="button"
                class="cat-filter-btn active"
                data-filter="all"
            >
                Semua
                <span id="filter-all-count">0</span>
            </button>

            <button
                type="button"
                class="cat-filter-btn"
                data-filter="barang"
            >
                Barang
                <span id="filter-item-count">0</span>
            </button>

            <button
                type="button"
                class="cat-filter-btn"
                data-filter="ruangan"
            >
                Ruangan
                <span id="filter-facility-count">0</span>
            </button>

        </div>

    </div>

    {{-- Daftar kategori dari API --}}
    <div class="kategori-grid" id="category-grid">
        {{-- Kartu kategori dibuat melalui JavaScript --}}
    </div>

    {{-- Loading --}}
    <div class="kategori-empty" id="loading-state">
        <span class="material-symbols-outlined">progress_activity</span>
        <strong>Memuat kategori...</strong>
    </div>

    {{-- Empty state --}}
    <div class="kategori-empty hidden" id="empty-state">
        <span class="material-symbols-outlined">search_off</span>
        <strong>Kategori tidak ditemukan</strong>
        <p>Coba gunakan kata kunci atau filter yang berbeda.</p>
    </div>

    {{-- Informasi jumlah kategori --}}
    <div class="kategori-bottom">
        <span>
            Menampilkan
            <strong id="visible-count">0</strong>
            dari
            <strong id="display-total">0</strong>
            kategori
        </span>
    </div>

</div>

{{-- Modal tambah dan edit kategori --}}
<div class="kategori-modal hidden" id="category-modal">

    <div class="kategori-modal-overlay" id="modal-overlay"></div>

    <div class="kategori-modal-content">

        {{-- Header modal --}}
        <div class="kategori-modal-header">
            <div>
                <span>FORM KATEGORI</span>
                <h2 id="modal-title">Tambah Kategori</h2>
                <p id="modal-description">
                    Lengkapi informasi kategori baru.
                </p>
            </div>

            <button
                type="button"
                id="close-modal-btn"
                aria-label="Tutup modal"
            >
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        {{-- Form kategori --}}
        <form id="category-form">

            {{-- Tipe kategori --}}
            <div class="kategori-form-group">
                <label>Tipe Kategori</label>

                <div class="kategori-radio-group">

                    <label>
                        <input
                            type="radio"
                            name="entity_type"
                            value="item"
                            checked
                        >
                        <span>Barang</span>
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="entity_type"
                            value="facility"
                        >
                        <span>Ruangan</span>
                    </label>

                </div>
            </div>

            {{-- Nama kategori --}}
            <div class="kategori-form-group">
                <label for="category-name">Nama Kategori</label>

                <input
                    type="text"
                    id="category-name"
                    placeholder="Contoh: Elektronik & Multimedia"
                    maxlength="100"
                    required
                >
            </div>

            {{-- Tombol modal --}}
            <div class="kategori-modal-actions">

                <button
                    type="button"
                    class="kategori-cancel-btn"
                    id="cancel-modal-btn"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="kategori-submit-btn"
                    id="submit-category-btn"
                >
                    <span class="material-symbols-outlined">save</span>
                    Simpan Kategori
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/kategori.js') }}"></script>
@endpush
