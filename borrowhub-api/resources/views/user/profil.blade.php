
@extends('layouts.users.user')

@section('title', 'Profil Saya - BorrowHub')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profil.css') }}">
@endpush

@section('content')
<main class="profile-page">
    <div class="profile-container">

        <div class="profile-heading">
            <div>
                <span class="profile-eyebrow">AKUN SAYA</span>
                <h1>Profil Saya</h1>
                <p>Informasi akun yang terdaftar di BorrowHub.</p>
            </div>
        </div>

        <section class="profile-card">
            <div class="profile-banner">
                <div class="profile-avatar-large">
                    <span class="material-symbols-outlined">person</span>
                </div>

                <div class="profile-identity">
                    <h2 id="profile-name">Memuat profil...</h2>
                    <span id="profile-role" class="profile-role">Pengguna</span>
                </div>
            </div>

            <div class="profile-details">
                <div class="profile-section-heading">
                    <h3>Informasi Pribadi</h3>
                    <p>Informasi akun yang digunakan untuk layanan peminjaman.</p>
                </div>

                <div class="profile-info-grid">
                    <div class="profile-info-item">
                        <span class="material-symbols-outlined">badge</span>
                        <div>
                            <small>Nama Lengkap</small>
                            <strong id="profile-detail-name">-</strong>
                        </div>
                    </div>

                    <div class="profile-info-item">
                        <span class="material-symbols-outlined">school</span>
                        <div>
                            <small>NIM</small>
                            <strong id="profile-nim">-</strong>
                        </div>
                    </div>

                    <div class="profile-info-item">
                        <span class="material-symbols-outlined">mail</span>
                        <div>
                            <small>Email</small>
                            <strong id="profile-email">-</strong>
                        </div>
                    </div>

                    <div class="profile-info-item">
                        <span class="material-symbols-outlined">call</span>
                        <div>
                            <small>Nomor Telepon</small>
                            <strong id="profile-phone">-</strong>
                        </div>
                    </div>

                    <div class="profile-info-item">
                        <span class="material-symbols-outlined">verified_user</span>
                        <div>
                            <small>Jenis Akun</small>
                            <strong id="profile-account-type">-</strong>
                        </div>
                    </div>
                </div>

                <div id="profile-error" class="profile-error" hidden>
                    Gagal memuat informasi profil. Silakan coba muat ulang halaman.
                </div>
            </div>
        </section>

        <a href="{{ route('user.dashboard') }}" class="profile-back-link">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali ke Katalog
        </a>

    </div>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/profil.js') }}"></script>
@endpush
