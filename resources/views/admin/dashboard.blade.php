
@extends('layouts.admins.admin')

@section('title', 'Dashboard Admin - BorrowHub')

@section('content')
@php
    $requests = [
        [
            'id' => 'BH-9821',
            'asset' => 'Sony Alpha A7 IV Kit + 2 Lensa',
            'category' => 'Kamera',
            'icon' => 'photo_camera',
            'borrower' => 'Sarah Azzahra',
            'affiliation' => '2108561042 (BEM Univ)',
            'schedule' => '26 - 28 Nov 2026 (2 Hari)',
            'status' => 'pending',
            'status_label' => 'Pending Review',
            'initials' => 'SA',
            'purpose' => 'Dies Natalis Kampus',
            'duration' => '26 - 28 Nov 2026',
            'location' => 'Lab Multimedia Lt. 2 (Gedung D)',
            'document' => 'Surat_Izin_Sarpras_BEM.pdf',
            'equipment' => ['1x Unit Kamera Body', '2x Baterai NP-FZ100', 'Tripod Manfrotto', 'Lensa 24-70mm & 50mm'],
        ],
        [
            'id' => 'BH-9820',
            'asset' => 'Ruang Rapat Eksekutif',
            'category' => 'Fasilitas Ruang',
            'icon' => 'corporate_fare',
            'borrower' => 'Dimas Pratama',
            'affiliation' => 'HMJ Informatika',
            'schedule' => '26 Nov 2026, 13:00 - 16:00',
            'status' => 'pending',
            'status_label' => 'Pending',
            'initials' => 'DP',
            'purpose' => 'Rapat koordinasi',
            'duration' => '26 Nov 2026, 13:00 - 16:00',
            'location' => 'Gedung Utama, Lantai 3',
            'document' => 'Surat_Peminjaman_Ruang.pdf',
            'equipment' => ['Proyektor', 'Papan tulis', 'Kapasitas 20 orang'],
        ],
        [
            'id' => 'BH-9818',
            'asset' => 'Epson EB-X500 Projector HDMI',
            'category' => 'Perangkat AV',
            'icon' => 'videocam',
            'borrower' => 'Dr. Hendra Wijaya',
            'affiliation' => 'Dosen Elektro',
            'schedule' => '25 - 27 Nov 2026',
            'status' => 'approved',
            'status_label' => 'Disetujui',
            'initials' => 'HW',
            'purpose' => 'Kegiatan perkuliahan',
            'duration' => '25 - 27 Nov 2026',
            'location' => 'Laboratorium Elektro',
            'document' => 'Form_Peminjaman_Proyektor.pdf',
            'equipment' => ['Proyektor Epson', 'Kabel HDMI', 'Remote'],
        ],
        [
            'id' => 'BH-9815',
            'asset' => 'Hollyland Lark M1 Wireless Mic',
            'category' => 'Audio',
            'icon' => 'mic',
            'borrower' => 'Maya Indah',
            'affiliation' => 'UKM Musik & Seni',
            'schedule' => '24 - 25 Nov 2026',
            'status' => 'completed',
            'status_label' => 'Selesai / Dikembalikan',
            'initials' => 'MI',
            'purpose' => 'Latihan pertunjukan',
            'duration' => '24 - 25 Nov 2026',
            'location' => 'Studio Musik',
            'document' => 'Form_Peminjaman_Audio.pdf',
            'equipment' => ['Wireless microphone', 'Receiver', 'Kabel USB-C'],
        ],
        [
            'id' => 'BH-9812',
            'asset' => 'MacBook Pro M2 14"',
            'category' => 'Workstation',
            'icon' => 'laptop_mac',
            'borrower' => 'Budi Santoso',
            'affiliation' => 'Lab Multimedia',
            'schedule' => '26 - 29 Nov 2026',
            'status' => 'pending',
            'status_label' => 'Pending',
            'initials' => 'BS',
            'purpose' => 'Produksi materi kampus',
            'duration' => '26 - 29 Nov 2026',
            'location' => 'Lab Multimedia',
            'document' => 'Surat_Peminjaman_Laptop.pdf',
            'equipment' => ['MacBook Pro M2', 'Adaptor daya', 'Tas laptop'],
        ],
    ];

    $selectedRequest = $requests[0];

    $metrics = [
        [
            'value' => '24',
            'label' => 'Aset Sedang Dipinjam',
            'icon' => 'swap_horiz',
            'trend' => '+3 hari ini',
            'tone' => 'positive',
        ],
        [
            'value' => '12',
            'label' => 'Ruangan Terpakai Hari Ini',
            'icon' => 'meeting_room',
            'trend' => '75% Kapasitas',
            'tone' => 'neutral',
        ],
        [
            'value' => '5',
            'label' => 'Menunggu Persetujuan',
            'icon' => 'hourglass_top',
            'trend' => 'Perlu ditinjau',
            'tone' => 'urgent',
        ],
    ];
@endphp

<div class="flex w-full flex-col gap-5">

    {{-- Header halaman --}}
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
        </div>
    </section>

    {{-- Ringkasan statistik --}}
    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4"
             aria-label="Ringkasan peminjaman">

        @foreach ($metrics as $metric)
            <article class="rounded-xl border border-[#e3eaf0] bg-white p-4 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#eaf3fb] text-[#07569b]">
                        <span class="material-symbols-outlined text-[22px]">
                            {{ $metric['icon'] }}
                        </span>
                    </div>

                    <span @class([
                        'rounded-md px-2 py-1 text-[10px] font-semibold',
                        'bg-[#e5f5ed] text-[#16845b]' => $metric['tone'] === 'positive',
                        'bg-[#f1f5f9] text-[#65778a]' => $metric['tone'] === 'neutral',
                        'bg-[#fff1e4] text-[#d96c12]' => $metric['tone'] === 'urgent',
                    ])>
                        {{ $metric['trend'] }}
                    </span>
                </div>

                <div class="mt-4">
                    <p class="font-['Plus_Jakarta_Sans'] text-2xl font-bold text-[#172b40]">
                        {{ $metric['value'] }}
                    </p>
                    <p class="mt-1 text-xs text-[#65778a]">
                        {{ $metric['label'] }}
                    </p>
                </div>
            </article>
        @endforeach

        {{-- Kartu tindakan --}}
        <article class="flex items-center justify-between gap-3 rounded-xl bg-[#073b70] p-4 text-white shadow-sm">
            <div>
                <p class="text-xs font-medium text-blue-100/80">
                    Tindakan Diperlukan
                </p>
                <p class="mt-2 font-['Plus_Jakarta_Sans'] text-2xl font-bold">
                    5 Approval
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

    {{-- Area permohonan dan verifikasi --}}
    <section class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12"
             aria-label="Pengelolaan permohonan">

        {{-- Daftar permohonan --}}
        <div class="flex min-w-0 flex-col gap-3 xl:col-span-7 2xl:col-span-8">

            {{-- Pencarian dan filter --}}
            <div class="rounded-xl border border-[#e3eaf0] bg-white p-3 shadow-sm">
                <div class="flex flex-col gap-3">
                    <label class="relative block w-full">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[19px] text-[#8a9aaa]">
                            search
                        </span>

                        <input
                            type="search"
                            placeholder="Cari kode, aset, atau nama peminjam..."
                            aria-label="Cari permohonan"
                            data-request-search
                            class="h-10 w-full rounded-lg border border-[#e3eaf0] bg-[#f8fafc] pl-10 pr-4 text-sm text-[#172b40] outline-none transition focus:border-[#07569b] focus:ring-2 focus:ring-[#07569b]/10"
                        >
                    </label>

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filter status">
                            <button type="button" data-status-filter="all" aria-pressed="true"
                                class="admin-filter-button rounded-lg bg-[#07569b] px-3 py-2 text-xs font-semibold text-white">
                                Semua <span class="ml-1">42</span>
                            </button>

                            <button type="button" data-status-filter="pending" aria-pressed="false"
                                class="admin-filter-button rounded-lg px-3 py-2 text-xs font-medium text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">
                                Pending <span class="ml-1">5</span>
                            </button>

                            <button type="button" data-status-filter="approved" aria-pressed="false"
                                class="admin-filter-button rounded-lg px-3 py-2 text-xs font-medium text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">
                                Disetujui <span class="ml-1">32</span>
                            </button>

                            <button type="button" data-status-filter="completed" aria-pressed="false"
                                class="admin-filter-button rounded-lg px-3 py-2 text-xs font-medium text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">
                                Selesai <span class="ml-1">5</span>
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

            {{-- Daftar kartu permohonan --}}
            <div class="flex flex-col gap-2.5" data-request-list>
                @foreach ($requests as $request)
                    <article
                        class="admin-request-card {{ $loop->first ? 'is-selected border-[#07569b] bg-[#f8fbff]' : 'border-[#e3eaf0] bg-white' }} cursor-pointer rounded-xl border p-3.5 shadow-sm transition hover:border-[#9bbbd6] hover:shadow-md"
                        role="button"
                        tabindex="0"
                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        data-request-card
                        data-request-id="{{ $request['id'] }}"
                        data-status="{{ $request['status'] }}"
                        data-status-label="{{ $request['status_label'] }}"
                        data-asset="{{ $request['asset'] }}"
                        data-category="{{ $request['category'] }}"
                        data-icon="{{ $request['icon'] }}"
                        data-borrower="{{ $request['borrower'] }}"
                        data-affiliation="{{ $request['affiliation'] }}"
                        data-schedule="{{ $request['schedule'] }}"
                        data-initials="{{ $request['initials'] }}"
                        data-purpose="{{ $request['purpose'] }}"
                        data-duration="{{ $request['duration'] }}"
                        data-location="{{ $request['location'] }}"
                        data-document="{{ $request['document'] }}"
                        data-equipment="{{ implode('|', $request['equipment']) }}"
                        data-search="{{ implode(' ', [$request['id'], $request['asset'], $request['borrower'], $request['affiliation'], $request['category']]) }}"
                    >
                        <div class="flex items-start gap-3">
                            {{-- Ikon aset --}}
                            <div class="admin-request-icon flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#eaf3fb] text-[#07569b]">
                                <span class="material-symbols-outlined text-[22px]">
                                    {{ $request['icon'] }}
                                </span>
                            </div>

                            {{-- Informasi permohonan --}}
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="admin-request-id rounded bg-[#f1f5f9] px-2 py-0.5 font-mono text-[10px] font-semibold text-[#65778a]">
                                        #{{ $request['id'] }}
                                    </span>

                                    <span class="admin-request-category text-[11px] text-[#65778a]">
                                        {{ $request['category'] }}
                                    </span>
                                </div>

                                <h2 class="admin-request-title mt-1.5 truncate text-sm font-bold text-[#172b40]">
                                    {{ $request['asset'] }}
                                </h2>

                                <div class="admin-request-meta mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-[#65778a]">
                                    <span class="font-semibold text-[#34495e]">
                                        {{ $request['borrower'] }}
                                    </span>

                                    <span>{{ $request['affiliation'] }}</span>

                                    <span class="inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                                        {{ $request['schedule'] }}
                                    </span>
                                </div>
                            </div>

                            {{-- Status permohonan --}}
                            <div class="flex shrink-0 flex-col items-end gap-2">
                                <span @class([
                                    'admin-request-status rounded-md px-2 py-1 text-[10px] font-semibold',
                                    'bg-[#fff1e4] text-[#b96b16]' => $request['status'] === 'pending',
                                    'bg-[#e5f5ed] text-[#16845b]' => $request['status'] === 'approved',
                                    'bg-[#eaf3fb] text-[#07569b]' => $request['status'] === 'completed',
                                ])>
                                    {{ $request['status_label'] }}
                                </span>

                                <span class="admin-request-chevron material-symbols-outlined text-[18px] text-[#9aabba]">
                                    chevron_right
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Informasi pagination --}}
            <div class="flex flex-wrap items-center justify-between gap-2 px-1 pt-1 text-[11px] text-[#65778a]">
                <span data-visible-count>Menampilkan 5 dari 42 permohonan aktif</span>

                <div class="flex items-center gap-2">
                    <button type="button" aria-label="Halaman sebelumnya" disabled
                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#e3eaf0] bg-white text-[#65778a] disabled:opacity-40">
                        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                    </button>

                    <span class="font-semibold text-[#172b40]">Halaman 1</span>

                    <button type="button" aria-label="Halaman berikutnya" disabled
                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#e3eaf0] bg-white text-[#65778a] disabled:opacity-40">
                        <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Panel detail verifikasi --}}
        <aside class="admin-verification-panel rounded-xl border border-[#e3eaf0] bg-white p-4 shadow-sm xl:sticky xl:top-20 xl:col-span-5 2xl:col-span-4"
               aria-label="Panel verifikasi">

            {{-- Header detail --}}
            <div class="flex items-start justify-between gap-2 border-b border-[#e3eaf0] pb-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-bold text-[#07569b]" data-detail-id>
                            #{{ $selectedRequest['id'] }}
                        </span>

                        <span class="rounded-md bg-[#fff1e4] px-2 py-1 text-[10px] font-semibold text-[#b96b16]" data-detail-status>
                            {{ $selectedRequest['status_label'] }}
                        </span>
                    </div>

                    <h2 class="mt-1.5 font-['Plus_Jakarta_Sans'] text-base font-bold text-[#073b70]">
                        Detail Verifikasi
                    </h2>
                </div>

                <button type="button" title="Buka detail di tab penuh"
                    aria-label="Buka detail di tab penuh"
                    data-admin-action="detail"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">
                    <span class="material-symbols-outlined text-[19px]">open_in_new</span>
                </button>
            </div>

            {{-- Informasi aset --}}
            <div class="admin-detail-visual relative mt-3 flex h-28 items-center justify-center overflow-hidden rounded-lg bg-[#eaf3fb]">
                <span class="material-symbols-outlined text-[64px] text-[#07569b]/25" data-detail-icon>
                    {{ $selectedRequest['icon'] }}
                </span>

                <div class="absolute inset-0 bg-gradient-to-t from-[#073b70]/90 via-[#073b70]/10 to-transparent"></div>

                <div class="absolute bottom-3 left-3 right-3 text-white">
                    <p class="font-semibold text-sm" data-detail-asset>
                        {{ $selectedRequest['asset'] }}
                    </p>

                    <div class="mt-1 flex items-center gap-1 text-[11px] text-white/85">
                        <span class="material-symbols-outlined text-[14px]">location_on</span>
                        <span data-detail-location>{{ $selectedRequest['location'] }}</span>
                    </div>
                </div>
            </div>

            {{-- Informasi peminjam --}}
            <div class="mt-3 flex items-center justify-between gap-2 rounded-lg bg-[#f5f8fb] p-3">
                <div class="flex min-w-0 items-center gap-2.5">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#07569b] text-xs font-bold text-white"
                         data-detail-initials>
                        {{ $selectedRequest['initials'] }}
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-xs font-bold text-[#172b40]" data-detail-borrower>
                            {{ $selectedRequest['borrower'] }}
                        </p>

                        <p class="truncate text-[11px] text-[#65778a]" data-detail-affiliation>
                            {{ $selectedRequest['affiliation'] }}
                        </p>
                    </div>
                </div>

                <button type="button" title="Hubungi peminjam"
                    aria-label="Hubungi peminjam"
                    data-admin-action="contact"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#07569b] transition hover:bg-[#eaf3fb]">
                    <span class="material-symbols-outlined text-[19px]">chat</span>
                </button>
            </div>

            {{-- Detail keperluan dan durasi --}}
            <div class="mt-2 grid grid-cols-2 gap-2">
                <div class="rounded-lg border border-[#e3eaf0] p-2.5">
                    <p class="text-[10px] text-[#65778a]">Keperluan</p>
                    <p class="mt-1 truncate text-xs font-semibold text-[#172b40]" data-detail-purpose>
                        {{ $selectedRequest['purpose'] }}
                    </p>
                </div>

                <div class="rounded-lg border border-[#e3eaf0] p-2.5">
                    <p class="text-[10px] text-[#65778a]">Durasi Pinjam</p>
                    <p class="mt-1 truncate text-xs font-semibold text-[#172b40]" data-detail-duration>
                        {{ $selectedRequest['duration'] }}
                    </p>
                </div>
            </div>

            {{-- Daftar kelengkapan --}}
            <div class="mt-2 rounded-lg border border-[#e3eaf0] p-3">
                <p class="mb-2 text-[11px] font-semibold text-[#65778a]">
                    Kelengkapan Terlampir
                </p>

                <div class="flex flex-wrap gap-1.5" data-detail-equipment>
                    @foreach ($selectedRequest['equipment'] as $equipment)
                        <span class="rounded-md bg-[#eaf3fb] px-2 py-1 text-[10px] font-medium text-[#07569b]">
                            {{ $equipment }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Dokumen --}}
            <div class="mt-2 flex items-center justify-between gap-2 rounded-lg border border-[#e3eaf0] p-3">
                <div class="flex min-w-0 items-center gap-2">
                    <span class="material-symbols-outlined text-xl text-[#07569b]">description</span>

                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold text-[#172b40]" data-detail-document>
                            {{ $selectedRequest['document'] }}
                        </p>

                        <p class="mt-0.5 flex items-center gap-1 text-[10px] text-[#16845b]">
                            <span class="material-symbols-outlined text-[13px]">check_circle</span>
                            Dokumen terlampir
                        </p>
                    </div>
                </div>

                <button type="button" data-admin-action="document"
                    class="shrink-0 text-xs font-semibold text-[#07569b] hover:underline">
                    Lihat
                </button>
            </div>

            {{-- Tombol tindakan --}}
            <div class="mt-3 flex flex-col gap-2">
                <button type="button" data-admin-action="approve"
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#07569b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#073b70]">
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    <span data-approve-label>Setujui Pengajuan #{{ $selectedRequest['id'] }}</span>
                </button>

                <div class="grid grid-cols-2 gap-2">
                    <button type="button" data-admin-action="reject"
                        class="flex items-center justify-center gap-1.5 rounded-lg border border-[#f4d5d5] bg-[#fff5f5] px-3 py-2.5 text-xs font-semibold text-[#c43d3d] transition hover:bg-[#ffeded]">
                        <span class="material-symbols-outlined text-[17px]">close</span>
                        Tolak
                    </button>

                    <button type="button" data-admin-action="revise"
                        class="flex items-center justify-center gap-1.5 rounded-lg border border-[#e3eaf0] bg-[#f5f8fb] px-3 py-2.5 text-xs font-semibold text-[#65778a] transition hover:bg-[#eaf3fb] hover:text-[#07569b]">
                        <span class="material-symbols-outlined text-[17px]">edit_note</span>
                        Minta Revisi
                    </button>
                </div>

                <p class="admin-action-message rounded-lg bg-[#f5f8fb] px-3 py-2 text-xs text-[#65778a]"
                   role="status"
                   aria-live="polite"
                   data-action-message
                   hidden>
                </p>
            </div>
        </aside>
    </section>
</div>
@endsection
