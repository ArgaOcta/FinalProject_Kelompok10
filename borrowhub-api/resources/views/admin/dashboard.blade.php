
@extends('layouts.admins.admin')

@section('title', 'Dashboard Admin - BorrowHub')

@section('content')
<div class="flex w-full flex-col gap-5">

    {{-- Header --}}
    <section class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-[#073b70]">
                Dashboard
            </h1>
            <p class="mt-1 text-sm text-[#65778a]">
                Ringkasan aktivitas peminjaman dan fasilitas kampus.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="flex items-center gap-2 rounded-lg border border-[#e3eaf0] bg-white px-3 py-2 text-xs font-medium text-[#65778a]">
                <span class="material-symbols-outlined text-[17px] text-[#07569b]">calendar_today</span>
                {{ now()->translatedFormat('d M Y') }}
            </div>

            <div class="flex items-center gap-2 rounded-lg border border-[#d8eee3] bg-[#e5f5ed] px-3 py-2 text-xs font-semibold text-[#16845b]">
                <span class="h-2 w-2 rounded-full bg-[#16845b]"></span>
                Sistem Aktif
            </div>

            <button type="button" data-refresh-dashboard
                class="inline-flex items-center gap-1.5 rounded-lg border border-[#e3eaf0] bg-white px-3 py-2 text-xs font-semibold text-[#07569b] transition hover:bg-[#eaf3fb]">
                <span class="material-symbols-outlined text-[17px]">refresh</span>
                Refresh
            </button>
        </div>
    </section>

    {{-- Statistik --}}
    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4"
             aria-label="Ringkasan peminjaman">

        <article class="rounded-xl border border-[#e3eaf0] bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#eaf3fb] text-[#07569b]">
                <span class="material-symbols-outlined text-[22px]">swap_horiz</span>
            </div>
            <div class="mt-4">
                <p class="font-['Plus_Jakarta_Sans'] text-2xl font-bold text-[#172b40]"
                   data-metric="borrowed">-</p>
                <p class="mt-1 text-xs text-[#65778a]">Aset Sedang Dipinjam</p>
            </div>
        </article>

        <article class="rounded-xl border border-[#e3eaf0] bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#eaf3fb] text-[#07569b]">
                <span class="material-symbols-outlined text-[22px]">meeting_room</span>
            </div>
            <div class="mt-4">
                <p class="font-['Plus_Jakarta_Sans'] text-2xl font-bold text-[#172b40]"
                   data-metric="rooms">-</p>
                <p class="mt-1 text-xs text-[#65778a]">Ruangan Terpakai Hari Ini</p>
            </div>
        </article>

        <article class="rounded-xl border border-[#e3eaf0] bg-white p-4 shadow-sm">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#fff1e4] text-[#d96c12]">
                <span class="material-symbols-outlined text-[22px]">hourglass_top</span>
            </div>
            <div class="mt-4">
                <p class="font-['Plus_Jakarta_Sans'] text-2xl font-bold text-[#172b40]"
                   data-metric="pending">-</p>
                <p class="mt-1 text-xs text-[#65778a]">Menunggu Persetujuan</p>
            </div>
        </article>

        <article class="flex items-center justify-between gap-3 rounded-xl bg-[#073b70] p-4 text-white shadow-sm">
            <div>
                <p class="text-xs font-medium text-blue-100/80">Tindakan Diperlukan</p>
                <p class="mt-2 font-['Plus_Jakarta_Sans'] text-2xl font-bold">
                    <span data-metric="approval">-</span> Approval
                </p>
                <p class="mt-1 text-[11px] text-blue-100/75">
                    Pengajuan menunggu pemeriksaan
                </p>
            </div>
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10 text-[#f58220]">
                <span class="material-symbols-outlined text-2xl">notifications_active</span>
            </div>
        </article>
    </section>

    {{-- Daftar dan detail pengajuan --}}
    <section class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12"
             aria-label="Pengelolaan permohonan">

        {{-- Daftar pengajuan --}}
        <div class="flex min-w-0 flex-col gap-3 xl:col-span-7 2xl:col-span-8">

            <div class="rounded-xl border border-[#e3eaf0] bg-white p-3 shadow-sm">
                <div class="flex flex-col gap-3">
                    <label class="relative block w-full">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[19px] text-[#8a9aaa]">
                            search
                        </span>
                        <input
                            type="search"
                            placeholder="Cari ID, aset, ruangan, atau nama peminjam..."
                            aria-label="Cari pengajuan"
                            data-request-search
                            class="h-10 w-full rounded-lg border border-[#e3eaf0] bg-[#f8fafc] pl-10 pr-4 text-sm text-[#172b40] outline-none transition focus:border-[#07569b] focus:ring-2 focus:ring-[#07569b]/10"
                        >
                    </label>

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filter status">
                            <button type="button" data-status-filter="all" aria-pressed="true"
                                class="admin-filter-button rounded-lg bg-[#07569b] px-3 py-2 text-xs font-semibold text-white">
                                Semua <span class="ml-1" data-filter-count="all">-</span>
                            </button>

                            <button type="button" data-status-filter="pending" aria-pressed="false"
                                class="admin-filter-button rounded-lg px-3 py-2 text-xs font-medium text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">
                                Pending <span class="ml-1" data-filter-count="pending">-</span>
                            </button>

                            <button type="button" data-status-filter="approved" aria-pressed="false"
                                class="admin-filter-button rounded-lg px-3 py-2 text-xs font-medium text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">
                                Disetujui <span class="ml-1" data-filter-count="approved">-</span>
                            </button>

                            <button type="button" data-status-filter="completed" aria-pressed="false"
                                class="admin-filter-button rounded-lg px-3 py-2 text-xs font-medium text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">
                                Selesai <span class="ml-1" data-filter-count="completed">-</span>
                            </button>
                        </div>

                        <button type="button" data-export-requests
                            class="inline-flex items-center gap-1.5 rounded-lg border border-[#e3eaf0] px-3 py-2 text-xs font-medium text-[#65778a] transition hover:bg-[#f5f8fb] hover:text-[#07569b]">
                            <span class="material-symbols-outlined text-[17px]">download</span>
                            Export
                        </button>
                    </div>
                </div>
            </div>

            {{-- Kartu dibuat berdasarkan data API --}}
            <div class="flex flex-col gap-2.5" data-request-list>
                <div class="rounded-xl border border-[#e3eaf0] bg-white p-8 text-center text-sm text-[#65778a]">
                    <span class="material-symbols-outlined mb-2 block animate-spin text-2xl text-[#07569b]">progress_activity</span>
                    Mengambil data pengajuan...
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 px-1 pt-1 text-[11px] text-[#65778a]">
                <span data-visible-count>Memuat data...</span>
                <span data-last-updated></span>
            </div>
        </div>

        {{-- Panel detail --}}
        <aside class="admin-verification-panel rounded-xl border border-[#e3eaf0] bg-white p-4 shadow-sm xl:sticky xl:top-20 xl:col-span-5 2xl:col-span-4"
               aria-label="Panel detail pengajuan">

            <div class="flex items-start justify-between gap-2 border-b border-[#e3eaf0] pb-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-bold text-[#07569b]" data-detail-id>
                            Belum dipilih
                        </span>
                        <span class="rounded-md bg-[#f1f5f9] px-2 py-1 text-[10px] font-semibold text-[#65778a]"
                              data-detail-status>
                            -
                        </span>
                    </div>
                    <h2 class="mt-1.5 font-['Plus_Jakarta_Sans'] text-base font-bold text-[#073b70]">
                        Detail Pengajuan
                    </h2>
                </div>
            </div>

            <div class="admin-detail-visual relative mt-3 flex h-28 items-center justify-center overflow-hidden rounded-lg bg-[#eaf3fb]">
                <span class="material-symbols-outlined text-[64px] text-[#07569b]/25"
                      data-detail-icon>inventory_2</span>
                <div class="absolute inset-0 bg-gradient-to-t from-[#073b70]/90 via-[#073b70]/10 to-transparent"></div>
                <div class="absolute bottom-3 left-3 right-3 text-white">
                    <p class="font-semibold text-sm" data-detail-asset>
                        Pilih pengajuan untuk melihat detail
                    </p>
                    <div class="mt-1 flex items-center gap-1 text-[11px] text-white/85">
                        <span class="material-symbols-outlined text-[14px]">location_on</span>
                        <span data-detail-location>-</span>
                    </div>
                </div>
            </div>

            <div class="mt-3 flex items-center gap-2.5 rounded-lg bg-[#f5f8fb] p-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#07569b] text-xs font-bold text-white"
                     data-detail-initials>-</div>
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold text-[#172b40]" data-detail-borrower>-</p>
                    <p class="truncate text-[11px] text-[#65778a]" data-detail-affiliation>-</p>
                </div>
            </div>

            <div class="mt-2 grid grid-cols-2 gap-2">
                <div class="rounded-lg border border-[#e3eaf0] p-2.5">
                    <p class="text-[10px] text-[#65778a]">Keperluan</p>
                    <p class="mt-1 break-words text-xs font-semibold text-[#172b40]" data-detail-purpose>-</p>
                </div>
                <div class="rounded-lg border border-[#e3eaf0] p-2.5">
                    <p class="text-[10px] text-[#65778a]">Jadwal / Durasi</p>
                    <p class="mt-1 break-words text-xs font-semibold text-[#172b40]" data-detail-duration>-</p>
                </div>
            </div>

            <div class="mt-2 rounded-lg border border-[#e3eaf0] p-3">
                <p class="mb-1 text-[11px] font-semibold text-[#65778a]" data-detail-extra-label>
                    Informasi Pengajuan
                </p>
                <p class="text-xs leading-relaxed text-[#172b40]" data-detail-extra>-</p>
            </div>

            <div class="mt-3 flex flex-col gap-2">
                <button type="button" data-admin-action="approve" disabled
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#07569b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#073b70] disabled:cursor-not-allowed disabled:opacity-40">
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    <span data-approve-label>Setujui Pengajuan</span>
                </button>

                <button type="button" data-admin-action="reject" disabled
                    class="flex items-center justify-center gap-1.5 rounded-lg border border-[#f4d5d5] bg-[#fff5f5] px-3 py-2.5 text-xs font-semibold text-[#c43d3d] transition hover:bg-[#ffeded] disabled:cursor-not-allowed disabled:opacity-40">
                    <span class="material-symbols-outlined text-[17px]">close</span>
                    Tolak Pengajuan
                </button>

                <p class="rounded-lg bg-[#f5f8fb] px-3 py-2 text-xs text-[#65778a]"
                   role="status" aria-live="polite" data-action-message hidden></p>
            </div>
        </aside>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin-dashboard.js') }}"></script>
@endpush
