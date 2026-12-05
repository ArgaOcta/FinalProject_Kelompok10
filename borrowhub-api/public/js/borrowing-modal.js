
document.addEventListener('DOMContentLoaded', function () {
    const backdrop = document.getElementById('borrow-modal-backdrop');
    const form = document.getElementById('borrowing-form');

    if (!backdrop || !form) {
        console.error('Modal tidak ditemukan.');
        return;
    }

    const tabBarang = document.getElementById('modal-tab-barang');
    const tabRuangan = document.getElementById('modal-tab-ruangan');

    const assetSelect = document.getElementById('asset-select');
    const assetTitle = document.getElementById('modal-asset-title');
    const assetLocation = document.getElementById('modal-asset-location');
    const assetImage = document.getElementById('modal-asset-image');
    const assetPlaceholder = document.getElementById('modal-asset-placeholder');
    const assetStatus = document.getElementById('modal-asset-status');

    const barangFields = document.getElementById('barang-fields');
    const ruanganFields = document.getElementById('ruangan-fields');

    const quantityInput = document.getElementById('unit-count');
    const quantityDescription = document.getElementById('unit-description');

    const startDate = document.getElementById('start-date');
    const endDate = document.getElementById('end-date');
    const endDateGroup = document.getElementById('end-date-group');

    const bookingStartTime = document.getElementById('booking-start-time');
    const bookingEndTime = document.getElementById('booking-end-time');

    const requestType = document.getElementById('request-type');
    const assetSelectLabel = document.getElementById('asset-select-label');
    const dateLabel = document.getElementById('date-label');
    const submitLabel = document.getElementById('submit-label');
    const rulesInfo = document.getElementById('rules-info');
    const purposeSelect = document.getElementById('keperluan-select');

    let currentType = 'barang';
    let currentLocation = '';
    let items = [];
    let facilities = [];
    let isSubmitting = false;

    const assetImages = {
        'Sony Alpha A7 IV Kit': 'https://lh3.googleusercontent.com/aida-public/AB6AXuCh23qNgLpWpkDOhf5jS_rpAIE-L0yj4RGQ8tRBHmBQIfcQlc-cdI6fy4_kW89wEOLjlGlDqzquarW5dl0pvYYX8SEmHhaRefuktYIFwbDY3E_62Ifb-XC_QVY-vEN5n0kwpHlL084G2eYqU_xOsXwJfyIqdJXsiWbm7JQVmblC5AzlKXlhoGgLMiGXPaRHIb8VNRYjs7isUoO4TPySYhCFrGO_0ugY028qmjPT1dCR',
        'Epson EB-X500 Projector': 'https://lh3.googleusercontent.com/aida-public/AB6AXuD6h63Xpu94UCoPMTVcL4xhGHUPzXxvL4yxoInLrp0lw-QcERRN3heEfnUx3gLWK3NdOd-qI3KPpRLJ7qNYH7VLglRubGY2Xksbfzlt64jTFCCH-WiL_g6iM13U_hPiF9yIZyi8JecKjjhUKbEchEKrTVGvsH9btJt4qK_i6vVMGYor4mijJJbl6LGX5hXS14En19YXN7QmE98OraJOxJejDM8c7yxX6Qwd27SbtSUc',
        'Hollyland Lark M1 Wireless': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDbehwADZma0Hk4nzbaxoK2DJFRVVCLzJY2TpmuTAZSOI6jVl8WBgwJHbpShB-aLrLbxK-O1kyKLayHLHP6-bdZYncc3X5MKknKBxyXgnCVqK9GaD7QRFmFIDcssIgQhXNTafkBijdr0GiykWk104DBtVGxJ0u3CQzOxtym0PXDoXWDSKSYiUwM25CdXxyy1r8nha4PRqHYRAPlEVK1GjjUlIYDookzgUP_5iUmRC4v',
        'MacBook Pro M2 14"': 'https://lh3.googleusercontent.com/aida-public/AB6AXuC2i-WkkrZbTESCPqyeM01KCwIpqjahQFGrYQ5dHkaYZmpE0AJNyA7o3qowfHzdmubVx363HCuAdB95fplSPyz9_C6hoVqx1Jz_0hDZ8tFIywRX4A1T2NJNCzdAugZvYrAN2vvJdUPscCXYS_FuMF7oqGD-pqnxIXwIteP3d-De513ZyNMD2IYt-tJmZhCQhBS7p8BYZN7xZM2QqkuZcwmyX0bxyzHhLnrt8b6wszkk',
        'Auditorium Utama Gd. A': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDyTjodTR4F2eQmAk9yIPJutDJgdWbTmdzkKisoMH-yivA2aXkBNKSmBFw4HDAKszxL1GUEGT2mSoA8-9cQrMJribH5JVEm8LIG2PKpn0mDbxdTs7WWeLbnEbIWH7UYAziAeyJLQoAfMAg2TOuTsY-9CfES9eQqH7jqUA9aazcjl3-K7AngfScANz2bc9SOcfAi9wUlnsQ_cO2O3LHCK3KdFnmD68iWc21rT1sCC2GI',
        'Ruang Rapat Eksekutif': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDcXQpFc_hZuif1kQBkzOzRd4VsY2nffgWum0yUjByAYlPjvqK4Rtmqh-YBkqOQ3KyRgWxxjGErzbzY_FydCMdiOG5YjmNO778yF7_rVXf6T-F6T6GjmzVcP6pr33ucTlrZmCO5_k32YreaYywDrebTj3Mobbf9wojU1cOwHlC03xUkGSjq5hFtOHWsWBvphckCwnoR34RCpI4OUgkONFcz3faQBoisU9icPxEC3fZqFhAN'
    };

    function getToday() {
        const date = new Date();

        return [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0')
        ].join('-');
    }

    function getToken() {
        return localStorage.getItem('borrowhub_token') ||
               sessionStorage.getItem('borrowhub_token');
    }

    function getAssets() {
        return currentType === 'barang' ? items : facilities;
    }

    function getSelectedAsset() {
        return getAssets().find(asset =>
            String(asset.id) === String(assetSelect.value)
        );
    }

    function getAssetLocation(asset) {
        return asset.location || currentLocation || 'Lokasi belum tersedia';
    }

    // Mengambil data katalog dari backend.
    async function loadAssets() {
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
                throw new Error('Gagal mengambil data katalog.');
            }

            const itemResult = await itemResponse.json();
            const facilityResult = await facilityResponse.json();

            items = itemResult.data || [];
            facilities = facilityResult.data || [];

        } catch (error) {
            console.error(error);
            alert('Gagal memuat data barang dan ruangan.');
        }
    }

    // Mengisi dropdown berdasarkan ID database.
    function populateAssets(type, selectedId = '') {
        const assets = type === 'barang' ? items : facilities;

        assetSelect.innerHTML = '';

        if (assets.length === 0) {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'Tidak ada data tersedia';
            assetSelect.appendChild(option);
            updateSelectedAsset();
            return;
        }

        assets.forEach(asset => {
            const option = document.createElement('option');

            option.value = asset.id;
            option.textContent = asset.name;

            const unavailable = type === 'barang'
                ? asset.condition !== 'good' || Number(asset.available_quantity) < 1
                : asset.status !== 'available';

            option.disabled = unavailable;

            if (unavailable) {
                option.textContent += ' (Tidak tersedia)';
            }

            assetSelect.appendChild(option);
        });

        if (selectedId && assets.some(asset =>
            String(asset.id) === String(selectedId)
        )) {
            assetSelect.value = String(selectedId);
        }

        if (!assetSelect.value || assetSelect.selectedOptions[0]?.disabled) {
            const firstAvailable = [...assetSelect.options].find(option =>
                option.value && !option.disabled
            );

            assetSelect.value = firstAvailable ? firstAvailable.value : '';
        }

        updateSelectedAsset();
    }

    // Memperbarui informasi aset terpilih.
    function updateSelectedAsset() {
        const selected = getSelectedAsset();

        if (!selected) {
            assetTitle.textContent = 'Tidak ada aset tersedia';
            assetLocation.textContent = '-';
            assetStatus.textContent = 'Tidak tersedia';
            assetImage.hidden = true;
            assetPlaceholder.hidden = false;
            return;
        }

        assetTitle.textContent = selected.name;
        assetLocation.textContent = getAssetLocation(selected);

        if (currentType === 'barang') {
            const available = Number(selected.available_quantity || 0);

            assetStatus.textContent = `${available} Unit tersedia`;

            quantityInput.max = available;
            quantityInput.value = 1;

            quantityDescription.textContent =
                `Maksimal ${available} unit`;
        } else {
            assetStatus.textContent =
                `${selected.capacity} Orang`;

        }

        const image = assetImages[selected.name] || '';

        if (image) {
            assetImage.src = image;
            assetImage.alt = selected.name;
            assetImage.hidden = false;
            assetPlaceholder.hidden = true;
        } else {
            assetImage.removeAttribute('src');
            assetImage.hidden = true;
            assetPlaceholder.hidden = false;
        }
    }

    // Mengganti jenis pengajuan.
    function switchForm(type, selectedId = '') {
        currentType = type;
        requestType.value = type;

        tabBarang.classList.toggle('active', type === 'barang');
        tabRuangan.classList.toggle('active', type === 'ruangan');

        barangFields.hidden = type !== 'barang';
        ruanganFields.hidden = type !== 'ruangan';

        assetSelectLabel.textContent =
            type === 'barang' ? 'Pilih barang' : 'Pilih ruangan';

        dateLabel.textContent =
            type === 'barang' ? 'Tanggal peminjaman' : 'Tanggal reservasi';

        endDateGroup.hidden = type === 'ruangan';

        endDate.required = type === 'barang';

        bookingStartTime.required = type === 'ruangan';
        bookingEndTime.required = type === 'ruangan';

        rulesInfo.hidden = type === 'ruangan';

        submitLabel.textContent =
            type === 'barang' ? 'Kirim Pengajuan' : 'Ajukan Reservasi';

        populateAssets(type, selectedId);

        endDate.min = startDate.value || getToday();
    }

    // Membuka modal dari katalog.
    window.openBorrowingModal = function (name, location, type, id = '') {
        const normalizedType =
            String(type).toLowerCase() === 'ruangan'
                ? 'ruangan'
                : 'barang';

        currentLocation = location || '';

        form.reset();

        startDate.min = getToday();
        endDate.min = getToday();

        switchForm(normalizedType, id);

        backdrop.classList.add('show');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');

        document.getElementById('close-modal-btn').focus();
    };

    // Tab modal.
    tabBarang.addEventListener('click', () => switchForm('barang'));
    tabRuangan.addEventListener('click', () => switchForm('ruangan'));

    assetSelect.addEventListener('change', updateSelectedAsset);

    // Kontrol jumlah barang.
    document.getElementById('unit-inc').addEventListener('click', function () {
        const current = Number(quantityInput.value);
        const max = Number(quantityInput.max);

        if (current < max) {
            quantityInput.value = current + 1;
        }
    });

    document.getElementById('unit-dec').addEventListener('click', function () {
        const current = Number(quantityInput.value);

        if (current > 1) {
            quantityInput.value = current - 1;
        }
    });

    // Validasi tanggal.
    startDate.min = getToday();
    endDate.min = getToday();

    startDate.addEventListener('change', function () {
        endDate.min = this.value || getToday();

        if (endDate.value && endDate.value < this.value) {
            endDate.value = this.value;
        }
    });

    // Menutup modal.
    function closeModal() {
        backdrop.classList.remove('show');
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');

        form.reset();

        startDate.min = getToday();
        endDate.min = getToday();

        switchForm('barang');
    }

    document.getElementById('close-modal-btn')
        .addEventListener('click', closeModal);

    document.getElementById('cancel-modal-btn')
        .addEventListener('click', closeModal);

    backdrop.addEventListener('click', function (event) {
        if (event.target === backdrop) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && backdrop.classList.contains('show')) {
            closeModal();
        }
    });

    // Mengirim pengajuan ke backend.
    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (isSubmitting) return;
        if (!form.reportValidity()) return;

        const token = getToken();

        if (!token) {
            alert('Sesi login tidak ditemukan. Silakan login kembali.');
            return;
        }

        const today = getToday();

        if (startDate.value < today) {
            alert('Tanggal tidak boleh sebelum hari ini.');
            return;
        }

        const selected = getSelectedAsset();

        if (!selected) {
            alert('Silakan pilih aset terlebih dahulu.');
            return;
        }

        let endpoint = '';
        let payload = {};

        if (currentType === 'barang') {
            if (endDate.value < startDate.value) {
                alert('Tanggal pengembalian tidak boleh sebelum tanggal peminjaman.');
                return;
            }

            payload = {
                item_id: Number(selected.id),
                quantity: Number(quantityInput.value),
                borrow_date: startDate.value,
                expected_return_date: endDate.value,
                notes: purposeSelect.value
            };

            endpoint = '/api/item-borrowings';

        } else {
            if (!bookingStartTime.value || !bookingEndTime.value) {
                alert('Silakan isi jam mulai dan jam selesai.');
                return;
            }

            if (bookingEndTime.value <= bookingStartTime.value) {
                alert('Jam selesai harus setelah jam mulai.');
                return;
            }

            payload = {
                facility_id: Number(selected.id),
                start_time: `${startDate.value} ${bookingStartTime.value}:00`,
                end_time: `${startDate.value} ${bookingEndTime.value}:00`,
                purpose: purposeSelect.value
            };

            endpoint = '/api/facility-bookings';
        }

        const submitButton = form.querySelector('button[type="submit"]');

        isSubmitting = true;
        submitButton.disabled = true;
        submitLabel.textContent = 'Mengirim...';

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    Authorization: `Bearer ${token}`
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (!response.ok) {
                let message = result.message || 'Pengajuan gagal dikirim.';

                if (result.errors) {
                    message += '\n' + Object.values(result.errors)
                        .flat()
                        .join('\n');
                }

                throw new Error(message);
            }

            alert(result.message || 'Pengajuan berhasil dikirim.');

            closeModal();

        } catch (error) {
            console.error('Pengajuan gagal:', error);
            alert(error.message || 'Terjadi kesalahan saat mengirim pengajuan.');

        } finally {
            isSubmitting = false;
            submitButton.disabled = false;

            submitLabel.textContent =
                currentType === 'barang'
                    ? 'Kirim Pengajuan'
                    : 'Ajukan Reservasi';
        }
    });

    // Muat katalog saat halaman dibuka.
    loadAssets().then(() => {
        switchForm('barang');
    });
});
