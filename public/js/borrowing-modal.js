
document.addEventListener('DOMContentLoaded', function () {
    // Elemen utama modal.
    const backdrop = document.getElementById('borrow-modal-backdrop');
    const form = document.getElementById('borrowing-form');

    if (!backdrop || !form) {
        console.error('Modal tidak ditemukan. Periksa borrowing-modal.blade.php.');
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
    const bookingTime = document.getElementById('booking-time');

    const requestType = document.getElementById('request-type');
    const assetSelectLabel = document.getElementById('asset-select-label');
    const dateLabel = document.getElementById('date-label');
    const submitLabel = document.getElementById('submit-label');
    const rulesInfo = document.getElementById('rules-info');

    let currentType = 'barang';
    let currentLocation = '';

    // Data contoh aset katalog.
    const assets = {
        barang: [
            {
                name: 'Sony Alpha A7 IV Kit',
                location: 'Lab Multimedia · Lt. 2',
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCh23qNgLpWpkDOhf5jS_rpAIE-L0yj4RGQ8tRBHmBQIfcQlc-cdI6fy4_kW89wEOLjlGlDqzquarW5dl0pvYYX8SEmHhaRefuktYIFwbDY3E_62Ifb-XC_QVY-vEN5n0kwpHlL084G2eYqU_xOsXwJfyIqdJXsiWbm7JQVmblC5AzlKXlhoGgLMiGXPaRHIb8VNRYjs7isUoO4TPySYhCFrGO_0ugY028qmjPT1dCR',
                status: '4 Unit tersedia',
                max: 4
            },
            {
                name: 'Epson EB-X500 Projector',
                location: 'Ruang Sarpras Gd. B',
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD6h63Xpu94UCoPMTVcL4xhGHUPzXxvL4yxoInLrp0lw-QcERRN3heEfnUx3gLWK3NdOd-qI3KPpRLJ7qNYH7VLglRubGY2Xksbfzlt64jTFCCH-WiL_g6iM13U_hPiF9yIZyi8JecKjjhUKbEchEKrTVGvsH9btJt4qK_i6vVMGYor4mijJJbl6LGX5hXS14En19YXN7QmE98OraJOxJejDM8c7yxX6Qwd27SbtSUc',
                status: '2 Unit tersedia',
                max: 2
            },
            {
                name: 'Hollyland Lark M1 Wireless',
                location: 'Lab Penyiaran · Lt. 3',
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDbehwADZma0Hk4nzbaxoK2DJFRVVCLzJY2TpmuTAZSOI6jVl8WBgwJHbpShB-aLrLbxK-O1kyKLayHLHP6-bdZYncc3X5MKknKBxyXgnCVqK9GaD7QRFmFIDcssIgQhXNTafkBijdr0GiykWk104DBtVGxJ0u3CQzOxtym0PXDoXWDSKSYiUwM25CdXxyy1r8nha4PRqHYRAPlEVK1GjjUlIYDookzgUP_5iUmRC4v',
                status: '6 Unit tersedia',
                max: 6
            },
            {
                name: 'MacBook Pro M2 14"',
                location: 'Inkubator Bisnis · Lt. 2',
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuC2i-WkkrZbTESCPqyeM01KCwIpqjahQFGrYQ5dHkaYZmpE0AJNyA7o3qowfHzdmubVx363HCuAdB95fplSPyz9_C6hoVqx1Jz_0hDZ8tFIywRX4A1T2NJNCzdAugZvYrAN2vvJdUPscCXYS_FuMF7oqGD-pqnxIXwIteP3d-De513ZyNMD2IYt-tJmZhCQhBS7p8BYZN7xZM2QqkuZcwmyX0bxyzHhLnrt8b6wszkk',
                status: '3 Unit tersedia',
                max: 3
            }
        ],

        ruangan: [
            {
                name: 'Auditorium Utama Gd. A',
                location: 'Gedung Utama · Lt. 1',
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDyTjodTR4F2eQmAk9yIPJutDJgdWbTmdzkKisoMH-yivA2aXkBNKSmBFw4HDAKszxL1GUEGT2mSoA8-9cQrMJribH5JVEm8LIG2PKpn0mDbxdTs7WWeLbnEbIWH7UYAziAeyJLQoAfMAg2TOuTsY-9CfES9eQqH7jqUA9aazcjl3-K7AngfScANz2bc9SOcfAi9wUlnsQ_cO2O3LHCK3KdFnmD68iWc21rT1sCC2GI',
                status: '250 Kursi'
            },
            {
                name: 'Ruang Rapat Eksekutif',
                location: 'Gd. Rektorat · Lt. 3',
                image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDcXQpFc_hZuif1kQBkzOzRd4VsY2nffgWum0yUjByAYlPjvqK4Rtmqh-YBkqOQ3KyRgWxxjGErzbzY_FydCMdiOG5YjmNO778yF7_rVXf6T-GjmzVcP6pr33ucTlrZmCO5_k32YreaYywDrebTj3Mobbf9wojU1cOwHlC03xUkGSjq5hFtOHWsWBvphckCwnoR34RCpI4OUgkONFcz3faQBoisU9icPxEC3fZqFhAN',
                status: '16 Orang'
            },
            {
                name: 'Studio Podcast Gedung B',
                location: 'Gedung B',
                image: '',
                status: 'Tersedia'
            }
        ]
    };

    // Menghasilkan tanggal lokal format YYYY-MM-DD.
    function getToday() {
        const date = new Date();

        return [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0')
        ].join('-');
    }

    // Mengisi dropdown sesuai kategori aset.
    function populateAssets(type, selectedName = '') {
        assetSelect.innerHTML = '';

        assets[type].forEach(asset => {
            const option = document.createElement('option');
            option.value = asset.name;
            option.textContent = asset.name;
            assetSelect.appendChild(option);
        });

        if (selectedName && assets[type].some(asset => asset.name === selectedName)) {
            assetSelect.value = selectedName;
        }

        updateSelectedAsset();
    }

    // Memperbarui ringkasan aset pada modal.
    function updateSelectedAsset() {
        const selected = assets[currentType].find(
            asset => asset.name === assetSelect.value
        );

        if (!selected) return;

        assetTitle.textContent = selected.name;
        assetLocation.textContent = selected.location || currentLocation;
        assetStatus.textContent = selected.status;

        if (selected.image) {
            assetImage.src = selected.image;
            assetImage.alt = selected.name;
            assetImage.hidden = false;
            assetPlaceholder.hidden = true;
        } else {
            assetImage.removeAttribute('src');
            assetImage.hidden = true;
            assetPlaceholder.hidden = false;
        }

        if (currentType === 'barang') {
            quantityInput.max = selected.max;
            quantityInput.value = 1;
            quantityDescription.textContent =
                `Maksimal ${selected.max} unit`;
        }
    }

    // Mengganti isi formulir tanpa menutup modal.
    function switchForm(type, selectedName = '') {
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
        bookingTime.required = type === 'ruangan';

        rulesInfo.hidden = type === 'ruangan';

        submitLabel.textContent =
            type === 'barang' ? 'Kirim Pengajuan' : 'Ajukan Reservasi';

        populateAssets(type, selectedName);

        // Jika tanggal mulai sudah dipilih, pertahankan batas tanggal kembali.
        endDate.min = startDate.value || getToday();
    }

    // Membuka modal dari tombol pada kartu katalog.
    window.openBorrowingModal = function (name, location, type) {
        const normalizedType = String(type).toLowerCase() === 'ruangan'
            ? 'ruangan'
            : 'barang';

        currentLocation = location || '';

        form.reset();

        startDate.min = getToday();
        endDate.min = getToday();

        switchForm(normalizedType, name);

        backdrop.classList.add('show');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');

        const closeButton = document.getElementById('close-modal-btn');
        closeButton.focus();
    };

    // Tab formulir modal.
    tabBarang.addEventListener('click', () => switchForm('barang'));
    tabRuangan.addEventListener('click', () => switchForm('ruangan'));

    // Saat aset pada dropdown berubah.
    assetSelect.addEventListener('change', updateSelectedAsset);

    // Kontrol jumlah unit barang.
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

    // Validasi tanggal pengembalian.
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

    document.getElementById('close-modal-btn').addEventListener('click', closeModal);
    document.getElementById('cancel-modal-btn').addEventListener('click', closeModal);

    // Klik area luar modal untuk menutup.
    backdrop.addEventListener('click', function (event) {
        if (event.target === backdrop) {
            closeModal();
        }
    });

    // Tombol Escape untuk menutup modal.
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && backdrop.classList.contains('show')) {
            closeModal();
        }
    });

    // Simulasi pengiriman pengajuan.
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        if (!form.reportValidity()) return;

        if (startDate.value < getToday()) {
            alert('Tanggal tidak boleh sebelum hari ini.');
            return;
        }

        if (
            currentType === 'barang' &&
            endDate.value < startDate.value
        ) {
            alert('Tanggal pengembalian tidak boleh sebelum tanggal peminjaman.');
            return;
        }

        const selectedName = assetSelect.value;

        if (currentType === 'barang') {
            alert(
                `Pengajuan peminjaman ${selectedName} berhasil disiapkan.\n` +
                `Jumlah: ${quantityInput.value} unit.\n\n` +
                'Ini masih simulasi dan belum disimpan ke database.'
            );
        } else {
            alert(
                `Reservasi ${selectedName} berhasil disiapkan.\n` +
                `Tanggal: ${startDate.value}\n` +
                `Waktu: ${bookingTime.value}\n\n` +
                'Ini masih simulasi dan belum disimpan ke database.'
            );
        }

        closeModal();
    });

    // Kondisi awal formulir.
    switchForm('barang');
});
