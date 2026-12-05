
document.addEventListener('DOMContentLoaded', function () {
    const tabBarang = document.getElementById('catalog-tab-barang');
    const tabRuangan = document.getElementById('catalog-tab-ruangan');
    const searchInput = document.getElementById('catalog-search');
    const catalogGrid = document.getElementById('catalog-grid');
    const emptyMessage = document.getElementById('catalog-empty');
    const resultCount = document.getElementById('catalog-result-count');

    let currentMode = 'barang';
    let items = [];
    let facilities = [];

    // Gambar katalog yang sudah digunakan pada desain sebelumnya.
    const assetImages = {
        'Sony Alpha A7 IV Kit': 'https://lh3.googleusercontent.com/aida-public/AB6AXuCh23qNgLpWpkDOhf5jS_rpAIE-L0yj4RGQ8tRBHmBQIfcQlc-cdI6fy4_kW89wEOLjlGlDqzquarW5dl0pvYYX8SEmHhaRefuktYIFwbDY3E_62Ifb-XC_QVY-vEN5n0kwpHlL084G2eYqU_xOsXwJfyIqdJXsiWbm7JQVmblC5AzlKXlhoGgLMiGXPaRHIb8VNRYjs7isUoO4TPySYhCFrGO_0ugY028qmjPT1dCR',

        'Epson EB-X500 Projector': 'https://lh3.googleusercontent.com/aida-public/AB6AXuD6h63Xpu94UCoPMTVcL4xhGHUPzXxvL4yxoInLrp0lw-QcERRN3heEfnUx3gLWK3NdOd-qI3KPpRLJ7qNYH7VLglRubGY2Xksbfzlt64jTFCCH-WiL_g6iM13U_hPiF9yIZyi8JecKjjhUKbEchEKrTVGvsH9btJt4qK_i6vVMGYor4mijJJbl6LGX5hXS14En19YXN7QmE98OraJOxJejDM8c7yxX6Qwd27SbtSUc',

        'Hollyland Lark M1 Wireless': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDbehwADZma0Hk4nzbaxoK2DJFRVVCLzJY2TpmuTAZSOI6jVl8WBgwJHbpShB-aLrLbxK-O1kyKLayHLHP6-bdZYncc3X5MKknKBxyXgnCVqK9GaD7QRFmFIDcssIgQhXNTafkBijdr0GiykWk104DBtVGxJ0u3CQzOxtym0PXDoXWDSKSYiUwM25CdXxyy1r8nha4PRqHYRAPlEVK1GjjUlIYDookzgUP_5iUmRC4v',

        'MacBook Pro M2 14"': 'https://lh3.googleusercontent.com/aida-public/AB6AXuC2i-WkkrZbTESCPqyeM01KCwIpqjahQFGrYQ5dHkaYZmpE0AJNyA7o3qowfHzdmubVx363HCuAdB95fplSPyz9_C6hoVqx1Jz_0hDZ8tFIywRX4A1T2NJNCzdAugZvYrAN2vvJdUPscCXYS_FuMF7oqGD-pqnxIXwIteP3d-De513ZyNMD2IYt-tJmZhCQhBS7p8BYZN7xZM2QqkuZcwmyX0bxyzHhLnrt8b6wszkk',

        'Auditorium Utama Gd. A': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDyTjodTR4F2eQmAk9yIPJutDJgdWbTmdzkKisoMH-yivA2aXkBNKSmBFw4HDAKszxL1GUEGT2mSoA8-9cQrMJribH5JVEm8LIG2PKpn0mDbxdTs7WWeLbnEbIWH7UYAziAeyJLQoAfMAg2TOuTsY-9CfES9eQqH7jqUA9aazcjl3-K7AngfScANz2bc9SOcfAi9wUlnsQ_cO2O3LHCK3KdFnmD68iWc21rT1sCC2GI',

        'Ruang Rapat Eksekutif': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDcXQpFc_hZuif1kQBkzOzRd4VsY2nffgWum0yUjByAYlPjvqK4Rtmqh-YBkqOQ3KyRgWxxjGErzbzY_FydCMdiOG5YjmNO778yF7_rVXf6T-GjmzVcP6pr33ucTlrZmCO5_k32YreaYywDrebTj3Mobbf9wojU1cOwHlC03xUkGSjq5hFtOHWsWBvphckCwnoR34RCpI4OUgkONFcz3faQBoisU9icPxEC3fZqFhAN'
    };

    // Mengamankan teks sebelum dimasukkan ke HTML.
    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    // Mengambil data barang dan ruangan dari API.
    async function loadCatalog() {
        try {
            const [itemResponse, facilityResponse] = await Promise.all([
                fetch('/api/items', {
                    headers: { Accept: 'application/json' }
                }),
                fetch('/api/facilities', {
                    headers: { Accept: 'application/json' }
                })
            ]);

            if (!itemResponse.ok || !facilityResponse.ok) {
                throw new Error('Gagal mengambil data katalog dari server.');
            }

            const itemResult = await itemResponse.json();
            const facilityResult = await facilityResponse.json();

            items = itemResult.data || [];
            facilities = facilityResult.data || [];

            renderCatalog();
        } catch (error) {
            console.error('Kesalahan katalog:', error);

            catalogGrid.innerHTML = '';
            emptyMessage.classList.remove('hidden');
            emptyMessage.querySelector('strong').textContent =
                'Gagal memuat katalog';
            emptyMessage.querySelector('p').textContent =
                'Periksa koneksi backend dan coba muat ulang halaman.';

            resultCount.textContent = 'Data tidak tersedia';
        }
    }

    // Membuat kartu barang.
    function createItemCard(item) {
        const available = Number(item.available_quantity || 0);
        const image = assetImages[item.name] || '';
        const category = item.category?.name || 'Barang';
        const location = item.location || 'Lokasi belum tersedia';
        const statusClass = available > 0 ? 'available' : 'limited';

        return `
            <article class="asset-card"
                data-asset-card
                data-type="barang"
                data-name="${escapeHTML(item.name)}">

                <div class="asset-image">
                    ${image
                        ? `<img src="${image}" alt="${escapeHTML(item.name)}">`
                        : `<div class="asset-image-placeholder">
                            <span class="material-symbols-outlined">inventory_2</span>
                           </div>`
                    }
                    <span class="availability ${statusClass}">
                        ${available} Unit tersedia
                    </span>
                </div>

                <div class="asset-info">
                    <span class="asset-category">
                        Barang · ${escapeHTML(category)}
                    </span>
                    <h2>${escapeHTML(item.name)}</h2>
                    <p>
                        <span class="material-symbols-outlined">location_on</span>
                        ${escapeHTML(location)}
                    </p>
                </div>

                <button type="button"
                    class="asset-action primary-action"
                    data-select-asset
                    data-id="${item.id}"
                    data-name="${escapeHTML(item.name)}"
                    data-location="${escapeHTML(location)}"
                    data-type="Barang"
                    ${available < 1 ? 'disabled' : ''}>
                    Pinjam
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </article>
        `;
    }

    // Membuat kartu ruangan.
    function createFacilityCard(facility) {
        const image = assetImages[facility.name] || '';
        const category = facility.category?.name || 'Ruangan';
        const available = facility.status === 'available';

        return `
            <article class="asset-card"
                data-asset-card
                data-type="ruangan"
                data-name="${escapeHTML(facility.name)}">

                <div class="asset-image">
                    ${image
                        ? `<img src="${image}" alt="${escapeHTML(facility.name)}">`
                        : `<div class="asset-image-placeholder">
                            <span class="material-symbols-outlined">meeting_room</span>
                           </div>`
                    }
                    <span class="availability ${available ? 'available' : 'limited'}">
                        ${available
                            ? `${facility.capacity} Orang`
                            : 'Tidak tersedia'
                        }
                    </span>
                </div>

                <div class="asset-info">
                    <span class="asset-category">
                        Ruangan · ${escapeHTML(category)}
                    </span>
                    <h2>${escapeHTML(facility.name)}</h2>
                    <p>
                        <span class="material-symbols-outlined">location_on</span>
                        ${escapeHTML(facility.location)}
                    </p>
                </div>

                <button type="button"
                    class="asset-action secondary-action"
                    data-select-asset
                    data-id="${facility.id}"
                    data-name="${escapeHTML(facility.name)}"
                    data-location="${escapeHTML(facility.location)}"
                    data-type="Ruangan"
                    ${!available ? 'disabled' : ''}>
                    Booking
                    <span class="material-symbols-outlined">calendar_today</span>
                </button>
            </article>
        `;
    }

    // Menampilkan katalog sesuai tab dan pencarian.
    function renderCatalog() {
        const keyword = searchInput.value.trim().toLowerCase();

        const source = currentMode === 'barang' ? items : facilities;

        const filtered = source.filter(asset => {
            const category = asset.category?.name || '';
            const location = asset.location || '';

            return (
                asset.name.toLowerCase().includes(keyword) ||
                category.toLowerCase().includes(keyword) ||
                location.toLowerCase().includes(keyword)
            );
        });

        catalogGrid.innerHTML = filtered.map(asset => {
            return currentMode === 'barang'
                ? createItemCard(asset)
                : createFacilityCard(asset);
        }).join('');

        emptyMessage.classList.toggle('hidden', filtered.length !== 0);

        emptyMessage.querySelector('strong').textContent =
            'Aset tidak ditemukan';

        emptyMessage.querySelector('p').textContent =
            'Coba gunakan kata kunci pencarian lainnya.';

        resultCount.textContent =
            `Menampilkan ${filtered.length} ${currentMode === 'barang' ? 'aset' : 'ruangan'}`;
    }

    // Mengubah tab katalog.
    function setMode(mode) {
        currentMode = mode;

        tabBarang.classList.toggle('active', mode === 'barang');
        tabRuangan.classList.toggle('active', mode === 'ruangan');

        renderCatalog();
    }

    tabBarang.addEventListener('click', () => setMode('barang'));
    tabRuangan.addEventListener('click', () => setMode('ruangan'));

    searchInput.addEventListener('input', renderCatalog);

    // Menangani tombol Pinjam dan Booking.
    catalogGrid.addEventListener('click', function (event) {
        const button = event.target.closest('[data-select-asset]');

        if (!button) return;

        if (typeof window.openBorrowingModal !== 'function') {
            console.error('Modal belum siap. Periksa borrowing-modal.js.');
            return;
        }

        window.openBorrowingModal(
            button.dataset.name,
            button.dataset.location,
            button.dataset.type,
            button.dataset.id
        );
    });

    // Kondisi awal.
    setMode('barang');
    loadCatalog();
});
