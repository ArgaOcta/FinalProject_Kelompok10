
@extends('layouts.admins.admin')

@section('title', 'Kelola Barang & Ruangan - BorrowHub')

@section('content')
<div class="w-full space-y-5">

    {{-- HEADER --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#07569b] mb-1">
                <span class="material-symbols-outlined text-base">inventory_2</span>
                Manajemen Sarana dan Prasarana
            </div>

            <h1 id="page-heading" class="text-2xl font-bold text-[#172b40]">Kelola Barang</h1>
            <p id="page-description" class="text-sm text-[#65778a] mt-1">Kelola data inventaris barang kampus.</p>
        </div>

        <div class="flex flex-wrap gap-2 text-xs">
            <div class="bg-white border border-[#e3eaf0] rounded-lg px-3 py-2">
                <span id="summary-ready">0 Siap Pakai</span>
            </div>
            <div class="bg-white border border-[#e3eaf0] rounded-lg px-3 py-2">
                <span id="summary-maintenance">0 Perawatan</span>
            </div>
            <div class="bg-white border border-[#e3eaf0] rounded-lg px-3 py-2">
                <span id="summary-other">0 Lainnya</span>
            </div>
        </div>
    </section>

    {{-- TAB DAN FILTER --}}
    <section class="bg-white border border-[#e3eaf0] rounded-xl p-4">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">

            <div class="flex items-center gap-1 bg-[#f5f8fb] rounded-lg p-1 w-fit">
                <button type="button" id="tab-barang" onclick="setActiveTab('barang')"
                    class="tab-pill px-3 py-2 rounded-md text-sm font-semibold transition">
                    <span class="material-symbols-outlined text-lg align-middle">inventory_2</span>
                    Barang
                </button>

                <button type="button" id="tab-ruangan" onclick="setActiveTab('ruangan')"
                    class="tab-pill px-3 py-2 rounded-md text-sm font-semibold transition">
                    <span class="material-symbols-outlined text-lg align-middle">meeting_room</span>
                    Ruangan
                </button>
            </div>

            <div class="relative flex-1 xl:max-w-md">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a9aaa]">search</span>
                <input id="search-input" type="text" placeholder="Cari barang..."
                    class="w-full h-10 pl-10 pr-4 rounded-lg border border-[#e3eaf0] text-sm focus:outline-none focus:border-[#07569b]">
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select id="category-filter"
                    class="h-10 px-3 rounded-lg border border-[#e3eaf0] bg-white text-sm">
                    <option value="">Semua Kategori</option>
                </select>

                <select id="status-filter"
                    class="h-10 px-3 rounded-lg border border-[#e3eaf0] bg-white text-sm">
                    <option value="">Semua Status</option>
                </select>

                <button type="button" onclick="scrollToForm()"
                    class="h-10 px-4 rounded-lg bg-[#07569b] hover:bg-[#073b70] text-white text-sm font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">add</span>
                    Tambah Data
                </button>
            </div>
        </div>
    </section>

    {{-- DAFTAR DAN FORM --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

        <section class="xl:col-span-8 space-y-3">
            <p id="data-information" class="text-sm text-[#65778a]">Memuat data...</p>

            <div id="assets-list-container" class="space-y-2">
                <div class="bg-white border border-[#e3eaf0] rounded-xl p-8 text-center text-sm text-[#65778a]">
                    Memuat inventaris...
                </div>
            </div>

            <div id="empty-state" class="hidden bg-white border border-dashed border-[#cbd7e1] rounded-xl p-8 text-center">
                <span class="material-symbols-outlined text-4xl text-[#aab5bf]">inventory_2</span>
                <p class="text-sm font-semibold text-[#172b40] mt-2">Data tidak ditemukan</p>
                <p class="text-xs text-[#65778a] mt-1">Coba gunakan kata kunci atau filter lainnya.</p>
            </div>

            <p id="pagination-information" class="text-xs text-[#65778a]"></p>
        </section>

        {{-- FORM --}}
        <aside id="form-panel" class="xl:col-span-4">
            <div class="bg-white border border-[#e3eaf0] rounded-xl overflow-hidden">

                <div class="px-4 py-3 border-b border-[#e3eaf0] flex items-center justify-between">
                    <div>
                        <h3 id="form-heading" class="text-base font-bold text-[#172b40]">Form Input Barang</h3>
                        <p id="form-description" class="text-xs text-[#65778a] mt-0.5">Tambahkan barang baru</p>
                    </div>
                    <span id="form-mode-label" class="text-xs font-semibold px-2.5 py-1 rounded-md bg-[#eaf3fb] text-[#07569b]">Tambah</span>
                </div>

                <form id="asset-form" class="p-4 space-y-3">

                    {{-- TIPE --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#172b40] mb-1.5">Tipe Inventaris</label>

                        <div class="grid grid-cols-2 gap-2">
                            <label id="label-type-barang" class="type-option">
                                <input type="radio" name="asset_type" value="barang" checked class="hidden">
                                <span class="material-symbols-outlined text-lg">inventory_2</span>
                                Barang
                            </label>

                            <label id="label-type-ruangan" class="type-option">
                                <input type="radio" name="asset_type" value="ruangan" class="hidden">
                                <span class="material-symbols-outlined text-lg">meeting_room</span>
                                Ruangan
                            </label>
                        </div>
                    </div>

                    {{-- KODE --}}
                    <div>
                        <div class="flex justify-between mb-1.5">
                            <label id="label-code" class="text-xs font-semibold text-[#172b40]">Kode Barang</label>
                            <button type="button" onclick="generateCode()" class="text-xs font-semibold text-[#07569b]">Generate Otomatis</button>
                        </div>

                        <input id="form-kode" type="text" required placeholder="ITM-001"
                            class="w-full h-10 px-3 rounded-lg border border-[#e3eaf0] text-sm focus:outline-none focus:border-[#07569b]">
                    </div>

                    {{-- NAMA --}}
                    <div>
                        <label id="label-title" class="block text-xs font-semibold text-[#172b40] mb-1.5">Nama Barang</label>
                        <input id="form-nama" type="text" required placeholder="Masukkan nama barang"
                            class="w-full h-10 px-3 rounded-lg border border-[#e3eaf0] text-sm focus:outline-none focus:border-[#07569b]">
                    </div>

                    {{-- KATEGORI --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#172b40] mb-1.5">Kategori</label>
                        <select id="form-kategori" required class="w-full h-10 px-3 rounded-lg border border-[#e3eaf0] bg-white text-sm">
                            <option value="">Pilih Kategori</option>
                        </select>
                    </div>

                    {{-- JUMLAH / KAPASITAS --}}
                    <div>
                        <label id="label-stepper" class="block text-xs font-semibold text-[#172b40] mb-1.5">Jumlah Unit</label>
                        <div class="flex items-center justify-between border border-[#e3eaf0] rounded-lg p-2">
                            <span id="stepper-unit-label" class="text-xs text-[#65778a]">Kuantitas:</span>

                            <div class="flex items-center gap-3">
                                <button type="button" onclick="adjustCount(-1)" class="w-7 h-7 rounded-md bg-[#f5f8fb] text-[#07569b]">−</button>
                                <span id="counter-val" class="text-sm font-bold w-5 text-center">1</span>
                                <button type="button" onclick="adjustCount(1)" class="w-7 h-7 rounded-md bg-[#f5f8fb] text-[#07569b]">+</button>
                            </div>
                        </div>
                    </div>

                    {{-- LOKASI --}}
                    <div id="location-field" class="hidden">
                        <label class="block text-xs font-semibold text-[#172b40] mb-1.5">Lokasi Penempatan</label>
                        <input id="form-lokasi" type="text" placeholder="Contoh: Gedung A Lantai 2"
                            class="w-full h-10 px-3 rounded-lg border border-[#e3eaf0] text-sm focus:outline-none focus:border-[#07569b]">
                    </div>

                    {{-- STATUS --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#172b40] mb-1.5">Status / Kondisi</label>
                        <div id="condition-options" class="grid grid-cols-3 gap-2">

                            <label class="condition-option">
                                <input type="radio" name="condition" value="good" checked class="hidden">
                                <span class="material-symbols-outlined">verified</span>
                                <span>Baik</span>
                            </label>

                            <label class="condition-option">
                                <input type="radio" name="condition" value="maintenance" class="hidden">
                                <span class="material-symbols-outlined">build</span>
                                <span>Servis</span>
                            </label>

                            <label class="condition-option">
                                <input type="radio" name="condition" value="damaged" class="hidden">
                                <span class="material-symbols-outlined">dangerous</span>
                                <span>Rusak</span>
                            </label>
                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex items-center gap-2 pt-2">
                        <button type="button" onclick="resetForm()"
                            class="flex-1 h-10 rounded-lg border border-[#e3eaf0] text-[#65778a] text-sm font-semibold hover:bg-[#f5f8fb]">
                            Reset
                        </button>

                        <button id="save-asset-button" type="submit"
                            class="flex-[1.5] h-10 rounded-lg bg-[#07569b] hover:bg-[#073b70] text-white text-sm font-semibold flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-lg">save</span>
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </aside>
    </div>
</div>

{{-- STYLE KOMPONEN FORM --}}
<style>
    .type-option {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px;
        border: 1px solid #e3eaf0;
        border-radius: 8px;
        color: #65778a;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
    }

    .type-option.active {
        border-color: #07569b;
        background: #eaf3fb;
        color: #07569b;
        font-weight: 600;
    }

    .condition-option {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        padding: 9px 4px;
        border: 1px solid #e3eaf0;
        border-radius: 8px;
        color: #65778a;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .condition-option.active {
        border-color: #16845b;
        background: #e5f5ed;
        color: #16845b;
    }
</style>

@push('scripts')
    <script src="{{ asset('js/kelola-barang-ruangan.js') }}"></script>
@endpush
@endsection
