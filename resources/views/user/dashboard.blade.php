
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
                <button type="button" id="catalog-tab-barang"
                    class="filter-btn active" data-filter="barang">
                    <span class="material-symbols-outlined">devices</span>
                    Barang
                </button>

                <button type="button" id="catalog-tab-ruangan"
                    class="filter-btn" data-filter="ruangan">
                    <span class="material-symbols-outlined">meeting_room</span>
                    Ruangan
                </button>
            </div>

            <span id="catalog-result-count" class="catalog-count">
                Menampilkan 6 aset
            </span>
        </section>

        {{-- Daftar aset --}}
        <section>
            <div id="catalog-grid" class="asset-grid">

                {{-- Sony Alpha --}}
                <article class="asset-card" data-asset-card data-type="barang" data-name="Sony Alpha A7 IV Kit">
                    <div class="asset-image">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCh23qNgLpWpkDOhf5jS_rpAIE-L0yj4RGQ8tRBHmBQIfcQlc-cdI6fy4_kW89wEOLjlGlDqzquarW5dl0pvYYX8SEmHhaRefuktYIFwbDY3E_62Ifb-XC_QVY-vEN5n0kwpHlL084G2eYqU_xOsXwJfyIqdJXsiWbm7JQVmblC5AzlKXlhoGgLMiGXPaRHIb8VNRYjs7isUoO4TPySYhCFrGO_0ugY028qmjPT1dCR" alt="Sony Alpha A7 IV Kit">
                        <span class="availability available">4 Unit tersedia</span>
                    </div>

                    <div class="asset-info">
                        <span class="asset-category">Barang · Multimedia</span>
                        <h2>Sony Alpha A7 IV Kit</h2>
                        <p>
                            <span class="material-symbols-outlined">location_on</span>
                            Lab Multimedia · Lt. 2
                        </p>
                    </div>

                    <button type="button" class="asset-action primary-action"
                        onclick="selectAsset('Sony Alpha A7 IV Kit', 'Lab Multimedia · Lt. 2', 'Barang')">
                        Pinjam
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </article>

                {{-- Epson Projector --}}
                <article class="asset-card" data-asset-card data-type="barang" data-name="Epson EB-X500 Projector">
                    <div class="asset-image">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuD6h63Xpu94UCoPMTVcL4xhGHUPzXxvL4yxoInLrp0lw-QcERRN3heEfnUx3gLWK3NdOd-qI3KPpRLJ7qNYH7VLglRubGY2Xksbfzlt64jTFCCH-WiL_g6iM13U_hPiF9yIZyi8JecKjjhUKbEchEKrTVGvsH9btJt4qK_i6vVMGYor4mijJJbl6LGX5hXS14En19YXN7QmE98OraJOxJejDM8c7yxX6Qwd27SbtSUc" alt="Epson EB-X500 Projector">
                        <span class="availability available">2 Unit tersedia</span>
                    </div>

                    <div class="asset-info">
                        <span class="asset-category">Barang · Elektronik</span>
                        <h2>Epson EB-X500 Projector</h2>
                        <p>
                            <span class="material-symbols-outlined">location_on</span>
                            Ruang Sarpras Gd. B
                        </p>
                    </div>

                    <button type="button" class="asset-action primary-action"
                        onclick="selectAsset('Epson EB-X500 Projector', 'Ruang Sarpras Gd. B', 'Barang')">
                        Pinjam
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </article>

                {{-- Auditorium --}}
                <article class="asset-card" data-asset-card data-type="ruangan" data-name="Auditorium Utama Gd. A">
                    <div class="asset-image">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDyTjodTR4F2eQmAk9yIPJutDJgdWbTmdzkKisoMH-yivA2aXkBNKSmBFw4HDAKszxL1GUEGT2mSoA8-9cQrMJribH5JVEm8LIG2PKpn0mDbxdTs7WWeLbnEbIWH7UYAziAeyJLQoAfMAg2TOuTsY-9CfES9eQqH7jqUA9aazcjl3-K7AngfScANz2bc9SOcfAi9wUlnsQ_cO2O3LHCK3KdFnmD68iWc21rT1sCC2GI" alt="Auditorium Utama">
                        <span class="availability limited">250 Kursi</span>
                    </div>

                    <div class="asset-info">
                        <span class="asset-category">Ruangan · Aula</span>
                        <h2>Auditorium Utama Gd. A</h2>
                        <p>
                            <span class="material-symbols-outlined">location_on</span>
                            Gedung Utama · Lt. 1
                        </p>
                    </div>

                    <button type="button" class="asset-action secondary-action"
                        onclick="selectAsset('Auditorium Utama Gd. A', 'Gedung Utama · Lt. 1', 'Ruangan')">
                        Booking
                        <span class="material-symbols-outlined">calendar_today</span>
                    </button>
                </article>

                {{-- Hollyland --}}
                <article class="asset-card" data-asset-card data-type="barang" data-name="Hollyland Lark M1 Wireless">
                    <div class="asset-image">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDbehwADZma0Hk4nzbaxoK2DJFRVVCLzJY2TpmuTAZSOI6jVl8WBgwJHbpShB-aLrLbxK-O1kyKLayHLHP6-bdZYncc3X5MKknKBxyXgnCVqK9GaD7QRFmFIDcssIgQhXNTafkBijdr0GiykWk104DBtVGxJ0u3CQzOxtym0PXDoXWDSKSYiUwM25CdXxyy1r8nha4PRqHYRAPlEVK1GjjUlIYDookzgUP_5iUmRC4v" alt="Hollyland Lark M1 Wireless">
                        <span class="availability available">6 Unit tersedia</span>
                    </div>

                    <div class="asset-info">
                        <span class="asset-category">Barang · Multimedia</span>
                        <h2>Hollyland Lark M1 Wireless</h2>
                        <p>
                            <span class="material-symbols-outlined">location_on</span>
                            Lab Penyiaran · Lt. 3
                        </p>
                    </div>

                    <button type="button" class="asset-action primary-action"
                        onclick="selectAsset('Hollyland Lark M1 Wireless', 'Lab Penyiaran · Lt. 3', 'Barang')">
                        Pinjam
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </article>

                {{-- Ruang Rapat --}}
                <article class="asset-card" data-asset-card data-type="ruangan" data-name="Ruang Rapat Eksekutif">
                    <div class="asset-image">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDcXQpFc_hZuif1kQBkzOzRd4VsY2nffgWum0yUjByAYlPjvqK4Rtmqh-YBkqOQ3KyRgWxxjGErzbzY_FydCMdiOG5YjmNO778yF7_rVXf6T-GjmzVcP6pr33ucTlrZmCO5_k32YreaYywDrebTj3Mobbf9wojU1cOwHlC03xUkGSjq5hFtOHWsWBvphckCwnoR34RCpI4OUgkONFcz3faQBoisU9icPxEC3fZqFhAN" alt="Ruang Rapat Eksekutif">
                        <span class="availability limited">16 Orang</span>
                    </div>

                    <div class="asset-info">
                        <span class="asset-category">Ruangan · Rapat</span>
                        <h2>Ruang Rapat Eksekutif</h2>
                        <p>
                            <span class="material-symbols-outlined">location_on</span>
                            Gd. Rektorat · Lt. 3
                        </p>
                    </div>

                    <button type="button" class="asset-action secondary-action"
                        onclick="selectAsset('Ruang Rapat Eksekutif', 'Gd. Rektorat · Lt. 3', 'Ruangan')">
                        Booking
                        <span class="material-symbols-outlined">calendar_today</span>
                    </button>
                </article>

                {{-- MacBook --}}
                <article class="asset-card" data-asset-card data-type="barang" data-name="MacBook Pro M2 14">
                    <div class="asset-image">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2i-WkkrZbTESCPqyeM01KCwIpqjahQFGrYQ5dHkaYZmpE0AJNyA7o3qowfHzdmubVx363HCuAdB95fplSPyz9_C6hoVqx1Jz_0hDZ8tFIywRX4A1T2NJNCzdAugZvYrAN2vvJdUPscCXYS_FuMF7oqGD-pqnxIXwIteP3d-De513ZyNMD2IYt-tJmZhCQhBS7p8BYZN7xZM2QqkuZcwmyX0bxyzHhLnrt8b6wszkk" alt="MacBook Pro M2 14 inch">
                        <span class="availability available">3 Unit tersedia</span>
                    </div>

                    <div class="asset-info">
                        <span class="asset-category">Barang · Elektronik</span>
                        <h2>MacBook Pro M2 14"</h2>
                        <p>
                            <span class="material-symbols-outlined">location_on</span>
                            Inkubator Bisnis · Lt. 2
                        </p>
                    </div>

                    <button type="button" class="asset-action primary-action"
                        onclick="selectAsset('MacBook Pro M2 14 inch', 'Inkubator Bisnis · Lt. 2', 'Barang')">
                        Pinjam
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </article>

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
