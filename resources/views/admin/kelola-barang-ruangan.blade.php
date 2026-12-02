@extends('layouts.admins.admin')

@section('title', 'Kelola Barang & Ruangan - BorrowHub')

@section('content')

<div class="w-full space-y-5">

    {{-- HEADER HALAMAN --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#07569b] mb-1">
                <span class="material-symbols-outlined text-base">inventory_2</span>
                <span>Manajemen Sarana dan Prasarana</span>
            </div>

            <h1 class="text-2xl font-bold text-[#172b40]" id="page-heading">
                Kelola Barang
            </h1>

            <p class="text-sm text-[#65778a] mt-1" id="page-description">
                Kelola data inventaris barang kampus.
            </p>
        </div>

        {{-- RINGKASAN STATUS --}}
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <div class="flex items-center gap-2 bg-white border border-[#e3eaf0] rounded-lg px-3 py-2">
                <span class="w-2 h-2 rounded-full bg-[#16845b]"></span>
                <span class="font-semibold text-[#172b40]">42 Siap Pakai</span>
            </div>

            <div class="flex items-center gap-2 bg-white border border-[#e3eaf0] rounded-lg px-3 py-2">
                <span class="w-2 h-2 rounded-full bg-[#f58220]"></span>
                <span class="font-semibold text-[#172b40]">4 Servis</span>
            </div>

            <div class="flex items-center gap-2 bg-white border border-[#e3eaf0] rounded-lg px-3 py-2">
                <span class="w-2 h-2 rounded-full bg-[#65778a]"></span>
                <span class="font-semibold text-[#172b40]">2 Terjadwal</span>
            </div>
        </div>
    </section>


    {{-- FILTER DAN TAB --}}
    <section class="bg-white border border-[#e3eaf0] rounded-xl p-4">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">

            {{-- TAB BARANG DAN RUANGAN --}}
            <div class="flex items-center gap-1 bg-[#f5f8fb] rounded-lg p-1 w-fit">
                <button
                    type="button"
                    id="tab-barang"
                    class="tab-pill flex items-center gap-2 px-3 py-2 rounded-md text-sm font-semibold bg-[#07569b] text-white transition"
                >
                    <span class="material-symbols-outlined text-lg">inventory_2</span>
                    Barang
                </button>

                <button
                    type="button"
                    id="tab-ruangan"
                    class="tab-pill flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium text-[#65778a] hover:text-[#07569b] transition"
                >
                    <span class="material-symbols-outlined text-lg">meeting_room</span>
                    Ruangan
                </button>
            </div>

            {{-- PENCARIAN --}}
            <div class="relative flex-1 xl:max-w-md">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a9aaa] text-xl">
                    search
                </span>

                <input
                    type="text"
                    id="search-input"
                    placeholder="Cari kode atau nama barang..."
                    class="w-full h-10 pl-10 pr-4 rounded-lg border border-[#e3eaf0] bg-white text-sm text-[#172b40] placeholder:text-[#8a9aaa] focus:outline-none focus:border-[#07569b] focus:ring-2 focus:ring-[#07569b]/10"
                >
            </div>

            {{-- FILTER DAN TAMBAH DATA --}}
            <div class="flex flex-wrap items-center gap-2">
                <select
                    id="category-filter"
                    class="h-10 px-3 rounded-lg border border-[#e3eaf0] bg-white text-sm text-[#172b40] focus:outline-none focus:border-[#07569b]"
                >
                    <option value="">Semua Kategori</option>
                    <option value="Elektronik & Multimedia">Elektronik & Multimedia</option>
                    <option value="Audio Visual">Audio Visual</option>
                    <option value="Lab Workstation">Lab Workstation</option>
                    <option value="Ruang Rapat">Ruang Rapat</option>
                    <option value="Aula & Hall">Aula & Hall</option>
                </select>

                <select
                    id="status-filter"
                    class="h-10 px-3 rounded-lg border border-[#e3eaf0] bg-white text-sm text-[#172b40] focus:outline-none focus:border-[#07569b]"
                >
                    <option value="">Semua Status</option>
                    <option value="Baik">Baik</option>
                    <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terjadwal">Terjadwal</option>
                </select>

                <button
                    type="button"
                    onclick="scrollToForm()"
                    class="h-10 px-4 rounded-lg bg-[#07569b] hover:bg-[#073b70] text-white text-sm font-semibold flex items-center justify-center gap-2 transition"
                >
                    <span class="material-symbols-outlined text-lg">add</span>
                    Tambah Data
                </button>
            </div>
        </div>
    </section>


    {{-- AREA UTAMA --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

        {{-- DAFTAR INVENTARIS --}}
        <section class="xl:col-span-8 space-y-3">

            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-sm text-[#65778a]" id="data-information">
                    Menampilkan <strong class="text-[#172b40]">4</strong> data barang
                </p>

                <span class="text-xs text-[#65778a]">
                    Data inventaris BorrowHub
                </span>
            </div>

            {{-- DAFTAR BARANG DAN RUANGAN --}}
            <div class="space-y-2" id="assets-list-container">

                {{-- BARANG 1 --}}
                <article
                    data-type="barang"
                    data-category="Elektronik & Multimedia"
                    data-status="Baik"
                    class="asset-row bg-white border border-[#e3eaf0] rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-[#07569b]/30 transition group"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-12 rounded-lg bg-[#eaf3fb] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[#07569b] text-2xl">photo_camera</span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs mb-1">
                                <span class="font-bold text-[#07569b]">#ITM-001</span>
                                <span class="text-[#65778a]">Elektronik & Multimedia</span>
                            </div>

                            <h2 class="text-sm font-semibold text-[#172b40] truncate group-hover:text-[#07569b]">
                                Sony Alpha A7 IV Kit (2 Lens)
                            </h2>

                            <div class="flex flex-wrap items-center gap-3 mt-1 text-xs text-[#65778a]">
                                <span>Stok: <strong class="text-[#172b40]">4/5</strong></span>
                                <span class="flex items-center gap-1 text-[#16845b]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#16845b]"></span>
                                    Baik / Siap Pakai
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 self-end sm:self-center shrink-0">
                        <button type="button" title="Edit Barang" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#eaf3fb] hover:text-[#07569b] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">edit</span>
                        </button>
                        <button type="button" title="Hapus Barang" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#ffeded] hover:text-[#c43d3d] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">delete</span>
                        </button>
                    </div>
                </article>


                {{-- BARANG 2 --}}
                <article
                    data-type="barang"
                    data-category="Lab Workstation"
                    data-status="Baik"
                    class="asset-row bg-white border border-[#e3eaf0] rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-[#07569b]/30 transition group"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-12 rounded-lg bg-[#eaf3fb] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[#07569b] text-2xl">laptop_mac</span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs mb-1">
                                <span class="font-bold text-[#07569b]">#ITM-002</span>
                                <span class="text-[#65778a]">Lab Workstation</span>
                            </div>

                            <h2 class="text-sm font-semibold text-[#172b40] truncate group-hover:text-[#07569b]">
                                MacBook Pro M2 Max 16"
                            </h2>

                            <div class="flex flex-wrap items-center gap-3 mt-1 text-xs text-[#65778a]">
                                <span>Stok: <strong class="text-[#172b40]">8/10</strong></span>
                                <span class="flex items-center gap-1 text-[#16845b]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#16845b]"></span>
                                    Baik / Siap Pakai
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 self-end sm:self-center shrink-0">
                        <button type="button" title="Edit Barang" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#eaf3fb] hover:text-[#07569b] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">edit</span>
                        </button>
                        <button type="button" title="Hapus Barang" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#ffeded] hover:text-[#c43d3d] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">delete</span>
                        </button>
                    </div>
                </article>


                {{-- BARANG 3 --}}
                <article
                    data-type="barang"
                    data-category="Audio Visual"
                    data-status="Dalam Perbaikan"
                    class="asset-row bg-white border border-[#e3eaf0] rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-[#07569b]/30 transition group"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-12 rounded-lg bg-[#fff1e4] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[#f58220] text-2xl">videocam</span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs mb-1">
                                <span class="font-bold text-[#07569b]">#ITM-003</span>
                                <span class="text-[#65778a]">Audio Visual</span>
                            </div>

                            <h2 class="text-sm font-semibold text-[#172b40] truncate group-hover:text-[#07569b]">
                                Epson EB-X500 Projector HDMI
                            </h2>

                            <div class="flex flex-wrap items-center gap-3 mt-1 text-xs text-[#65778a]">
                                <span>Stok: <strong class="text-[#172b40]">1/3</strong></span>
                                <span class="flex items-center gap-1 text-[#b96b16]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#f58220]"></span>
                                    Dalam Perbaikan
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 self-end sm:self-center shrink-0">
                        <button type="button" title="Edit Barang" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#eaf3fb] hover:text-[#07569b] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">edit</span>
                        </button>
                        <button type="button" title="Hapus Barang" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#ffeded] hover:text-[#c43d3d] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">delete</span>
                        </button>
                    </div>
                </article>


                {{-- BARANG 4 --}}
                <article
                    data-type="barang"
                    data-category="Audio Visual"
                    data-status="Baik"
                    class="asset-row bg-white border border-[#e3eaf0] rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-[#07569b]/30 transition group"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-12 rounded-lg bg-[#eaf3fb] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[#07569b] text-2xl">mic</span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs mb-1">
                                <span class="font-bold text-[#07569b]">#ITM-004</span>
                                <span class="text-[#65778a]">Audio Visual</span>
                            </div>

                            <h2 class="text-sm font-semibold text-[#172b40] truncate group-hover:text-[#07569b]">
                                Hollyland Lark M1 Wireless Mic Duo
                            </h2>

                            <div class="flex flex-wrap items-center gap-3 mt-1 text-xs text-[#65778a]">
                                <span>Stok: <strong class="text-[#172b40]">6/6</strong></span>
                                <span class="flex items-center gap-1 text-[#16845b]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#16845b]"></span>
                                    Baik / Siap Pakai
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 self-end sm:self-center shrink-0">
                        <button type="button" title="Edit Barang" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#eaf3fb] hover:text-[#07569b] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">edit</span>
                        </button>
                        <button type="button" title="Hapus Barang" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#ffeded] hover:text-[#c43d3d] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">delete</span>
                        </button>
                    </div>
                </article>


                {{-- RUANGAN 1 --}}
                <article
                    data-type="ruangan"
                    data-category="Ruang Rapat"
                    data-status="Tersedia"
                    class="asset-row bg-white border border-[#e3eaf0] rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-[#07569b]/30 transition group"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-12 rounded-lg bg-[#eaf3fb] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[#07569b] text-2xl">meeting_room</span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs mb-1">
                                <span class="font-bold text-[#07569b]">#RM-101</span>
                                <span class="text-[#65778a]">Ruang Rapat</span>
                            </div>

                            <h2 class="text-sm font-semibold text-[#172b40] truncate group-hover:text-[#07569b]">
                                Ruang Rapat Eksekutif Lt. 3
                            </h2>

                            <div class="flex flex-wrap items-center gap-3 mt-1 text-xs text-[#65778a]">
                                <span>Kapasitas: <strong class="text-[#172b40]">16 Kursi</strong></span>
                                <span class="flex items-center gap-1 text-[#16845b]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#16845b]"></span>
                                    Tersedia
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 self-end sm:self-center shrink-0">
                        <button type="button" title="Edit Ruangan" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#eaf3fb] hover:text-[#07569b] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">edit</span>
                        </button>
                        <button type="button" title="Hapus Ruangan" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#ffeded] hover:text-[#c43d3d] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">delete</span>
                        </button>
                    </div>
                </article>


                {{-- RUANGAN 2 --}}
                <article
                    data-type="ruangan"
                    data-category="Aula & Hall"
                    data-status="Terjadwal"
                    class="asset-row bg-white border border-[#e3eaf0] rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-[#07569b]/30 transition group"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-12 rounded-lg bg-[#fff1e4] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[#f58220] text-2xl">apartment</span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs mb-1">
                                <span class="font-bold text-[#07569b]">#RM-102</span>
                                <span class="text-[#65778a]">Aula & Hall</span>
                            </div>

                            <h2 class="text-sm font-semibold text-[#172b40] truncate group-hover:text-[#07569b]">
                                Auditorium Gedung Utama
                            </h2>

                            <div class="flex flex-wrap items-center gap-3 mt-1 text-xs text-[#65778a]">
                                <span>Kapasitas: <strong class="text-[#172b40]">500 Kursi</strong></span>
                                <span class="flex items-center gap-1 text-[#b96b16]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#f58220]"></span>
                                    Terjadwal Hari Ini
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 self-end sm:self-center shrink-0">
                        <button type="button" title="Edit Ruangan" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#eaf3fb] hover:text-[#07569b] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">edit</span>
                        </button>
                        <button type="button" title="Hapus Ruangan" class="w-8 h-8 rounded-lg text-[#65778a] hover:bg-[#ffeded] hover:text-[#c43d3d] flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-lg">delete</span>
                        </button>
                    </div>
                </article>

            </div>

            {{-- PESAN JIKA DATA TIDAK DITEMUKAN --}}
            <div id="empty-state" class="hidden bg-white border border-dashed border-[#cbd7e1] rounded-xl p-8 text-center">
                <span class="material-symbols-outlined text-4xl text-[#aab5bf]">inventory_2</span>
                <p class="text-sm font-semibold text-[#172b40] mt-2">Data tidak ditemukan</p>
                <p class="text-xs text-[#65778a] mt-1">Coba gunakan kata kunci atau filter lainnya.</p>
            </div>

            {{-- PAGINATION --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                <p class="text-xs text-[#65778a]" id="pagination-information">
                    Menampilkan 1–4 data barang
                </p>

                <div class="flex items-center gap-1">
                    <button disabled class="w-8 h-8 rounded-lg border border-[#e3eaf0] text-[#aab5bf] flex items-center justify-center disabled:opacity-50">
                        <span class="material-symbols-outlined text-lg">chevron_left</span>
                    </button>

                    <button class="w-8 h-8 rounded-lg bg-[#07569b] text-white text-xs font-semibold">1</button>
                    <button class="w-8 h-8 rounded-lg border border-[#e3eaf0] text-[#65778a] text-xs hover:bg-[#eaf3fb]">2</button>
                    <button class="w-8 h-8 rounded-lg border border-[#e3eaf0] text-[#65778a] text-xs hover:bg-[#eaf3fb]">3</button>

                    <button class="w-8 h-8 rounded-lg border border-[#e3eaf0] text-[#65778a] flex items-center justify-center hover:bg-[#eaf3fb]">
                        <span class="material-symbols-outlined text-lg">chevron_right</span>
                    </button>
                </div>
            </div>

        </section>


        {{-- FORM INPUT --}}
        <aside class="xl:col-span-4" id="form-panel">

            <div class="bg-white border border-[#e3eaf0] rounded-xl overflow-hidden">

                {{-- HEADER FORM --}}
                <div class="px-4 py-3 border-b border-[#e3eaf0] flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-[#172b40]" id="form-heading">
                            Form Input Barang
                        </h3>

                        <p class="text-xs text-[#65778a] mt-0.5" id="form-description">
                            Tambahkan data inventaris barang baru
                        </p>
                    </div>

                    <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-[#eaf3fb] text-[#07569b]">
                        Tambah
                    </span>
                </div>


                {{-- ISI FORM --}}
                <form
                    class="p-4 space-y-3"
                    id="asset-form"
                    onsubmit="event.preventDefault(); handleSaveAsset();"
                >

                    {{-- TIPE INVENTARIS --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#172b40] mb-1.5">
                            Tipe Inventaris
                        </label>

                        <div class="grid grid-cols-2 gap-2">

                            <label
                                id="label-type-barang"
                                class="flex items-center justify-center gap-2 p-2 rounded-lg border border-[#07569b] bg-[#eaf3fb] text-[#07569b] text-sm font-semibold cursor-pointer"
                            >
                                <input
                                    type="radio"
                                    name="asset_type"
                                    value="barang"
                                    checked
                                    class="hidden"
                                    onchange="toggleAssetType('barang')"
                                >
                                <span class="material-symbols-outlined text-lg">inventory_2</span>
                                Barang
                            </label>

                            <label
                                id="label-type-ruangan"
                                class="flex items-center justify-center gap-2 p-2 rounded-lg border border-[#e3eaf0] text-[#65778a] text-sm font-medium cursor-pointer"
                            >
                                <input
                                    type="radio"
                                    name="asset_type"
                                    value="ruangan"
                                    class="hidden"
                                    onchange="toggleAssetType('ruangan')"
                                >
                                <span class="material-symbols-outlined text-lg">meeting_room</span>
                                Ruangan
                            </label>

                        </div>
                    </div>


                    {{-- KODE ASET --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-semibold text-[#172b40]" id="label-code">
                                Kode Barang
                            </label>

                            <button
                                type="button"
                                onclick="generateCode()"
                                class="text-xs font-semibold text-[#07569b] hover:underline"
                            >
                                Generate Otomatis
                            </button>
                        </div>

                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a9aaa] text-lg">
                                qr_code_2
                            </span>

                            <input
                                type="text"
                                id="form-kode"
                                value="ITM-005"
                                placeholder="ITM-005"
                                required
                                class="w-full h-10 pl-10 pr-3 rounded-lg border border-[#e3eaf0] bg-white text-sm text-[#172b40] focus:outline-none focus:border-[#07569b] focus:ring-2 focus:ring-[#07569b]/10"
                            >
                        </div>
                    </div>


                    {{-- NAMA INVENTARIS --}}
                    <div>
                        <label id="label-title" class="block text-xs font-semibold text-[#172b40] mb-1.5">
                            Nama Barang / Seri Model
                        </label>

                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a9aaa] text-lg">
                                sell
                            </span>

                            <input
                                type="text"
                                id="form-nama"
                                placeholder="Masukkan nama barang"
                                required
                                class="w-full h-10 pl-10 pr-3 rounded-lg border border-[#e3eaf0] bg-white text-sm text-[#172b40] focus:outline-none focus:border-[#07569b] focus:ring-2 focus:ring-[#07569b]/10"
                            >
                        </div>
                    </div>


                    {{-- KATEGORI --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#172b40] mb-1.5">
                            Kategori Klasifikasi
                        </label>

                        <select
                            id="form-kategori"
                            class="w-full h-10 px-3 rounded-lg border border-[#e3eaf0] bg-white text-sm text-[#172b40] focus:outline-none focus:border-[#07569b]"
                        >
                            <option value="Elektronik & Multimedia">Elektronik & Multimedia</option>
                            <option value="Audio Visual">Audio Visual</option>
                            <option value="Lab Workstation">Lab Workstation</option>
                        </select>
                    </div>


                    {{-- JUMLAH UNIT / KAPASITAS --}}
                    <div>
                        <label id="label-stepper" class="block text-xs font-semibold text-[#172b40] mb-1.5">
                            Total Ketersediaan Unit
                        </label>

                        <div class="flex items-center justify-between border border-[#e3eaf0] rounded-lg p-2">
                            <span id="stepper-unit-label" class="text-xs text-[#65778a]">
                                Kuantitas Inventaris:
                            </span>

                            <div class="flex items-center gap-3">
                                <button
                                    type="button"
                                    onclick="adjustCount(-1)"
                                    class="w-7 h-7 rounded-md bg-[#f5f8fb] hover:bg-[#eaf3fb] text-[#07569b] flex items-center justify-center"
                                >
                                    <span class="material-symbols-outlined text-base">remove</span>
                                </button>

                                <span id="counter-val" class="text-sm font-bold text-[#172b40] w-5 text-center">5</span>

                                <button
                                    type="button"
                                    onclick="adjustCount(1)"
                                    class="w-7 h-7 rounded-md bg-[#f5f8fb] hover:bg-[#eaf3fb] text-[#07569b] flex items-center justify-center"
                                >
                                    <span class="material-symbols-outlined text-base">add</span>
                                </button>
                            </div>
                        </div>
                    </div>


                    {{-- LOKASI --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#172b40] mb-1.5">
                            Lokasi Penempatan
                        </label>

                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a9aaa] text-lg">
                                location_on
                            </span>

                            <input
                                type="text"
                                id="form-lokasi"
                                placeholder="Contoh: Lab Multimedia Lt. 2"
                                class="w-full h-10 pl-10 pr-3 rounded-lg border border-[#e3eaf0] bg-white text-sm text-[#172b40] focus:outline-none focus:border-[#07569b] focus:ring-2 focus:ring-[#07569b]/10"
                            >
                        </div>
                    </div>


                    {{-- KONDISI --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#172b40] mb-1.5">
                            Status Awal Kondisi
                        </label>

                        <div class="grid grid-cols-3 gap-2">

                            <label class="condition-option flex flex-col items-center gap-1 p-2 rounded-lg border border-[#16845b] bg-[#e5f5ed] text-[#16845b] cursor-pointer">
                                <input type="radio" name="condition" value="baik" checked class="hidden">
                                <span class="material-symbols-outlined text-lg">verified</span>
                                <span class="text-[11px] font-semibold">Baik</span>
                            </label>

                            <label class="condition-option flex flex-col items-center gap-1 p-2 rounded-lg border border-[#e3eaf0] text-[#65778a] hover:bg-[#fff1e4] cursor-pointer">
                                <input type="radio" name="condition" value="servis" class="hidden">
                                <span class="material-symbols-outlined text-lg text-[#f58220]">build</span>
                                <span class="text-[11px] font-semibold">Servis</span>
                            </label>

                            <label class="condition-option flex flex-col items-center gap-1 p-2 rounded-lg border border-[#e3eaf0] text-[#65778a] hover:bg-[#ffeded] cursor-pointer">
                                <input type="radio" name="condition" value="rusak" class="hidden">
                                <span class="material-symbols-outlined text-lg text-[#c43d3d]">dangerous</span>
                                <span class="text-[11px] font-semibold">Rusak</span>
                            </label>

                        </div>
                    </div>


                    {{-- UPLOAD FOTO --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#172b40] mb-1.5">
                            Foto Dokumentasi
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-lg border border-dashed border-[#cbd7e1] hover:border-[#07569b] bg-[#f5f8fb] cursor-pointer transition">
                            <span class="material-symbols-outlined text-2xl text-[#07569b]">add_photo_alternate</span>

                            <span>
                                <span class="block text-xs font-semibold text-[#172b40]">Pilih foto aset</span>
                                <span class="block text-[11px] text-[#65778a]">PNG atau JPG, maksimal 5MB</span>
                            </span>

                            <input type="file" id="form-foto" accept="image/png,image/jpeg" class="hidden">
                        </label>
                    </div>


                    {{-- TOMBOL FORM --}}
                    <div class="flex items-center gap-2 pt-2">
                        <button
                            type="reset"
                            class="flex-1 h-10 rounded-lg border border-[#e3eaf0] text-[#65778a] text-sm font-semibold hover:bg-[#f5f8fb] transition"
                        >
                            Reset
                        </button>

                        <button
                            type="submit"
                            class="flex-[1.5] h-10 rounded-lg bg-[#07569b] hover:bg-[#073b70] text-white text-sm font-semibold flex items-center justify-center gap-2 transition"
                        >
                            <span class="material-symbols-outlined text-lg">save</span>
                            Simpan Data
                        </button>
                    </div>

                </form>
            </div>
        </aside>

    </div>
</div>

{{-- Memanggil JavaScript halaman Kelola Barang & Ruangan --}}
@push('scripts')
    <script src="{{ asset('js/kelola-barang-ruangan.js') }}"></script>
@endpush

@endsection
