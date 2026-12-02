
@extends('layouts.app')

@section('title', 'Riwayat Peminjaman - BorrowHub')

@section('content')

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="#">
            <span class="brand-mark">
                <span class="material-symbols-outlined">school</span>
            </span>
            <span>Borrow<span class="brand-accent">Hub</span></span>
        </a>

        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="#" data-path="katalog">Katalog</a>
            <a href="#" data-path="riwayat" class="active">Riwayat</a>
            <a href="#" data-path="reservasi">Reservasi</a>
        </nav>

        <div class="account-area">
            <button class="icon-button" aria-label="Notifikasi">
                <span class="material-symbols-outlined">notifications</span>
                <i></i>
            </button>

            <button class="profile">
                <span class="avatar">
                    <span class="material-symbols-outlined">person</span>
                </span>
                <span class="profile-copy">
                    <strong>Civitas ID</strong>
                    <small>Aktif</small>
                </span>
                <span class="material-symbols-outlined">expand_more</span>
            </button>
        </div>
    </div>
</header>

<main class="page-shell">

    {{-- Judul halaman --}}
    <section class="page-heading">
        <div>
            <div class="eyebrow">
                <span></span> Portal Civitas Kampus
                <b>/</b>
                <strong>Riwayat &amp; Status</strong>
            </div>

            <h1>Riwayat Peminjaman &amp; Reservasi</h1>

            <p>
                Pantau status verifikasi, masa tenggat pengembalian inventaris lab,
                dan tiket digital akses fasilitas kampus Anda secara real-time.
            </p>
        </div>

        <button class="button button-outline">
            <span class="material-symbols-outlined">picture_as_pdf</span>
            Unduh Bukti Bebas Sarpras
        </button>
    </section>

    {{-- Ringkasan aktivitas --}}
    <section class="stats-grid" aria-label="Ringkasan aktivitas">

        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-icon blue">
                    <span class="material-symbols-outlined">devices_other</span>
                </span>
                <span class="status-pill success">Aktif Digunakan</span>
            </div>
            <strong>2 Aset</strong>
            <small>Sedang Berjalan</small>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-icon orange">
                    <span class="material-symbols-outlined">pending_actions</span>
                </span>
                <span class="status-pill waiting">Review Sarpras</span>
            </div>
            <strong>1 Pengajuan</strong>
            <small>Menunggu Verifikasi</small>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-icon neutral">
                    <span class="material-symbols-outlined">inventory</span>
                </span>
                <span class="status-pill neutral-pill">✓ Tertib</span>
            </div>
            <strong>18 Aset</strong>
            <small>Selesai Dikembalikan</small>
        </article>

        <article class="stat-card due-card">
            <div class="stat-top">
                <span class="stat-icon danger">
                    <span class="material-symbols-outlined">alarm</span>
                </span>
                <span class="status-pill danger-pill">Pukul 17:00</span>
            </div>
            <strong>1 Item</strong>
            <small>Jatuh Tempo Hari Ini</small>
        </article>

    </section>

    {{-- Filter dan pencarian --}}
    <section class="filter-panel">
        <div class="filter-top">

            <label class="search-box">
                <span class="material-symbols-outlined">search</span>
                <input
                    id="searchInput"
                    type="search"
                    placeholder="Cari transaksi, kode booking, nama alat..."
                >
            </label>

            <div class="tabs" role="group" aria-label="Filter status">
                <button class="tab active" data-filter="all">Semua (21)</button>
                <button class="tab" data-filter="ongoing">Berlangsung (2)</button>
                <button class="tab" data-filter="pending">Menunggu (1)</button>
                <button class="tab" data-filter="completed">Selesai (17)</button>
                <button class="tab" data-filter="cancelled">Dibatalkan (1)</button>
            </div>

        </div>

        <div class="filter-bottom">
            <div class="filter-chips">

                <button class="chip">
                    <span class="material-symbols-outlined">calendar_month</span>
                    Rentang: Bulan Ini (Oktober 2024)
                    <span class="material-symbols-outlined">expand_more</span>
                </button>

                <button class="chip">
                    <span class="material-symbols-outlined">category</span>
                    Tipe: Semua (Barang &amp; Ruang)
                    <span class="material-symbols-outlined">expand_more</span>
                </button>

                <button class="chip">
                    <span class="material-symbols-outlined">swap_vert</span>
                    Sort: Terbaru Diajukan
                    <span class="material-symbols-outlined">expand_more</span>
                </button>

            </div>

            <small>
                Menampilkan <strong id="visibleCount">4 dari 21</strong> aktivitas
            </small>
        </div>
    </section>

    <div class="content-grid">

        {{-- Daftar aktivitas peminjaman --}}
        <section class="activity-list" aria-label="Daftar aktivitas">

            {{-- Aktivitas 1: Sedang dipinjam --}}
            <article class="activity-card" data-status="ongoing">

                <div class="item-image">
                    <img
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAeOAOB9GokkNyH46vzkM5lxz-VaSrihbhrzoqW2rJXrHHzEXwnY5N3eueBsMpiZJqKyLjw0xKeyU7lLa6Ut7kLpRYMzC3L9fyN8qrWikDQovsLKfQ_uZSalh4h_58uFYYN1vUS24QZpaphSe-jSURDjGHcT_o6wy7Sy1Vc4WEC9o4JixBXA7KO2fep8iz6hLAWpytyO0bMw4YA_MdIk6kYe1GvS10mc9ncgNAUg8oE"
                        alt="Kamera Sony Alpha A7 IV"
                    >
                    <span class="image-label success">SEDANG DIPINJAM</span>
                </div>

                <div class="item-content">
                    <div class="item-meta">
                        <span class="booking-code">#BH-8921</span>
                        <span>Multimedia &amp; Desain</span>
                        <strong class="meta-status primary-text">
                            <span class="material-symbols-outlined">schedule</span>
                            Sisa 28 Jam
                        </strong>
                    </div>

                    <h2>Sony Alpha A7 IV Kit (2 Lensa + Tripod)</h2>

                    <div class="details">
                        <span>
                            <i class="material-symbols-outlined">location_on</i>
                            Lab Multimedia Lt. 2 (Gd. D)
                        </span>
                        <span>
                            <i class="material-symbols-outlined">person_check</i>
                            PIC: Pak Budi (Sarpras)
                        </span>
                        <span class="wide">
                            <i class="material-symbols-outlined">date_range</i>
                            24 Okt 2024 — <b>26 Okt 2024 (17:00 WIB)</b>
                        </span>
                    </div>

                    <div class="item-actions">
                        <div>
                            <button class="button button-primary">Ajukan Pengembalian</button>
                            <button class="button button-soft">Perpanjang</button>
                        </div>

                        <button class="text-button">
                            <span class="material-symbols-outlined">qr_code_2</span>
                            Lihat Tiket QR
                        </button>
                    </div>
                </div>
            </article>

            {{-- Aktivitas 2: Reservasi sedang berlangsung --}}
            <article class="activity-card" data-status="ongoing">

                <div class="item-image">
                    <img
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuC-Tb1_sQ6W0vLf5ZMq6SKnTdCjvyKNFCLj-9zKk_vzFz3pe3hehARKjj-NYcHtL7wXTYRFxJMY7pzJn8d2j5oeZ2yhs6xxzVlmJwr0Y6wbVpV5LQ12tExH9B70kBUKZ8Vdvurj_MrDlmo8hnaBWuxDRxSjtaLkyFFcQ2gMAHdX2ScDgOU1h-DkO0X7csUdLddvf38g5huatVRjcULew0vqw00daPtShri60GULS8S6"
                        alt="Ruang rapat kampus"
                    >
                    <span class="image-label success">SIAP DIGUNAKAN</span>
                </div>

                <div class="item-content">
                    <div class="item-meta">
                        <span class="booking-code">#BH-8904</span>
                        <span>Ruangan &amp; Aula</span>
                        <strong class="meta-status green-text">
                            <span class="material-symbols-outlined">lock_open</span>
                            Smart Door Aktif
                        </strong>
                    </div>

                    <h2>Ruang Rapat Eksekutif (Kapasitas 16 Orang)</h2>

                    <div class="details">
                        <span>
                            <i class="material-symbols-outlined">apartment</i>
                            Gd. Rektorat Lt. 3 Sayap Timur
                        </span>
                        <span>
                            <i class="material-symbols-outlined">groups</i>
                            Tujuan: Rapat BEM Universitas
                        </span>
                        <span class="wide">
                            <i class="material-symbols-outlined">schedule</i>
                            Hari Ini, 25 Okt 2024 •
                            <b>13:00 - 16:00 WIB (3 Jam)</b>
                        </span>
                    </div>

                    <div class="item-actions">
                        <div>
                            <button class="button button-primary green-button">
                                <span class="material-symbols-outlined">key</span>
                                Buka Pintu Digital (NFC/PIN)
                            </button>
                            <button class="button button-soft">Detail Fasilitas</button>
                        </div>

                        <small class="pin-code">● Kode PIN: <b>942-018</b></small>
                    </div>
                </div>
            </article>

            {{-- Aktivitas 3: Menunggu verifikasi --}}
            <article class="activity-card" data-status="pending">

                <div class="item-image">
                    <img
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB35zqtdBnWSMyOY2NS4Hhe2UwedDSfZ37wzWUFHKkuoQoT_d1TN9AWO0rZQ_kzRBUed7Tqo2YCFbQPGqXso7Kg2yVuPg8AP8CyI7YGsHEj91_YlNRWQBd8s8_ptNeJ8crXdfn0f2y9ut-CJ2p0wkcJcPwUAhZCOvR0ko_ub-rqtG82BD4sg_RP-0pEV4oRJaLeanapkipZ2QGMFDNsF3iz_7eNSa740vdaLQnl5qD7"
                        alt="Auditorium kampus"
                    >
                    <span class="image-label waiting">MENUNGGU REVIEW</span>
                </div>

                <div class="item-content">
                    <div class="item-meta">
                        <span class="booking-code">#BH-9012</span>
                        <span>Ruangan Kapasitas Besar</span>
                        <strong class="meta-status orange-text">
                            <span class="material-symbols-outlined">hourglass_top</span>
                            Dekanat Review
                        </strong>
                    </div>

                    <h2>Auditorium Utama Gd. Kuliah Bersama</h2>

                    <div class="details vertical">
                        <span>
                            <i class="material-symbols-outlined">event</i>
                            Rencana: 30 Okt 2024 • 08:00 - 17:00 WIB (Seminar Nasional)
                        </span>
                        <span>
                            <i class="material-symbols-outlined">description</i>
                            Surat Izin Dekan &amp; Rundown Acara terlampir
                        </span>
                    </div>

                    <div class="progress-box">
                        <div>
                            <span>Tahap Verifikasi Dokumen Kegiatan</span>
                            <b>75% (3/4 Tahap)</b>
                        </div>
                        <div class="progress-track">
                            <span></span>
                        </div>
                    </div>

                    <div class="item-actions">
                        <div>
                            <button class="button button-soft">Lihat Berkas Lampiran</button>
                            <button class="button button-danger">Batalkan Pengajuan</button>
                        </div>
                        <small>Estimasi verifikasi: 24 Jam kerja</small>
                    </div>
                </div>
            </article>

            {{-- Aktivitas 4: Selesai --}}
            <article class="activity-card completed-card" data-status="completed">

                <div class="item-image">
                    <img
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8zAhilRTzgNJe4bJRPR6Po02B93mSKldZkQOqHsHICFAcAcRJzEYZt0Bn9flYAsZljXH7w-J0KFeWQRlAtNPnJT-h3sByj1sVDjWlWCfV7quoW6SnSO035kgZl4rRgaS_KEjo6OPdJMeHg76HgV-I6PyHAKqWf5S6vPS2JI5h00Ce8boouaOoRvVhaVhI-liC5glQ76NB-epaz1qWvkGG7wLmAm2r-g5KzDmo2K89"
                        alt="Proyektor Epson"
                    >
                    <span class="image-label neutral-label">SELESAI &amp; TERTIB</span>
                </div>

                <div class="item-content">
                    <div class="item-meta">
                        <span class="booking-code">#BH-8740</span>
                        <span>Audio Visual</span>
                        <strong class="meta-status green-text">
                            <span class="material-symbols-outlined">verified</span>
                            Bebas Denda
                        </strong>
                    </div>

                    <h2>Epson EB-X500 Projector HDMI (3.600 Lumens)</h2>

                    <div class="details vertical">
                        <span>
                            <i class="material-symbols-outlined">check_circle</i>
                            Dikembalikan pada
                            <b>20 Okt 2024, 16:15 WIB</b> (Tepat Waktu)
                        </span>
                        <span>
                            <i class="material-symbols-outlined">inventory_2</i>
                            Petugas Sarpras: Mas Rian • Kondisi: Sangat Baik &amp; Berfungsi Normal
                        </span>
                    </div>

                    <div class="item-actions">
                        <div>
                            <button class="button button-soft">Pinjam Lagi</button>
                            <button class="text-button">Unduh Bukti Pengembalian</button>
                        </div>
                        <small>★ Rating Anda: 5.0</small>
                    </div>
                </div>
            </article>

            {{-- Pagination --}}
            <div class="pagination">
                <button class="button button-soft" disabled>Sebelumnya</button>

                <div>
                    <button class="page-number active">1</button>
                    <button class="page-number">2</button>
                    <button class="page-number">3</button>
                    <span>...</span>
                    <button class="page-number">5</button>
                </div>

                <button class="button button-soft">Selanjutnya</button>
            </div>

        </section>

        {{-- Sidebar tiket digital --}}
        <aside class="sidebar">

            <section class="ticket-card">
                <div class="ticket-heading">
                    <span class="ticket-icon material-symbols-outlined">badge</span>

                    <div>
                        <h3>Tiket Digital Aktif</h3>
                        <small>Verifikasi Pengembalian Lab</small>
                    </div>

                    <span class="valid-pill">● VALID</span>
                </div>

                <div class="ticket-info">
                    <div>
                        <small>ID Referensi Sarpras</small>
                        <b>#BH-8921</b>
                    </div>

                    <strong>Sony Alpha A7 IV Kit + 2 Prime Lens</strong>

                    <small>
                        <span class="material-symbols-outlined">schedule</span>
                        Deadline: <b>26 Okt 2024, 17:00 WIB</b>
                    </small>
                </div>

                <div class="qr-placeholder" aria-label="Ilustrasi kode QR">
                    <div class="qr-grid">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <b>BH</b>
                </div>

                <p class="ticket-hint">
                    Tunjukkan tiket ini kepada petugas Sarpras saat proses verifikasi pengembalian.
                </p>

                <button class="button button-primary full-button">
                    Perbesar Tiket QR
                </button>
            </section>

            {{-- Bantuan --}}
            <section class="help-card">
                <span class="material-symbols-outlined">support_agent</span>

                <h3>Butuh Bantuan?</h3>

                <p>
                    Hubungi petugas Sarpras jika mengalami kendala pada proses
                    peminjaman atau reservasi fasilitas.
                </p>

                <a href="#">
                    Baca Pedoman Tata Tertib Sarpras
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </section>

        </aside>
    </div>
</main>

{{-- Footer --}}
<footer class="footer">
    <div>
        <strong>Borrow<span class="brand-accent">Hub</span></strong>
        <span>Campus Resource Management System</span>
    </div>
    <p>© 2024 BorrowHub. All rights reserved.</p>
</footer>

@endsection
