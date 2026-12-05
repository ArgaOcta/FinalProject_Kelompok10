
<header class="borrowhub-header">
    <div class="borrowhub-header-inner">

        <a href="{{ route('user.dashboard') }}" class="borrowhub-brand">
            <span>Borrow<span class="borrowhub-brand-accent">Hub</span></span>
        </a>

        <nav class="borrowhub-nav">
            <a
                href="{{ route('user.dashboard') }}"
                class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
            >
                Katalog
            </a>

            <a
                href="{{ route('user.riwayat') }}"
                class="{{ request()->routeIs('user.riwayat') ? 'active' : '' }}"
            >
                Riwayat
            </a>
        </nav>

        <div class="borrowhub-account">

            <button
                type="button"
                aria-label="Notifikasi"
                class="borrowhub-notification"
            >
                <span class="material-symbols-outlined">notifications</span>
                <span class="borrowhub-notification-dot"></span>
            </button>

            <div class="borrowhub-profile-wrapper">
                <button
                    type="button"
                    class="borrowhub-profile"
                    id="user-profile-toggle"
                    aria-expanded="false"
                >
                    <div class="borrowhub-avatar">
                        <span class="material-symbols-outlined">person</span>
                    </div>

                    <div class="borrowhub-profile-copy">
                        <span id="navbar-user-name">Memuat...</span>
                        <small id="navbar-user-role">Pengguna</small>
                    </div>

                    <span class="material-symbols-outlined borrowhub-chevron">
                        expand_more
                    </span>
                </button>

                <div class="borrowhub-profile-menu" id="user-profile-menu" hidden>
                    <a href="{{ route('user.profil') }}">
                        <span class="material-symbols-outlined">account_circle</span>
                        Profil Saya
                    </a>

                    <button type="button" id="user-logout">
                        <span class="material-symbols-outlined">logout</span>
                        Logout
                    </button>
                </div>
            </div>

        </div>
    </div>
</header>

@push('scripts')
<script src="{{ asset('js/user-account.js') }}"></script>
@endpush
