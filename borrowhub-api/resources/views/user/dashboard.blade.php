
@extends('layouts.users.user')

@section('title', 'Katalog Aset & Ruangan - BorrowHub')

@section('content')
<div class="catalog-page">
    <div class="catalog-section">

        {{-- Informasi ketentuan --}}
        <div class="catalog-notice">
            <div class="notice-item">
                <span class="material-symbols-outlined">schedule</span>
                <span>Denda keterlambatan:</span>
                <strong>Rp5.000/hari</strong>
            </div>

            <div class="notice-item">
                <span class="material-symbols-outlined">inventory_2</span>
                <span>Barang hilang:</span>
                <strong>Wajib diganti</strong>
            </div>
        </div>

        {{-- Header katalog --}}
        <section class="catalog-heading">
            <div>
                <span class="catalog-eyebrow">BORROWHUB · KATALOG FASILITAS</span>
                <h1>Katalog Aset &amp; Ruangan</h1>
                <p>Temukan dan ajukan peminjaman fasilitas kampus.</p>
            </div>

            <div class="catalog-search">
                <span class="material-symbols-outlined">search</span>
                <input
                    type="search"
                    id="catalog-search"
                    placeholder="Cari barang atau ruangan..."
                >
            </div>
        </section>

        {{-- Filter katalog --}}
        <section class="catalog-toolbar">
            <div class="catalog-filters">
                <button
                    type="button"
                    id="catalog-tab-barang"
                    class="filter-btn active"
                    data-filter="barang"
                >
                    <span class="material-symbols-outlined">devices</span>
                    Barang
                </button>

                <button
                    type="button"
                    id="catalog-tab-ruangan"
                    class="filter-btn"
                    data-filter="ruangan"
                >
                    <span class="material-symbols-outlined">meeting_room</span>
                    Ruangan
                </button>
            </div>

            <span id="catalog-result-count" class="catalog-count">
                Memuat katalog...
            </span>
        </section>

        {{-- Daftar aset dari database --}}
        <section>
            <div id="catalog-grid" class="asset-grid">
                {{-- Kartu barang dan ruangan dibuat oleh dashboard.js --}}
            </div>

            {{-- Pesan jika hasil tidak ditemukan --}}
            <div id="catalog-empty" class="empty-catalog" hidden>
                <span class="material-symbols-outlined">search_off</span>
                <strong>Aset tidak ditemukan</strong>
                <p>Coba gunakan kata kunci pencarian lainnya.</p>
            </div>
        </section>

        {{-- Pagination --}}
        <div class="catalog-pagination">
            <span>Menampilkan katalog aset</span>
            <div>
                <button type="button" disabled>
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <span class="current-page">1</span>
                <button type="button" disabled>
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </div>

    </div>
</div>

{{-- Modal pengajuan --}}
@include('user.partials.borrowing-modal')
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/katalog.css') }}">
    <link rel="stylesheet" href="{{ asset('css/borrowing-modal.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/borrowing-modal.js') }}"></script>
@endpush
