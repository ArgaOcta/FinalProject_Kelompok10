
@extends('layouts.admins.admin')

@section('title', 'Kategori - BorrowHub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
@endpush

@section('content')

@php
    // Data kategori contoh untuk tampilan dashboard.
    $categories = [
        [
            'name' => 'Elektronik & Multimedia',
            'code' => 'CAT-ELK-01',
            'type' => 'barang',
            'count' => '18 Aset',
            'location' => 'Rak Lab A-01 s/d A-04',
            'description' => 'Peralatan produksi konten video digital, dokumentasi kegiatan universitas, dan sensor multimedia studio.',
            'icon' => 'devices_other',
            'tags' => ['Kamera Mirrorless', 'Gimbal Stabilizer', 'Tripod Carbon'],
            'updated' => '2 jam lalu',
        ],
        [
            'name' => 'Ruang Rapat Eksekutif',
            'code' => 'CAT-RPT-02',
            'type' => 'ruangan',
            'count' => '4 Ruangan',
            'location' => 'Gedung Rektorat Lt. 3',
            'description' => 'Ruangan formal untuk rapat senat, pimpinan fakultas, serta pertemuan kemitraan institusi eksternal.',
            'icon' => 'meeting_room',
            'tags' => ['Kapasitas 12-20 Kursi', 'Smart Display 75"', 'Polycom VC'],
            'updated' => 'Kemarin',
        ],
        [
            'name' => 'Lab & Workstation',
            'code' => 'CAT-LAB-03',
            'type' => 'barang',
            'count' => '24 Aset',
            'location' => 'Unit Komputasi Terpadu',
            'description' => 'Komputer berperforma tinggi untuk riset pemodelan sains data, laboratorium komputasi grafis, dan machine learning.',
            'icon' => 'computer',
            'tags' => ['MacBook Pro M2', 'iMac 24-inch', 'GPU Rig RTX 4090'],
            'updated' => '3 hari lalu',
        ],
        [
            'name' => 'Aula & Auditorium',
            'code' => 'CAT-AUL-04',
            'type' => 'ruangan',
            'count' => '2 Fasilitas',
            'location' => 'Gedung Serbaguna Kampus',
            'description' => 'Fasilitas berskala besar untuk seminar nasional, wisuda universitas, festival kebudayaan, dan konser musik kampus.',
            'icon' => 'theater_comedy',
            'tags' => ['200-500 Kursi', 'Main Stage & Truss', 'Central AC'],
            'updated' => '5 hari lalu',
        ],
        [
            'name' => 'Audio Visual & Proyektor',
            'code' => 'CAT-AVP-05',
            'type' => 'barang',
            'count' => '12 Aset',
            'location' => 'Gudang Logistik B-12',
            'description' => 'Perangkat proyeksi optik lumens tinggi, layar portabel motorized, dan pointer kendali presentasi kuliah umum.',
            'icon' => 'videocam',
            'tags' => ['Epson 5000 Lumens', 'Tripod Screen 100"', 'Laser Clicker'],
            'updated' => '1 minggu lalu',
        ],
        [
            'name' => 'Perangkat Audio & Wireless',
            'code' => 'CAT-AUD-06',
            'type' => 'barang',
            'count' => '9 Aset',
            'location' => 'Sound Station C-01',
            'description' => 'Sistem tata suara nirkabel, transmitter mikrofon clip-on, mixer analog, dan portable PA system.',
            'icon' => 'mic',
            'tags' => ['Hollyland Lark M2', 'Yamaha MG10XU', 'Shure Wireless'],
            'updated' => '4 hari lalu',
        ],
        [
            'name' => 'Studio Kreatif & Podcast',
            'code' => 'CAT-STU-07',
            'type' => 'ruangan',
            'count' => '3 Ruangan',
            'location' => 'Gedung Multimedia Lt. 2',
            'description' => 'Bilik kedap suara dengan peredam akustik untuk perekaman podcast, sulih suara, dan live stream kampus.',
            'icon' => 'podcasts',
            'tags' => ['Acoustic Treated', 'Godox SL60W RGB', 'Rodecaster Pro'],
            'updated' => '6 hari lalu',
        ],
        [
            'name' => 'Kabel & Aksesoris Tambahan',
            'code' => 'CAT-ACC-08',
            'type' => 'barang',
            'count' => '35 Aset',
            'location' => 'Lemari Aksesoris 04',
            'description' => 'Kabel transmisi HDMI, konverter multiport USB Type-C, dan roll kabel listrik.',
            'icon' => 'cable',
            'tags' => ['HDMI 4K 15m', 'Type-C Hub 8-in-1', 'Roll Kabel 25m'],
            'updated' => 'Hari ini',
        ],
    ];

    $totalCategories = count($categories);
    $totalBarang = collect($categories)->where('type', 'barang')->count();
    $totalRuangan = collect($categories)->where('type', 'ruangan')->count();
@endphp

<div class="kategori-page">

    {{-- Header halaman --}}
    <div class="kategori-heading">
        <div>
            <div class="kategori-eyebrow">
                <span></span>
                SARANA DAN PRASARANA
            </div>

            <h1>Kategori</h1>
            <p>Kelola kategori aset dan fasilitas kampus.</p>
        </div>

        <button type="button" class="kategori-add-btn" onclick="openAddModal()">
            <span class="material-symbols-outlined">add</span>
            Tambah Kategori
        </button>
    </div>

    {{-- Ringkasan kategori --}}
    <div class="kategori-stats">
        <div class="kategori-stat-card">
            <div class="kategori-stat-icon blue">
                <span class="material-symbols-outlined">category</span>
            </div>
            <div>
                <span>Total Kategori</span>
                <strong>{{ $totalCategories }}</strong>
            </div>
        </div>

        <div class="kategori-stat-card">
            <div class="kategori-stat-icon green">
                <span class="material-symbols-outlined">inventory_2</span>
            </div>
            <div>
                <span>Kategori Barang</span>
                <strong>{{ $totalBarang }}</strong>
            </div>
        </div>

        <div class="kategori-stat-card">
            <div class="kategori-stat-icon orange">
                <span class="material-symbols-outlined">meeting_room</span>
            </div>
            <div>
                <span>Kategori Ruangan</span>
                <strong>{{ $totalRuangan }}</strong>
            </div>
        </div>
    </div>

    {{-- Pencarian dan filter --}}
    <div class="kategori-toolbar">
        <div class="kategori-search">
            <span class="material-symbols-outlined">search</span>
            <input
                type="text"
                id="search-input"
                placeholder="Cari nama atau kode kategori..."
                autocomplete="off"
            >
        </div>

        <div class="kategori-filters">
            <button
                type="button"
                class="cat-filter-btn active"
                onclick="filterCategory('all', this)"
            >
                Semua <span>{{ $totalCategories }}</span>
            </button>

            <button
                type="button"
                class="cat-filter-btn"
                onclick="filterCategory('barang', this)"
            >
                Barang <span>{{ $totalBarang }}</span>
            </button>

            <button
                type="button"
                class="cat-filter-btn"
                onclick="filterCategory('ruangan', this)"
            >
                Ruangan <span>{{ $totalRuangan }}</span>
            </button>
        </div>
    </div>

    {{-- Daftar kategori --}}
    <div class="kategori-grid" id="category-grid">

        @foreach ($categories as $category)
            <article class="category-card" data-type="{{ $category['type'] }}">

                <div class="category-card-top">
                    <div class="category-icon {{ $category['type'] }}">
                        <span class="material-symbols-outlined">
                            {{ $category['icon'] }}
                        </span>
                    </div>

                    <span class="category-type {{ $category['type'] }}">
                        {{ ucfirst($category['type']) }}
                    </span>
                </div>

                <div class="category-card-content">
                    <h2>{{ $category['name'] }}</h2>

                    <div class="category-code">
                        <span class="material-symbols-outlined">tag</span>
                        {{ $category['code'] }}
                    </div>

                    <p>{{ $category['description'] }}</p>

                    <div class="category-location">
                        <span class="material-symbols-outlined">location_on</span>
                        {{ $category['location'] }}
                    </div>

                    <div class="category-tags">
                        @foreach ($category['tags'] as $tag)
                            <span>{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="category-card-footer">
                    <div class="category-count">
                        <strong>{{ $category['count'] }}</strong>
                        <span>· Diperbarui {{ $category['updated'] }}</span>
                    </div>

                    <div class="category-actions">
                        <button
                            type="button"
                            aria-label="Edit kategori"
                            title="Edit kategori"
                            onclick="editCategory('{{ $category['code'] }}')"
                        >
                            <span class="material-symbols-outlined">edit</span>
                        </button>

                        <button
                            type="button"
                            class="delete"
                            aria-label="Hapus kategori"
                            title="Hapus kategori"
                            onclick="deleteCategory('{{ $category['code'] }}')"
                        >
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                </div>

            </article>
        @endforeach

    </div>

    {{-- Pesan jika hasil pencarian kosong --}}
    <div class="kategori-empty hidden" id="empty-state">
        <span class="material-symbols-outlined">search_off</span>
        <strong>Kategori tidak ditemukan</strong>
        <p>Coba gunakan kata kunci atau filter yang berbeda.</p>
    </div>

    {{-- Informasi jumlah kategori --}}
    <div class="kategori-bottom">
        <span>
            Menampilkan
            <strong id="visible-count">{{ $totalCategories }}</strong>
            dari
            <strong>{{ $totalCategories }}</strong>
            kategori
        </span>
    </div>

</div>

{{-- Modal tambah kategori --}}
<div class="kategori-modal hidden" id="add-modal">
    <div class="kategori-modal-overlay" onclick="closeAddModal()"></div>

    <div class="kategori-modal-content">
        <div class="kategori-modal-header">
            <div>
                <span>FORM KATEGORI</span>
                <h2>Tambah Kategori</h2>
                <p>Lengkapi informasi kategori baru.</p>
            </div>

            <button type="button" onclick="closeAddModal()" aria-label="Tutup modal">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form id="category-form" onsubmit="handleFormSubmit(event)">

            <div class="kategori-form-group">
                <label>Tipe Kategori</label>

                <div class="kategori-radio-group">
                    <label>
                        <input type="radio" name="entity_type" value="barang" checked>
                        <span>Barang</span>
                    </label>

                    <label>
                        <input type="radio" name="entity_type" value="ruangan">
                        <span>Ruangan</span>
                    </label>
                </div>
            </div>

            <div class="kategori-form-group">
                <label for="category-name">Nama Kategori</label>
                <input
                    type="text"
                    id="category-name"
                    placeholder="Contoh: Drone & Aerial Photography"
                    required
                >
            </div>

            <div class="kategori-form-row">
                <div class="kategori-form-group">
                    <label for="category-code">Kode Kategori</label>
                    <input
                        type="text"
                        id="category-code"
                        placeholder="CAT-DRN-09"
                        required
                    >
                </div>

                <div class="kategori-form-group">
                    <label for="category-storage">Lokasi</label>
                    <input
                        type="text"
                        id="category-storage"
                        placeholder="Lab Kreatif A-10"
                    >
                </div>
            </div>

            <div class="kategori-form-group">
                <label for="category-desc">Deskripsi</label>
                <textarea
                    id="category-desc"
                    rows="3"
                    placeholder="Keterangan singkat kategori..."
                ></textarea>
            </div>

            <div class="kategori-modal-actions">
                <button type="button" class="kategori-cancel-btn" onclick="closeAddModal()">
                    Batal
                </button>

                <button type="submit" class="kategori-submit-btn">
                    <span class="material-symbols-outlined">save</span>
                    Simpan Kategori
                </button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/kategori.js') }}"></script>
@endpush
