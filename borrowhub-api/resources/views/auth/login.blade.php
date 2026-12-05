
@extends('layouts.auth')

@section('title', 'Masuk dan Daftar - BorrowHub')

@section('content')

<main class="w-full max-w-7xl mx-auto px-5 md:px-12 flex items-center justify-center min-h-screen">

    <div class="flex flex-col w-full py-8 md:py-12 items-center justify-center">

        <div class="w-full max-w-6xl bg-surface-container-lowest rounded-lg shadow-xl shadow-primary/5 overflow-hidden flex flex-col lg:flex-row transition-all duration-300">

            {{-- BAGIAN KIRI: BRAND --}}
            <div class="lg:w-1/2 relative p-10 md:p-14 lg:p-16 bg-gradient-to-br from-surface-container-low via-surface to-primary-fixed/20 flex flex-col items-center justify-center text-center overflow-hidden">

                <div class="absolute -right-20 -top-20 w-72 h-72 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -left-16 -bottom-16 w-72 h-72 bg-secondary-fixed/30 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col items-center justify-center max-w-sm">

                    <div class="w-36 h-36 md:w-44 md:h-44 rounded-2xl bg-surface-container-lowest p-6 shadow-xl shadow-primary/5 flex items-center justify-center mb-8 border border-outline-variant/30">
                        <img
                            alt="BorrowHub Logo"
                            class="w-full h-full object-contain"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFeVIeSQ_8FYiFdc6qeLaofHsbObxCP_N4rKoZNIe14fVJeZjEJ5QMdjRzp1u5c1WXqhi85L2-6NGHLQnAmaLukSWKDJy2u2f0DXEf6AAQon-Lagy5CLKMMXQw_mDoICZiwQfOFx5F61GSk7p630T9u6d5ljxXXY5y5Yn5PsJjgo-NabFfT9Ppz0W8HXt7cuS6AjuRSA7JzC00hxBN5aHzoIxVibF8iVLe4bgz-vaee7UFY3O_ChuU0w"
                        >
                    </div>

                    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight leading-tight mb-2">
                        BorrowHub
                    </h1>

                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm tracking-wide mb-8">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                        Resource Management
                    </span>

                    <div class="flex items-center justify-center gap-6 text-on-surface-variant opacity-75">

                        <div class="flex flex-col items-center gap-1.5">
                            <div class="w-12 h-12 rounded-xl bg-surface-container-lowest/80 shadow-sm flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[24px]">inventory_2</span>
                            </div>
                            <span class="font-label-sm text-label-sm">Inventaris</span>
                        </div>

                        <div class="w-6 h-px bg-outline-variant/50"></div>

                        <div class="flex flex-col items-center gap-1.5">
                            <div class="w-12 h-12 rounded-xl bg-surface-container-lowest/80 shadow-sm flex items-center justify-center text-secondary">
                                <span class="material-symbols-outlined text-[24px]">meeting_room</span>
                            </div>
                            <span class="font-label-sm text-label-sm">Ruangan</span>
                        </div>

                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN: AUTENTIKASI --}}
            <div class="lg:w-1/2 p-8 sm:p-12 md:p-14 lg:p-16 bg-surface-container-lowest flex flex-col justify-center">

                {{-- TAB LOGIN DAN REGISTER --}}
                <div class="w-full max-w-xs mx-auto bg-surface-container-low p-1 rounded-full flex relative mb-8">

                    <button
                        class="w-1/2 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 text-center flex items-center justify-center gap-2 bg-surface-container-lowest text-on-surface shadow-sm"
                        id="tab-login"
                        onclick="switchAuthMode('login')"
                        type="button"
                    >
                        Masuk
                    </button>

                    <button
                        class="w-1/2 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 text-center flex items-center justify-center gap-2 text-on-surface-variant hover:text-on-surface"
                        id="tab-register"
                        onclick="switchAuthMode('register')"
                        type="button"
                    >
                        Daftar
                    </button>

                </div>

                {{-- AREA PESAN API --}}
                <div id="auth-message" class="hidden mb-5 p-3 rounded-xl text-sm" role="alert"></div>

                {{-- FORM LOGIN --}}
                <div class="flex flex-col gap-6" id="view-login">

                    <div class="text-center mb-1">
                        <h2 class="font-headline-md text-headline-md text-on-surface font-semibold tracking-tight">
                            Selamat Datang
                        </h2>
                    </div>

                    {{-- LOGIN SSO --}}
                    <button
                        class="w-full py-3 px-4 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex items-center justify-center gap-2.5 text-on-surface shadow-sm active:scale-[0.99]"
                        type="button"
                    >
                        <span class="material-symbols-outlined text-primary text-[20px]">school</span>
                        <span class="font-label-md text-label-md">Masuk dengan SSO Kampus</span>
                    </button>

                    {{-- PEMBATAS --}}
                    <div class="relative flex items-center justify-center my-0.5">
                        <div class="w-full h-px bg-surface-container-highest"></div>
                        <span class="absolute bg-surface-container-lowest px-3 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
                            atau
                        </span>
                    </div>

                    <form class="flex flex-col gap-4" id="login-form">

                        {{-- EMAIL / NIM --}}
                        <div class="flex flex-col gap-1.5">

                            <label class="font-label-sm text-label-sm text-on-surface" for="login-email">
                                Email Kampus / NIM
                            </label>

                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px] pointer-events-none">
                                    badge
                                </span>

                                <input
                                    class="w-full pl-11 pr-4 py-3 bg-surface-container-low/60 rounded-xl text-on-surface placeholder:text-on-surface-variant/50 font-body-md text-body-md outline-none focus:bg-surface-container-low transition-colors"
                                    id="login-email"
                                    name="identifier"
                                    placeholder="Masukkan email atau NIM"
                                    type="text"
                                    autocomplete="username"
                                    required
                                >
                            </div>
                        </div>

                        {{-- PASSWORD --}}
                        <div class="flex flex-col gap-1.5">

                            <label class="font-label-sm text-label-sm text-on-surface" for="login-password">
                                Kata Sandi
                            </label>

                            <div class="relative flex items-center">

                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px] pointer-events-none">
                                    lock
                                </span>

                                <input
                                    class="w-full pl-11 pr-11 py-3 bg-surface-container-low/60 rounded-xl text-on-surface placeholder:text-on-surface-variant/50 font-body-md text-body-md outline-none focus:bg-surface-container-low transition-colors"
                                    id="login-password"
                                    name="password"
                                    placeholder="Masukkan kata sandi"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    class="absolute right-3.5 text-on-surface-variant hover:text-on-surface flex items-center justify-center"
                                    onclick="togglePasswordVisibility('login-password', this)"
                                    type="button"
                                >
                                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                                </button>

                            </div>
                        </div>

                        {{-- INGAT SAYA --}}
                        <div class="flex items-center justify-between pt-1">

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    checked
                                    class="w-4 h-4 rounded text-primary accent-primary focus:ring-0"
                                    type="checkbox"
                                    id="remember-me"
                                >

                                <span class="font-body-sm text-body-sm text-on-surface-variant">
                                    Ingat saya
                                </span>
                            </label>

                            <a class="font-label-sm text-label-sm text-primary hover:underline" href="#">
                                Lupa Kata Sandi?
                            </a>

                        </div>

                        {{-- TOMBOL LOGIN --}}
                        <button
                            class="w-full mt-2 py-3.5 px-6 rounded-xl bg-primary text-on-primary font-label-md text-label-md shadow-md shadow-primary/20 hover:bg-primary-container transition-all flex items-center justify-center gap-2 active:scale-[0.98]"
                            type="submit"
                            id="login-button"
                        >
                            <span>Masuk</span>
                        </button>

                    </form>

                    <div class="text-center font-body-sm text-body-sm text-on-surface-variant mt-1">
                        Belum punya akun?

                        <button
                            class="text-primary font-label-md text-label-md hover:underline ml-1"
                            onclick="switchAuthMode('register')"
                            type="button"
                        >
                            Daftar
                        </button>
                    </div>

                </div>

                {{-- FORM REGISTER --}}
                <div class="hidden flex-col gap-6" id="view-register">

                    <div class="text-center mb-1">
                        <h2 class="font-headline-md text-headline-md text-on-surface font-semibold tracking-tight">
                            Daftar Akun
                        </h2>
                    </div>

                    <form class="flex flex-col gap-4" id="register-form">

                        {{-- NAMA LENGKAP --}}
                        <div class="flex flex-col gap-1.5">

                            <label class="font-label-sm text-label-sm text-on-surface" for="reg-name">
                                Nama Lengkap
                            </label>

                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px] pointer-events-none">
                                    person
                                </span>

                                <input
                                    class="w-full pl-11 pr-4 py-3 bg-surface-container-low/60 rounded-xl text-on-surface placeholder:text-on-surface-variant/50 font-body-md text-body-md outline-none focus:bg-surface-container-low transition-colors"
                                    id="reg-name"
                                    name="name"
                                    placeholder="Nama lengkap Anda"
                                    type="text"
                                    autocomplete="name"
                                    required
                                >
                            </div>
                        </div>

                        {{-- NIM --}}
                        <div class="flex flex-col gap-1.5">

                            <label class="font-label-sm text-label-sm text-on-surface" for="reg-nim">
                                Nomor Induk Mahasiswa (NIM)
                            </label>

                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px] pointer-events-none">
                                    badge
                                </span>

                                <input
                                    class="w-full pl-11 pr-4 py-3 bg-surface-container-low/60 rounded-xl text-on-surface placeholder:text-on-surface-variant/50 font-body-md text-body-md outline-none focus:bg-surface-container-low transition-colors"
                                    id="reg-nim"
                                    name="nim"
                                    placeholder="Masukkan NIM"
                                    type="text"
                                    autocomplete="off"
                                    required
                                >
                            </div>
                        </div>

                        {{-- EMAIL --}}
                        <div class="flex flex-col gap-1.5">

                            <label class="font-label-sm text-label-sm text-on-surface" for="reg-email">
                                Email Kampus
                            </label>

                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px] pointer-events-none">
                                    mail
                                </span>

                                <input
                                    class="w-full pl-11 pr-4 py-3 bg-surface-container-low/60 rounded-xl text-on-surface placeholder:text-on-surface-variant/50 font-body-md text-body-md outline-none focus:bg-surface-container-low transition-colors"
                                    id="reg-email"
                                    name="email"
                                    placeholder="email@kampus.ac.id"
                                    type="email"
                                    autocomplete="email"
                                    required
                                >
                            </div>
                        </div>

                        {{-- NOMOR WHATSAPP --}}
                        <div class="flex flex-col gap-1.5">

                            <label class="font-label-sm text-label-sm text-on-surface" for="reg-phone">
                                No. WhatsApp
                            </label>

                            <div class="relative flex items-center">

                                <span class="absolute left-3.5 px-1.5 py-0.5 rounded bg-surface-container font-label-sm text-label-sm text-on-surface">
                                    +62
                                </span>

                                <input
                                    class="w-full pl-14 pr-4 py-3 bg-surface-container-low/60 rounded-xl text-on-surface placeholder:text-on-surface-variant/50 font-body-md text-body-md outline-none focus:bg-surface-container-low transition-colors"
                                    id="reg-phone"
                                    name="phone_number"
                                    placeholder="812-3456-7890"
                                    type="tel"
                                    autocomplete="tel"
                                >
                            </div>
                        </div>

                        {{-- PASSWORD --}}
                        <div class="flex flex-col gap-1.5">

                            <label class="font-label-sm text-label-sm text-on-surface" for="reg-password">
                                Kata Sandi
                            </label>

                            <div class="relative flex items-center">

                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px] pointer-events-none">
                                    key
                                </span>

                                <input
                                    class="w-full pl-11 pr-11 py-3 bg-surface-container-low/60 rounded-xl text-on-surface placeholder:text-on-surface-variant/50 font-body-md text-body-md outline-none focus:bg-surface-container-low transition-colors"
                                    id="reg-password"
                                    name="password"
                                    placeholder="Minimal 6 karakter"
                                    type="password"
                                    autocomplete="new-password"
                                    minlength="6"
                                    required
                                >

                                <button
                                    class="absolute right-3.5 text-on-surface-variant hover:text-on-surface flex items-center justify-center"
                                    onclick="togglePasswordVisibility('reg-password', this)"
                                    type="button"
                                >
                                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                                </button>

                            </div>
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="flex flex-col gap-1.5">

                            <label class="font-label-sm text-label-sm text-on-surface" for="reg-password-confirmation">
                                Konfirmasi Kata Sandi
                            </label>

                            <div class="relative flex items-center">

                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px] pointer-events-none">
                                    lock
                                </span>

                                <input
                                    class="w-full pl-11 pr-11 py-3 bg-surface-container-low/60 rounded-xl text-on-surface placeholder:text-on-surface-variant/50 font-body-md text-body-md outline-none focus:bg-surface-container-low transition-colors"
                                    id="reg-password-confirmation"
                                    name="password_confirmation"
                                    placeholder="Ulangi kata sandi"
                                    type="password"
                                    autocomplete="new-password"
                                    required
                                >

                                <button
                                    class="absolute right-3.5 text-on-surface-variant hover:text-on-surface flex items-center justify-center"
                                    onclick="togglePasswordVisibility('reg-password-confirmation', this)"
                                    type="button"
                                >
                                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                                </button>

                            </div>
                        </div>

                        {{-- TOMBOL REGISTER --}}
                        <button
                            class="w-full mt-2 py-3.5 px-6 rounded-xl bg-primary text-on-primary font-label-md text-label-md shadow-md shadow-primary/20 hover:bg-primary-container transition-all flex items-center justify-center gap-2 active:scale-[0.98]"
                            type="submit"
                            id="register-button"
                        >
                            <span>Daftar</span>
                        </button>

                    </form>

                    <div class="text-center font-body-sm text-body-sm text-on-surface-variant mt-1">
                        Sudah punya akun?

                        <button
                            class="text-primary font-label-md text-label-md hover:underline ml-1"
                            onclick="switchAuthMode('login')"
                            type="button"
                        >
                            Masuk
                        </button>
                    </div>

                </div>

                {{-- INFORMASI KEAMANAN --}}
                <div class="mt-8 pt-4 flex items-center justify-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm opacity-70">
                    <span class="material-symbols-outlined text-[15px] text-secondary">
                        lock
                    </span>

                    <span>Koneksi aman terenkripsi</span>
                </div>

            </div>
        </div>
    </div>
</main>

@endsection
