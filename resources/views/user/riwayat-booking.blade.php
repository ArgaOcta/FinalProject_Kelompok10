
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

            <button type="button" class="history-button button-light">
                <span class="material-symbols-outlined">download</span>
                Unduh Rekap (PDF)
            </button>
        </section>


        {{-- Statistik transaksi --}}
        <section class="stats-grid">

            <article class="stat-card">
                <div>
                    <span class="stat-label">Menunggu Approval</span>
                    <div class="stat-value">
                        <strong>2</strong>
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
                        <strong>3</strong>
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
                        <strong>28</strong>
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
                        <strong>1</strong>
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
                    <button type="button" class="sort-button">
                        Terbaru
                        <span class="material-symbols-outlined">expand_more</span>
                    </button>
                </div>
            </div>

            <div class="filter-tabs">
                <button type="button" class="filter-tab">
                    Semua <span>34</span>
                </button>

                <button type="button" class="filter-tab">
                    Menunggu Approval <span class="count-warning">2</span>
                </button>

                <button type="button" class="filter-tab active">
                    Sedang Dipinjam <span>3</span>
                </button>

                <button type="button" class="filter-tab">
                    Selesai / Dikembalikan <span>28</span>
                </button>

                <button type="button" class="filter-tab">
                    Ditolak <span>1</span>
                </button>
            </div>

        </section>


        {{-- Daftar riwayat booking --}}
        <section class="history-list">

            {{-- Booking 1 --}}
            <article class="history-card">

                <div class="item-info">
                    <img
                        class="item-image"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYNb_RH4pN3Pg8UKI-Hn4PFBrZI6uHZvxNC8W3uIaaWsumeOHrOMwW80XbVCJegA6ANjBEeVClHXtiyKn5xlBH6vyJ34j_KRPICCBcIx4U3L_UNSYGuCkK33isWnKGJ-Y4boYn2FnzlD-xwGnmJP1sSD06JHQciAKR0VtbNcYuO1wbNSbjMCpQ98ePZslprM8lQ3E4RJs0Y866kxCH94ub0RULt-vl1mTYg7MsbJIj"
                        alt="Sony Alpha A7 IV"
                    >

                    <div class="item-details">
                        <div class="item-tags">
                            <span class="booking-code">#BRW-012</span>
                            <span class="category">Elektronik &amp; Multimedia</span>
                            <span class="status pending">Menunggu Approval</span>
                        </div>

                        <h2>Sony Alpha A7 IV Kit</h2>

                        <div class="item-meta">
                            <span>
                                <span class="material-symbols-outlined">calendar_today</span>
                                26 Okt 2024 – 28 Okt 2024
                            </span>
                            <span>
                                <span class="material-symbols-outlined">inventory_2</span>
                                1 Unit
                            </span>
                            <span>
                                <span class="material-symbols-outlined">assignment_ind</span>
                                Tugas Akhir Multimedia
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-actions">
                    <button type="button" class="history-button button-danger-text">
                        Batalkan
                    </button>
                    <button type="button" class="history-button button-secondary">
                        Detail
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>

            </article>


            {{-- Booking 2 --}}
            <article class="history-card highlighted">

                <div class="item-info">
                    <img
                        class="item-image"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxmWJfgr-llAzffqjLYHs-obdfyeciz8o_2jdvYDUu8TIYxujeKBzBOg6-hnzmeDPgwlJLhyPDN6De9_p8zjRQj5VWnDhsHDDpX_4I4rY92YQqs2VF1NJQY3q-IBT8kAquyx9BTR6n69Ihhys16fxX8QGaieY4fbxf0JuCkS0YiimRjezOFG20t51U5L746jYmpivJiSwfbiqD1xVqQC170v-7tBhTtObiHsayxxL7"
                        alt="Ruang rapat eksekutif"
                    >

                    <div class="item-details">
                        <div class="item-tags">
                            <span class="booking-code">#BRW-009</span>
                            <span class="category">Ruang Fasilitas</span>
                            <span class="status approved">Approved • Aktif Digunakan</span>
                        </div>

                        <h2>Ruang Rapat Eksekutif (Kapasitas 16)</h2>

                        <div class="item-meta">
                            <span>
                                <span class="material-symbols-outlined">calendar_today</span>
                                Hari ini, 26 Okt 2024
                            </span>
                            <span>
                                <span class="material-symbols-outlined">schedule</span>
                                13:00 – 16:00 WIB (3 Jam)
                            </span>
                            <span>
                                <span class="material-symbols-outlined">location_on</span>
                                Gd. Rektorat Lt. 3
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-actions">
                    <button type="button" class="history-button button-primary">
                        <span class="material-symbols-outlined">contactless</span>
                        Akses Pintu (NFC/PIN)
                    </button>
                    <button type="button" class="history-button button-icon" aria-label="Detail booking">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>

            </article>


            {{-- Booking 3 --}}
            <article class="history-card overdue">

                <div class="item-info">
                    <img
                        class="item-image"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBeVzq4r2PrNVbvs5GvUJ46Ol6VaoPlXSA6I0EMlZ-mrHqnCUvaZHwcUi7eHkNxqHxpqo49CZkDC5o6ENOR05T4U6fM8uSY_Zs-oL3xdxc9PKI9Axb7uSGjqqvBodDWh3AVfGlUf4yj-Phz0-A2tsHPw10aLLPYeNWxPEC4BGtaSxbPDSfVAqDJf5NKKRdAKFl7KI133P3ecoemp8AQUBlmnVF-4PsPhmYkknFAEV9o"
                        alt="Hollyland Lark M1"
                    >

                    <div class="item-details">
                        <div class="item-tags">
                            <span class="booking-code">#BRW-004</span>
                            <span class="category">Audio &amp; Penyiaran</span>
                            <span class="status rejected">Telat • Denda Rp 5.000 / hari</span>
                        </div>

                        <h2>Hollyland Lark M1 Wireless Mic</h2>

                        <div class="item-meta danger-text">
                            <span>
                                <span class="material-symbols-outlined">alarm</span>
                                Batas: Kemarin, 25 Okt 17:00 WIB
                            </span>
                            <span>
                                <span class="material-symbols-outlined">warning</span>
                                Telat 1 Hari
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-actions">
                    <button type="button" class="history-button button-primary">
                        <span class="material-symbols-outlined">assignment_return</span>
                        Kembalikan Sekarang
                    </button>
                    <button type="button" class="history-button button-icon" aria-label="Detail booking">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>

            </article>


            {{-- Booking 4 --}}
            <article class="history-card">

                <div class="item-info">
                    <img
                        class="item-image"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAIacuSVi8XGFcARRPIPzFTTOszfzbj-Hqff1xSfTJKva_JYq0GZlYXYFyN8cElF6hqLgFPE8TDHDRTbTyZVOX0ob5fJBAf9r6v5YAIeTYkJqye2NvGarUmCo3DIU8BWGvgeNOWAF8lpS7wkJILIYGyvlDR8TWy-Tens3y69M3G2ajfjMRpQts2X0xixcUcb_1IAjilAjubY5WJ_gbHp8Ibv_tup6GYU8U1_pv7pwF4"
                        alt="Epson EB-X500 Projector"
                    >

                    <div class="item-details">
                        <div class="item-tags">
                            <span class="booking-code">#BRW-002</span>
                            <span class="category">Elektronik</span>
                            <span class="status approved">Selesai • Dikembalikan</span>
                        </div>

                        <h2>Epson EB-X500 Projector HDMI</h2>

                        <div class="item-meta">
                            <span>
                                <span class="material-symbols-outlined">calendar_today</span>
                                18 Okt – 20 Okt 2024
                            </span>
                            <span>
                                <span class="material-symbols-outlined">check_circle</span>
                                Tepat Waktu
                            </span>
                            <span>
                                <span class="material-symbols-outlined">star</span>
                                Rating: 5.0
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-actions">
                    <button type="button" class="history-button button-secondary">
                        Pinjam Lagi
                    </button>
                    <button type="button" class="history-button button-secondary">
                        <span class="material-symbols-outlined">receipt_long</span>
                        Bukti PDF
                    </button>
                </div>

            </article>


            {{-- Booking 5 --}}
            <article class="history-card">

                <div class="item-info">
                    <img
                        class="item-image"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZXRWHN-wHI8KGAZNkBMm1bfAQ8Tm5aqV8X8YwGOx3tXHbKKPTsyVv42uDGN0STmFe--Oay6r4zqPdQC64LRtpHMRgHHBlGHJo3Dm9Cp3usBQ_Bchtj2Vginle0-3FwEJf4LsK1QDjQlRbk9-lNExvGsjBwfSon0PPF38K3yNcow0R2A1ViiN-EKmWYJ8NZ4yBdWUuWXXjVjGtazCQw6mnxLB2Dc5SI61YEY-XTkoZ"
                        alt="MacBook Pro M2"
                    >

                    <div class="item-details">
                        <div class="item-tags">
                            <span class="booking-code">#BRW-001</span>
                            <span class="category">Lab Workstation</span>
                            <span class="status neutral">Ditolak</span>
                        </div>

                        <h2>MacBook Pro M2 14"</h2>

                        <div class="item-meta">
                            <span>
                                <span class="material-symbols-outlined">calendar_today</span>
                                10 Okt 2024
                            </span>
                            <span>
                                <span class="material-symbols-outlined">info</span>
                                Alasan: Jadwal Bentrok Maintenance Lab
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-actions">
                    <button type="button" class="history-button button-secondary">
                        Ajukan Ulang
                    </button>
                    <button type="button" class="history-button button-icon" aria-label="Detail booking">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>

            </article>

        </section>


        {{-- Pagination --}}
        <div class="history-pagination">

            <p>
                Menampilkan <strong>5</strong> dari <strong>34</strong> transaksi
            </p>

            <div class="pagination-buttons">
                <button type="button" aria-label="Halaman sebelumnya">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>

                <button type="button" class="current">1</button>
                <button type="button">2</button>
                <button type="button">3</button>
                <span>...</span>
                <button type="button">7</button>

                <button type="button" aria-label="Halaman selanjutnya">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>

        </div>

    </div>
</main>

@endsection
