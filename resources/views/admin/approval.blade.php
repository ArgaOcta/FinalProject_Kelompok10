
@extends('layouts.admins.admin')

@section('title', 'Approval - BorrowHub')

@section('content')

<link rel="stylesheet" href="{{ asset('css/approval.css') }}">

<div class="approval-page">

    {{-- Header halaman --}}
    <div class="approval-header">
        <div>
            <span class="approval-eyebrow">MANAJEMEN SARANA</span>
            <h1>Persetujuan & Pengembalian</h1>
            <p>Verifikasi pengajuan peminjaman barang, reservasi ruangan, dan pengembalian aset kampus.</p>
        </div>

        <div class="approval-header-date">
            <span class="material-symbols-outlined">calendar_month</span>
            <span>Data Pengajuan</span>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="approval-stats">
        <div class="approval-stat-card">
            <div class="approval-stat-icon pending-icon">
                <span class="material-symbols-outlined">pending_actions</span>
            </div>
            <div>
                <span>Menunggu Persetujuan</span>
                <h2>5 <small>Pengajuan</small></h2>
            </div>
        </div>

        <div class="approval-stat-card">
            <div class="approval-stat-icon active-icon">
                <span class="material-symbols-outlined">inventory_2</span>
            </div>
            <div>
                <span>Aset Sedang Dipinjam</span>
                <h2>14 <small>Aset Aktif</small></h2>
            </div>
        </div>

        <div class="approval-stat-card">
            <div class="approval-stat-icon late-icon">
                <span class="material-symbols-outlined">warning</span>
            </div>
            <div>
                <span>Keterlambatan</span>
                <h2>2 <small>Denda Berjalan</small></h2>
            </div>
        </div>
    </div>

    {{-- Konten utama --}}
    <div class="approval-content">

        {{-- Daftar pengajuan --}}
        <section class="approval-list-panel">

            <div class="approval-panel-heading">
                <div>
                    <h2>Daftar Pengajuan</h2>
                    <p>Kelola dan periksa seluruh aktivitas peminjaman.</p>
                </div>

                <span class="approval-total">21 Pengajuan</span>
            </div>

            {{-- Filter --}}
            <div class="approval-filters">
                <button class="approval-filter active" data-filter="all">
                    Semua <span>21</span>
                </button>

                <button class="approval-filter" data-filter="barang">
                    Pinjam Barang <span>12</span>
                </button>

                <button class="approval-filter" data-filter="ruangan">
                    Booking Ruangan <span>7</span>
                </button>

                <button class="approval-filter" data-filter="pengembalian">
                    Pengembalian <span>2</span>
                </button>
            </div>

            {{-- Pencarian --}}
            <div class="approval-search">
                <span class="material-symbols-outlined">search</span>
                <input type="text" id="approval-search" placeholder="Cari nama, barang, atau nomor pengajuan...">
            </div>

            {{-- Daftar item --}}
            <div class="approval-request-list" id="approval-request-list">

                <button class="approval-request selected"
                    data-category="barang"
                    data-type="normal"
                    data-id="BRW-019"
                    data-title="Sony Alpha A7 IV Kit (2 Lens)"
                    data-borrower="Ahmad Fauzi"
                    data-nim="2108561011"
                    data-duration="2 Hari"
                    data-qty="1 Unit"
                    data-purpose="Dokumentasi kegiatan akademik dan praktikum fotografi."
                    data-serial="SN-SONY-A7IV-019"
                    data-location="Gudang Peralatan Multimedia"
                    data-initials="AF"
                    data-date="24 Okt – 26 Okt 2024"
                    data-status="Menunggu Approval"
                    data-image="https://lh3.googleusercontent.com/aida-public/AB6AXuB-3Pj07BLkqXnM9UFxUXje9AY66EADsk7UHrU5QZmn3H__sy00Mijom8xtr7Hh5kGJ9YnizRdG_-SocwWhl_mJ73tT3uiAFVi8q8IsaMVv2s8ohfjJXiDP7KP-WK81S0lfHXpe3bn-wtW4BqSdWP_Ur1zSl0bp23CowY8oBB0jgZbUOBCcNC2IeWRClk0jWMck1fG1ihiZwArlF-La0xN5vrE0-5s--WYM68z5q73O">

                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-3Pj07BLkqXnM9UFxUXje9AY66EADsk7UHrU5QZmn3H__sy00Mijom8xtr7Hh5kGJ9YnizRdG_-SocwWhl_mJ73tT3uiAFVi8q8IsaMVv2s8ohfjJXiDP7KP-WK81S0lfHXpe3bn-wtW4BqSdWP_Ur1zSl0bp23CowY8oBB0jgZbUOBCcNC2IeWRClk0jWMck1fG1ihiZwArlF-La0xN5vrE0-5s--WYM68z5q73O" alt="Sony Alpha A7 IV">

                    <div class="approval-request-info">
                        <div class="approval-request-top">
                            <span class="approval-ticket">#BRW-019</span>
                            <span class="approval-status status-pending">Menunggu</span>
                        </div>
                        <h3>Sony Alpha A7 IV Kit (2 Lens)</h3>
                        <p>Ahmad Fauzi · Teknik Informatika</p>
                        <div class="approval-request-meta">
                            <span><span class="material-symbols-outlined">calendar_today</span>24–26 Okt 2024</span>
                            <span><span class="material-symbols-outlined">inventory_2</span>1 Unit</span>
                        </div>
                    </div>
                </button>

                <button class="approval-request"
                    data-category="ruangan"
                    data-type="normal"
                    data-id="BRW-018"
                    data-title="Ruang Rapat Eksekutif Lt. 3"
                    data-borrower="Dr. Siti Nurhaliza"
                    data-nim="Dosen DKV / Kaprodi"
                    data-duration="3 Jam"
                    data-qty="Kapasitas 16 Orang"
                    data-purpose="Rapat koordinasi program studi dan evaluasi akademik."
                    data-serial="ROOM-EXEC-03"
                    data-location="Gedung Utama Lantai 3"
                    data-initials="SN"
                    data-date="26 Okt 2024 · 13:00–16:00 WIB"
                    data-status="Menunggu Approval"
                    data-image="https://lh3.googleusercontent.com/aida-public/AB6AXuCNtB2bzAU7ul4WcbAC0cNp31W4f2Jg8nKhONj1dquAK-PJ7PN9wNTVL-LPELThZxBrsuPQHDKqiNBgm2rumx6HyyyXnWGG5Bz-cFOiTzoJ9DXP45OWYKYpN8rRxM1ZybLOobisobzJu2Dyr3nODxHU6WRsdQcGWxMbIQeJPU-8dc_76FKSVqbH2u7BSRvVdbK7IdRbGeIji9Pgk5MtGUc7zgihq25HQ_i3JojONtbS">

                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCNtB2bzAU7ul4WcbAC0cNp31W4f2Jg8nKhONj1dquAK-PJ7PN9wNTVL-LPELThZxBrsuPQHDKqiNBgm2rumx6HyyyXnWGG5Bz-cFOiTzoJ9DXP45OWYKYpN8rRxM1ZybLOobisobzJu2Dyr3nODxHU6WRsdQcGWxMbIQeJPU-8dc_76FKSVqbH2u7BSRvVdbK7IdRbGeIji9Pgk5MtGUc7zgihq25HQ_i3JojONtbS" alt="Ruang Rapat">

                    <div class="approval-request-info">
                        <div class="approval-request-top">
                            <span class="approval-ticket">#BRW-018</span>
                            <span class="approval-status status-pending">Menunggu</span>
                        </div>
                        <h3>Ruang Rapat Eksekutif Lt. 3</h3>
                        <p>Dr. Siti Nurhaliza · Dosen DKV</p>
                        <div class="approval-request-meta">
                            <span><span class="material-symbols-outlined">schedule</span>13:00–16:00 WIB</span>
                            <span><span class="material-symbols-outlined">groups</span>16 Orang</span>
                        </div>
                    </div>
                </button>

                <button class="approval-request"
                    data-category="pengembalian"
                    data-type="overdue"
                    data-id="BRW-015"
                    data-title="Hollyland Lark M1 Wireless Mic"
                    data-borrower="Budi Pratama"
                    data-nim="BEM / Kemahasiswaan"
                    data-duration="Terlambat 2 Hari"
                    data-qty="1 Unit"
                    data-purpose="Digunakan untuk dokumentasi kegiatan organisasi mahasiswa."
                    data-serial="SN-HL-LARKM1-015"
                    data-location="Gudang Audio Visual"
                    data-initials="BP"
                    data-date="Jatuh tempo 25 Okt 2024 · 17:00 WIB"
                    data-status="Terlambat"
                    data-image="https://lh3.googleusercontent.com/aida-public/AB6AXuCSznHgRsmw-Ido0lbzaTCOOkN7Lrc-51i8tjcXnOGaxc7Xy2kBlEM7-6I1xabxHH6Fg_U2KEnyodHiX2pR5MPP8Ox56mF8Y_M-yx9ymohhzpUBUXvGIf5WDr4jeK721yOuN3a-rMrSs3ohGLxzB0iEZzooN0MB1lSu2IaQT379IIwecVGAr0uFereGlXfnq9KZ_XOz1_Z37kWwgr41ZZrpr76LODAk2UQ4QGDy7aOy">

                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCSznHgRsmw-Ido0lbzaTCOOkN7Lrc-51i8tjcXnOGaxc7Xy2kBlEM7-6I1xabxHH6Fg_U2KEnyodHiX2pR5MPP8Ox56mF8Y_M-yx9ymohhzpUBUXvGIf5WDr4jeK721yOuN3a-rMrSs3ohGLxzB0iEZzooN0MB1lSu2IaQT379IIwecVGAr0uFereGlXfnq9KZ_XOz1_Z37kWwgr41ZZrpr76LODAk2UQ4QGDy7aOy" alt="Hollyland Mic">

                    <div class="approval-request-info">
                        <div class="approval-request-top">
                            <span class="approval-ticket">#BRW-015</span>
                            <span class="approval-status status-late">Terlambat</span>
                        </div>
                        <h3>Hollyland Lark M1 Wireless Mic</h3>
                        <p>Budi Pratama · BEM</p>
                        <div class="approval-request-meta">
                            <span><span class="material-symbols-outlined">warning</span>2 Hari Terlambat</span>
                            <span><span class="material-symbols-outlined">payments</span>Rp10.000</span>
                        </div>
                    </div>
                </button>

                <button class="approval-request"
                    data-category="barang"
                    data-type="normal"
                    data-id="BRW-014"
                    data-title="MacBook Pro M2 Max 16&quot;"
                    data-borrower="Rian Hidayat"
                    data-nim="Lab Riset AI & Robotika"
                    data-duration="4 Hari"
                    data-qty="1 Unit"
                    data-purpose="Kebutuhan pengembangan dan pengujian proyek penelitian."
                    data-serial="SN-MBP-M2MAX-014"
                    data-location="Laboratorium Riset AI"
                    data-initials="RH"
                    data-date="23 Okt – 27 Okt 2024"
                    data-status="Sedang Dipinjam"
                    data-image="https://lh3.googleusercontent.com/aida-public/AB6AXuCDm9TMchcXKiEqQ48nWJga07gnju5HgGLJI0CpJto-DmKphW8UR4fkpNMEAlQjMfD4JLIawzmJU3_7kuei-xjNNf6ygxdtMg0mrrCdS8D7RY8oXfWK8QLSETnVjP0Ybdc2KqaFVwt4GaDa4ZebT8V1Z5NG2AemRv468gPuDr0hdLpBtwc2RnFBi-4mbMUFmElsR0nPLe8C1_R_FFJARp619QlPYdsxIDchERR_wVe0">

                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCDm9TMchcXKiEqQ48nWJga07gnju5HgGLJI0CpJto-DmKphW8UR4fkpNMEAlQjMfD4JLIawzmJU3_7kuei-xjNNf6ygxdtMg0mrrCdS8D7RY8oXfWK8QLSETnVjP0Ybdc2KqaFVwt4GaDa4ZebT8V1Z5NG2AemRv468gPuDr0hdLpBtwc2RnFBi-4mbMUFmElsR0nPLe8C1_R_FFJARp619QlPYdsxIDchERR_wVe0" alt="MacBook Pro">

                    <div class="approval-request-info">
                        <div class="approval-request-top">
                            <span class="approval-ticket">#BRW-014</span>
                            <span class="approval-status status-active">Dipinjam</span>
                        </div>
                        <h3>MacBook Pro M2 Max 16"</h3>
                        <p>Rian Hidayat · Lab Riset AI</p>
                        <div class="approval-request-meta">
                            <span><span class="material-symbols-outlined">calendar_today</span>23–27 Okt 2024</span>
                            <span><span class="material-symbols-outlined">inventory_2</span>1 Unit</span>
                        </div>
                    </div>
                </button>

                <button class="approval-request"
                    data-category="barang"
                    data-type="normal"
                    data-id="BRW-011"
                    data-title="Epson EB-X500 Projector HDMI"
                    data-borrower="Nadia Utami"
                    data-nim="Panitia Seminar Nasional D3"
                    data-duration="2 Hari"
                    data-qty="2 Unit"
                    data-purpose="Kebutuhan presentasi acara Seminar Nasional D3."
                    data-serial="SN-EPSON-X500-011"
                    data-location="Gudang Peralatan Presentasi"
                    data-initials="NU"
                    data-date="25 Okt – 26 Okt 2024"
                    data-status="Sedang Dipinjam"
                    data-image="https://lh3.googleusercontent.com/aida-public/AB6AXuAFLphsSF6FBlFFMj-rH6Lx7YtLmhf8v-eA9dmyDAqdJZkNtGoYIJ539a0x4fdHFo0PdBDhnLJUEydqTxNSyCvTfVnSnnEUVhFU5I3ptG8Z7GFzRqZ5J2Eo8IX42TMxGw-GcNK5jyoYN9ZXu3GX2L2KBf6MM9vANbcUN8szBTKo0z9OVxhzh7kqQzC3K2rYXyIWzgFZ9uN7zI7l9t5kaG0B0njaw86n-Gk9z-mA4Dvm">

                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFLphsSF6FBlFFMj-rH6Lx7YtLmhf8v-eA9dmyDAqdJZkNtGoYIJ539a0x4fdHFo0PdBDhnLJUEydqTxNSyCvTfVnSnnEUVhFU5I3ptG8Z7GFzRqZ5J2Eo8IX42TMxGw-GcNK5jyoYN9ZXu3GX2L2KBf6MM9vANbcUN8szBTKo0z9OVxhzh7kqQzC3K2rYXyIWzgFZ9uN7zI7l9t5kaG0B0njaw86n-Gk9z-mA4Dvm" alt="Epson Projector">

                    <div class="approval-request-info">
                        <div class="approval-request-top">
                            <span class="approval-ticket">#BRW-011</span>
                            <span class="approval-status status-active">Dipinjam</span>
                        </div>
                        <h3>Epson EB-X500 Projector HDMI</h3>
                        <p>Nadia Utami · Panitia Seminar</p>
                        <div class="approval-request-meta">
                            <span><span class="material-symbols-outlined">calendar_today</span>25–26 Okt 2024</span>
                            <span><span class="material-symbols-outlined">inventory_2</span>2 Unit</span>
                        </div>
                    </div>
                </button>

            </div>

            <div class="approval-empty" id="approval-empty">
                <span class="material-symbols-outlined">search_off</span>
                <p>Pengajuan tidak ditemukan.</p>
            </div>

        </section>

        {{-- Panel detail --}}
        <aside class="approval-detail-panel">

            <div class="approval-detail-heading">
                <div>
                    <span class="approval-eyebrow">INFORMASI PENGAJUAN</span>
                    <h2 id="detail-ticket-id">Rincian #BRW-019</h2>
                </div>

                <span class="approval-status status-pending" id="detail-status-pill">Menunggu</span>
            </div>

            {{-- Mode detail --}}
            <div class="approval-mode">
                <button type="button" id="btn-mode-normal" class="active" onclick="switchDetailView('normal')">
                    Detail Pengajuan
                </button>
                <button type="button" id="btn-mode-overdue" onclick="switchDetailView('overdue')">
                    Keterlambatan
                </button>
            </div>

            <div class="approval-detail-body">

                <div class="approval-asset-preview">
                    <img
                        id="detail-asset-img"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBZxDWb66NAKaVy3xpW1eTMFATJ2CSSWjr0SUbsvXaAgkog-HLcwHtPUYtdbhUFEmAKrO5v7z8ezQQdwD68SHBPGoA4bpPZNsIko01iSZoFmXkaH_el9-MxFc3BMRxyTNVZeNwafqIGF7_wvczJdUkFvOpuS__mLzs3gMGl8p9o8ol_IRmXgQ2MeFZtpvFRw4tqfMUHR4I0VH-JTJhr_6_hknIRRMn8Nrg2HMmHkK5s"
                        alt="Aset">
                </div>

                <div class="approval-asset-heading">
                    <div>
                        <span class="approval-eyebrow">ASET / FASILITAS</span>
                        <h3 id="detail-asset-title">Sony Alpha A7 IV Kit (2 Lens)</h3>
                    </div>
                </div>

                <div class="approval-detail-grid">
                    <div>
                        <span>Nomor Seri / Kode</span>
                        <strong id="detail-asset-sn">SN-SONY-A7IV-019</strong>
                    </div>
                    <div>
                        <span>Lokasi Aset</span>
                        <strong id="detail-asset-loc">Gudang Peralatan Multimedia</strong>
                    </div>
                </div>

                <div class="approval-detail-divider"></div>

                {{-- Peminjam --}}
                <div class="approval-section-title">
                    <span class="material-symbols-outlined">person</span>
                    Informasi Peminjam
                </div>

                <div class="approval-borrower">
                    <div class="approval-avatar" id="detail-borrower-initials">AF</div>
                    <div>
                        <strong id="detail-borrower-name">Ahmad Fauzi</strong>
                        <span id="detail-borrower-nim">2108561011</span>
                    </div>
                </div>

                {{-- Detail peminjaman --}}
                <div class="approval-detail-grid">
                    <div>
                        <span>Durasi</span>
                        <strong id="detail-duration">2 Hari</strong>
                    </div>
                    <div>
                        <span>Jumlah</span>
                        <strong id="detail-qty">1 Unit</strong>
                    </div>
                </div>

                <div class="approval-purpose">
                    <span>Tujuan Penggunaan</span>
                    <p id="detail-purpose">Dokumentasi kegiatan akademik dan praktikum fotografi.</p>
                </div>

                <div class="approval-detail-date">
                    <span class="material-symbols-outlined">calendar_month</span>
                    <span id="detail-timestamp">24 Okt – 26 Okt 2024</span>
                </div>

                {{-- Informasi denda --}}
                <div class="approval-fee-box" id="detail-fee-box">
                    <div class="approval-fee-heading">
                        <span class="material-symbols-outlined">payments</span>
                        <strong>Informasi Denda</strong>
                    </div>
                    <div class="approval-fee-content">
                        <span id="fee-desc">Denda keterlambatan pengembalian</span>
                        <strong id="fee-badge">Rp10.000</strong>
                    </div>
                </div>

                {{-- Checklist kondisi --}}
                <div class="approval-condition">
                    <div class="approval-section-title">
                        <span class="material-symbols-outlined">fact_check</span>
                        Verifikasi Kondisi
                    </div>

                    <label>
                        <input type="checkbox" id="chk-condition">
                        <span>Kondisi aset sesuai dan layak digunakan.</span>
                    </label>

                    <label>
                        <input type="checkbox" id="chk-identity">
                        <span>Identitas peminjam telah diverifikasi.</span>
                    </label>

                    <label>
                        <input type="checkbox" id="chk-document">
                        <span>Dokumen persyaratan telah diperiksa.</span>
                    </label>
                </div>

                {{-- Tombol aksi normal --}}
                <div class="approval-actions" id="actions-normal">
                    <button type="button" class="approval-btn approval-btn-primary" onclick="handleApproval('approve')">
                        <span class="material-symbols-outlined">check_circle</span>
                        Setujui Pengajuan
                    </button>

                    <div class="approval-actions-secondary">
                        <button type="button" class="approval-btn approval-btn-outline" onclick="handleApproval('revision')">
                            Minta Revisi
                        </button>
                        <button type="button" class="approval-btn approval-btn-danger" onclick="handleApproval('reject')">
                            Tolak
                        </button>
                    </div>
                </div>

                {{-- Tombol aksi keterlambatan --}}
                <div class="approval-actions" id="actions-overdue">
                    <button type="button" class="approval-btn approval-btn-primary" onclick="handleApproval('return')">
                        <span class="material-symbols-outlined">assignment_turned_in</span>
                        Konfirmasi Pengembalian
                    </button>

                    <button type="button" class="approval-btn approval-btn-outline" onclick="handleApproval('reminder')">
                        Kirim Pengingat
                    </button>
                </div>

            </div>
        </aside>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/approval.js') }}"></script>
@endpush
