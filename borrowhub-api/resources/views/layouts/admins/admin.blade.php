
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin - BorrowHub')</title>

    {{-- Font utama BorrowHub --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    {{-- Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    {{-- Konfigurasi Tailwind --}}
    <script src="{{ asset('js/tailwind-config.js') }}"></script>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- CSS tambahan admin --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    @stack('styles')
</head>

<body class="min-h-screen bg-[#f5f8fb] font-['Inter'] text-[#172b40] antialiased">

    {{-- ========================================
         SIDEBAR ADMIN
    ========================================= --}}
    <aside class="fixed left-0 top-0 z-50 flex h-screen w-64 flex-col bg-[#073b70] text-white shadow-[8px_0_30px_rgba(7,59,112,0.10)]">

        {{-- Branding dan identitas admin --}}
        <div class="border-b border-white/10 p-6">

            {{-- Logo BorrowHub --}}
            <a href="{{ url('/admin/dashboard') }}"
               class="mb-7 flex items-center gap-3 font-['Plus_Jakarta_Sans'] text-xl font-extrabold tracking-tight">

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white">
                    <span class="material-symbols-outlined text-[23px]">inventory_2</span>
                </span>

                <span>
                    Borrow<span class="text-[#f58220]">Hub</span>
                </span>
            </a>

            {{-- Identitas Admin --}}
            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/10 p-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-[#07569b]">
                    <span class="material-symbols-outlined text-[22px]">shield_person</span>
                </div>

                <div class="min-w-0">
                    <p class="truncate font-semibold text-white">Admin</p>
                    <p class="truncate text-xs text-blue-100/75">Campus Facility</p>
                </div>

                <span class="ml-auto h-2 w-2 shrink-0 rounded-full bg-[#f58220]"></span>
            </div>
        </div>

        {{-- Navigasi Sidebar --}}
        <nav class="flex-1 space-y-2 px-4 py-6">

            <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[1.5px] text-blue-200/60">
                Menu Utama
            </p>

            {{-- Dashboard --}}
            <a href="{{ url('/admin/dashboard') }}"
               class="group flex items-center gap-3 rounded-xl px-4 py-3 transition-all
               {{ request()->is('admin/dashboard') ? 'bg-white text-[#07569b] shadow-md font-bold' : 'text-blue-50/85 hover:bg-white/10 hover:text-white' }}">

                <span class="material-symbols-outlined text-[21px]">dashboard</span>
                <span class="text-sm">Dashboard</span>

                @if(request()->is('admin/dashboard'))
                    <span class="ml-auto h-2 w-2 rounded-full bg-[#f58220]"></span>
                @endif
            </a>

            {{-- Barang --}}
            <a href="{{ route('admin.kelola-barang-ruangan', ['tab' => 'barang']) }}"
               class="group flex items-center gap-3 rounded-xl px-4 py-3 transition-all
               {{ request()->is('admin/kelola-barang-ruangan') && request('tab', 'barang') === 'barang' ? 'bg-white text-[#07569b] shadow-md font-bold' : 'text-blue-50/85 hover:bg-white/10 hover:text-white' }}">

                <span class="material-symbols-outlined text-[21px]">inventory_2</span>
                <span class="text-sm">Barang</span>

                @if(request()->is('admin/kelola-barang-ruangan') && request('tab', 'barang') === 'barang')
                    <span class="ml-auto h-2 w-2 rounded-full bg-[#f58220]"></span>
                @endif
            </a>

            {{-- Ruangan --}}
            <a href="{{ route('admin.kelola-barang-ruangan', ['tab' => 'ruangan']) }}"
               class="group flex items-center gap-3 rounded-xl px-4 py-3 transition-all
               {{ request()->is('admin/kelola-barang-ruangan') && request('tab') === 'ruangan' ? 'bg-white text-[#07569b] shadow-md font-bold' : 'text-blue-50/85 hover:bg-white/10 hover:text-white' }}">

                <span class="material-symbols-outlined text-[21px]">meeting_room</span>
                <span class="text-sm">Ruangan</span>

                @if(request()->is('admin/kelola-barang-ruangan') && request('tab') === 'ruangan')
                    <span class="ml-auto h-2 w-2 rounded-full bg-[#f58220]"></span>
                @endif
            </a>

            {{-- Kategori --}}
            <a href="{{ route('admin.kategori') }}"
               class="group flex items-center gap-3 rounded-xl px-4 py-3 transition-all
               {{ request()->routeIs('admin.kategori') ? 'bg-white text-[#07569b] shadow-md font-bold' : 'text-blue-50/85 hover:bg-white/10 hover:text-white' }}">

                <span class="material-symbols-outlined text-[21px]">category</span>
                <span class="text-sm">Kategori</span>

                @if(request()->routeIs('admin.kategori'))
                    <span class="ml-auto h-2 w-2 rounded-full bg-[#f58220]"></span>
                @endif
            </a>

            {{-- Approval --}}
            <a href="{{ route('admin.approval') }}"
               class="group flex items-center gap-3 rounded-xl px-4 py-3 transition-all
               {{ request()->routeIs('admin.approval') ? 'bg-white text-[#07569b] shadow-md font-bold' : 'text-blue-50/85 hover:bg-white/10 hover:text-white' }}">

                <span class="material-symbols-outlined text-[21px]">verified</span>
                <span class="text-sm">Approval</span>

                @if(request()->routeIs('admin.approval'))
                    <span class="ml-auto h-2 w-2 rounded-full bg-[#f58220]"></span>
                @endif
            </a>

        </nav>

        {{-- Footer Sidebar --}}
        <div class="border-t border-white/10 p-4">

            <button type="button"
                    id="admin-logout"
                    class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-blue-100/80 transition-all hover:bg-white/10 hover:text-white">

                <span class="material-symbols-outlined text-[21px]">logout</span>
                <span>Logout</span>
            </button>

            <div class="mt-4 px-4 text-[10px] text-blue-200/50">
                BorrowHub Administration
                <p class="mt-1">STT Terpadu Nurul Fikri</p>
            </div>
        </div>

    </aside>

    {{-- ========================================
         AREA KONTEN ADMIN
    ========================================= --}}
    <div class="flex min-h-screen flex-col pl-64">

        {{-- Header Admin --}}
        <header class="fixed left-64 right-0 top-0 z-40 flex h-16 items-center justify-between border-b border-[#e3eaf0] bg-white/95 px-8 shadow-[0_1px_8px_rgba(7,59,112,0.05)] backdrop-blur-xl">

            {{-- Judul Header --}}
            <div class="flex flex-col">
                <span class="font-['Plus_Jakarta_Sans'] text-sm font-bold text-[#073b70]">
                    Campus Resource Administration
                </span>
                <span class="text-[11px] text-[#65778a]">
                    Panel Pengelolaan BorrowHub
                </span>
            </div>

            {{-- Aksi Header --}}
            <div class="flex items-center gap-4">

                {{-- Notifikasi dan Bantuan --}}
                <div class="flex items-center gap-2">

                    <button type="button"
                            aria-label="Notifikasi"
                            class="relative flex h-9 w-9 items-center justify-center rounded-full text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">

                        <span class="material-symbols-outlined text-[21px]">notifications</span>
                        <span class="absolute right-2 top-1.5 h-2 w-2 rounded-full border-2 border-white bg-[#f58220]"></span>
                    </button>

                    <button type="button"
                            aria-label="Bantuan"
                            class="flex h-9 w-9 items-center justify-center rounded-full text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">

                        <span class="material-symbols-outlined text-[21px]">help</span>
                    </button>
                </div>

                {{-- Profil Admin --}}
                <div class="flex items-center gap-3 border-l border-[#e3eaf0] pl-4">

                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#07569b] text-white">
                        <span class="material-symbols-outlined text-[19px]">person</span>
                    </div>

                    <div class="hidden flex-col sm:flex">
                        <span class="text-xs font-semibold text-[#172b40]">Administrator</span>
                        <span class="text-[10px] text-[#16845b]">Aktif</span>
                    </div>

                </div>
            </div>
        </header>

        {{-- Isi Halaman Admin --}}
        <main class="min-h-screen w-full flex-1 bg-[#f5f8fb] px-8 py-8 pt-24">
            @yield('content')
        </main>

    </div>

    {{-- JavaScript Admin --}}
    <script src="{{ asset('js/admin.js') }}"></script>
    <script src="{{ asset('js/admin-account.js') }}"></script>

    @stack('scripts')

</body>
</html>
