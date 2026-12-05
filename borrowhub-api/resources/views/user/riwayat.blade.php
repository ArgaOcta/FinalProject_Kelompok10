
@extends('layouts.users.user')

@section('title', 'Riwayat Booking - BorrowHub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/riwayat-booking.css') }}">
@endpush

@section('content')

<main class="history-page">
    <div class="history-container">

        {{-- Header halaman --}}
        <section class="page-heading">
            <div class="heading-content">
                <div class="breadcrumb">
                    <span>Portal Civitas Kampus</span>
                    <span class="material-symbols-outlined">chevron_right</span>
                    <strong>Riwayat &amp; Status Booking</strong>
                </div>

                <h1>Riwayat Peminjaman &amp; Booking</h1>
                <p>
                    Pantau status pengajuan, masa tenggang pengembalian,
                    dan riwayat sirkulasi inventaris secara real-time.
                </p>
            </div>

            <button type="button" class="history-button button-light" id="history-refresh">
                <span class="material-symbols-outlined">refresh</span>
                Muat Ulang
            </button>
        </section>

        {{-- Statistik transaksi --}}
        <section class="stats-grid">

            <article class="stat-card">
                <div>
                    <span class="stat-label">Menunggu Approval</span>
                    <div class="stat-value">
                        <strong id="stat-pending">0</strong>
                        <small>Pengajuan</small>
                    </div>
                </div>
                <div class="stat-icon warning">
                    <span class="material-symbols-outlined">schedule</span>
                </div>
            </article>

            <article class="stat-card">
                <div>
                    <span class="stat-label">Sedang Dipinjam</span>
                    <div class="stat-value">
                        <strong id="stat-ongoing">0</strong>
                        <small>Aset / Ruangan</small>
                    </div>
                </div>
                <div class="stat-icon primary">
                    <span class="material-symbols-outlined">sync_alt</span>
                </div>
            </article>

            <article class="stat-card">
                <div>
                    <span class="stat-label">Selesai Dikembalikan</span>
                    <div class="stat-value">
                        <strong id="stat-completed">0</strong>
                        <small>Transaksi</small>
                    </div>
                </div>
                <div class="stat-icon success">
                    <span class="material-symbols-outlined">check_circle</span>
                </div>
            </article>

            <article class="stat-card">
                <div>
                    <span class="stat-label">Perhatian</span>
                    <div class="stat-value danger-text">
                        <strong id="stat-overdue">0</strong>
                        <small>Item Telat</small>
                    </div>
                </div>
                <div class="stat-icon danger">
                    <span class="material-symbols-outlined">warning</span>
                </div>
            </article>

        </section>

        {{-- Pencarian dan filter --}}
        <section class="filter-section">

            <div class="filter-toolbar">
                <div class="search-box">
                    <span class="material-symbols-outlined">search</span>
                    <input
                        type="text"
                        id="history-search"
                        placeholder="Cari kode transaksi, nama alat, atau ruangan..."
                    >
                </div>

                <div class="sort-control">
                    <span>Urutkan:</span>
                    <button type="button" class="sort-button" id="history-sort">
                        Terbaru
                        <span class="material-symbols-outlined">expand_more</span>
                    </button>
                </div>
            </div>

            <div class="filter-tabs">
                <button type="button" class="filter-tab active" data-filter="all">
                    Semua <span id="count-all">0</span>
                </button>

                <button type="button" class="filter-tab" data-filter="pending">
                    Menunggu Approval <span class="count-warning" id="count-pending">0</span>
                </button>

                <button type="button" class="filter-tab" data-filter="ongoing">
                    Sedang Dipinjam <span id="count-ongoing">0</span>
                </button>

                <button type="button" class="filter-tab" data-filter="completed">
                    Selesai / Dikembalikan <span id="count-completed">0</span>
                </button>

                <button type="button" class="filter-tab" data-filter="rejected">
                    Ditolak / Dibatalkan <span id="count-rejected">0</span>
                </button>
            </div>

        </section>

        {{-- Daftar riwayat --}}
        <section class="history-list" id="history-list">

            {{-- Loading --}}
            <div class="history-empty" id="history-loading">
                <span class="material-symbols-outlined">sync</span>
                <p>Memuat riwayat peminjaman dan booking...</p>
            </div>

            {{-- Error --}}
            <div class="history-empty" id="history-error" hidden>
                <span class="material-symbols-outlined">error_outline</span>
                <p id="history-error-message">
                    Gagal memuat data riwayat.
                </p>
                <button type="button" class="history-button button-secondary" id="history-retry">
                    Coba Lagi
                </button>
            </div>

            {{-- Data kosong --}}
            <div class="history-empty" id="history-empty" hidden>
                <span class="material-symbols-outlined">history</span>
                <h3>Belum Ada Riwayat</h3>
                <p>
                    Pengajuan peminjaman barang dan booking ruangan
                    akan muncul di halaman ini.
                </p>
            </div>

            {{-- Kartu transaksi dibuat melalui JavaScript --}}
            <div id="history-items"></div>

        </section>

        {{-- Pagination --}}
        <div class="history-pagination" id="history-pagination" hidden>

            <p id="history-pagination-info">
                Menampilkan 0 transaksi
            </p>

            <div class="pagination-buttons" id="history-pagination-buttons">
                {{-- Tombol pagination dibuat melalui JavaScript --}}
            </div>

        </div>

    </div>
</main>

@endsection

@push('scripts')
    <script src="{{ asset('js/riwayat.js') }}"></script>
@endpush
