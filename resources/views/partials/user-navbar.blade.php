<header class="borrowhub-header">
    <div class="borrowhub-header-inner">

        {{-- Logo BorrowHub --}}
        <a href="{{ route('user.dashboard') }}" class="borrowhub-brand">
            <span>Borrow<span class="borrowhub-brand-accent">Hub</span></span>
        </a>

        {{-- Navigasi --}}
        <nav class="borrowhub-nav">

            {{-- Menu Katalog --}}
            <a
                href="{{ route('user.dashboard') }}"
                class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
            >
                Katalog
            </a>

            {{-- Menu Riwayat --}}
            <a
                href="{{ route('user.riwayat') }}"
                class="{{ request()->routeIs('user.riwayat') ? 'active' : '' }}"
            >
                Riwayat
            </a>
        </nav>

        {{-- Profil dan notifikasi --}}
        <div class="borrowhub-account">

            <button
                type="button"
                aria-label="Notifikasi"
                class="borrowhub-notification"
            >
                <span class="material-symbols-outlined">notifications</span>
                <span class="borrowhub-notification-dot"></span>
            </button>

            <div class="borrowhub-profile">

                <div class="borrowhub-avatar">
                    <span class="material-symbols-outlined">person</span>
                </div>

                <div class="borrowhub-profile-copy">
                    <span>Civitas ID</span>
                    <small>Aktif</small>
                </div>

                <span class="material-symbols-outlined borrowhub-chevron">
                    expand_more
                </span>

            </div>
        </div>

    </div>
</header>