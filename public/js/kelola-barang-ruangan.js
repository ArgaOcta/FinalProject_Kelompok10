
/* ========================================
   JAVASCRIPT KELOLA BARANG & RUANGAN
======================================== */

// Menyimpan tipe inventaris yang sedang aktif.
let currentType = 'barang';

// Menyimpan jumlah unit atau kapasitas.
let currentCount = 5;


// Mengatur jumlah unit atau kapasitas ruangan.
function adjustCount(delta) {
    currentCount = Math.max(1, currentCount + delta);

    const counterDisplay = document.getElementById('counter-val');

    if (counterDisplay) {
        counterDisplay.textContent = currentCount;
    }
}


// Mengubah tampilan form berdasarkan tipe inventaris.
function toggleAssetType(type) {
    currentType = type;

    const labelBarang = document.getElementById('label-type-barang');
    const labelRuangan = document.getElementById('label-type-ruangan');

    const labelTitle = document.getElementById('label-title');
    const labelCode = document.getElementById('label-code');
    const labelStepper = document.getElementById('label-stepper');
    const unitLabel = document.getElementById('stepper-unit-label');

    const codeInput = document.getElementById('form-kode');
    const nameInput = document.getElementById('form-nama');
    const categorySelect = document.getElementById('form-kategori');

    const formHeading = document.getElementById('form-heading');
    const formDescription = document.getElementById('form-description');

    const activeClass = 'flex items-center justify-center gap-2 p-2 rounded-lg border border-[#07569b] bg-[#eaf3fb] text-[#07569b] text-sm font-semibold cursor-pointer';

    const inactiveClass = 'flex items-center justify-center gap-2 p-2 rounded-lg border border-[#e3eaf0] text-[#65778a] text-sm font-medium cursor-pointer';

    if (type === 'ruangan') {
        labelRuangan.className = activeClass;
        labelBarang.className = inactiveClass;

        labelTitle.textContent = 'Nama Fasilitas / Ruangan';
        labelCode.textContent = 'Kode Ruangan';
        labelStepper.textContent = 'Kapasitas Ruangan';
        unitLabel.textContent = 'Daya Tampung:';

        formHeading.textContent = 'Form Input Ruangan';
        formDescription.textContent = 'Tambahkan data fasilitas atau ruangan baru';

        codeInput.value = 'RM-103';
        codeInput.placeholder = 'RM-103';

        nameInput.placeholder = 'Masukkan nama ruangan';

        categorySelect.innerHTML = `
            <option value="Ruang Rapat">Ruang Rapat</option>
            <option value="Aula & Hall">Aula & Hall</option>
        `;

        document.getElementById('page-heading').textContent = 'Kelola Ruangan';
        document.getElementById('page-description').textContent = 'Kelola data fasilitas dan ruangan kampus.';

        document.getElementById('search-input').placeholder = 'Cari kode atau nama ruangan...';

        currentCount = 20;

    } else {
        labelBarang.className = activeClass;
        labelRuangan.className = inactiveClass;

        labelTitle.textContent = 'Nama Barang / Seri Model';
        labelCode.textContent = 'Kode Barang';
        labelStepper.textContent = 'Total Ketersediaan Unit';
        unitLabel.textContent = 'Kuantitas Inventaris:';

        formHeading.textContent = 'Form Input Barang';
        formDescription.textContent = 'Tambahkan data inventaris barang baru';

        codeInput.value = 'ITM-005';
        codeInput.placeholder = 'ITM-005';

        nameInput.placeholder = 'Masukkan nama barang';

        categorySelect.innerHTML = `
            <option value="Elektronik & Multimedia">Elektronik & Multimedia</option>
            <option value="Audio Visual">Audio Visual</option>
            <option value="Lab Workstation">Lab Workstation</option>
        `;

        document.getElementById('page-heading').textContent = 'Kelola Barang';
        document.getElementById('page-description').textContent = 'Kelola data inventaris barang kampus.';

        document.getElementById('search-input').placeholder = 'Cari kode atau nama barang...';

        currentCount = 5;
    }

    document.getElementById('counter-val').textContent = currentCount;

    // Reset pencarian dan filter saat tipe berubah.
    document.getElementById('search-input').value = '';
    document.getElementById('category-filter').value = '';
    document.getElementById('status-filter').value = '';

    // Perbarui daftar sesuai tab yang aktif.
    filterAssets();
}


// Mengganti tab dan menyembunyikan daftar yang tidak aktif.
function setActiveTab(activeId) {
    const tabs = ['tab-barang', 'tab-ruangan'];

    tabs.forEach(id => {
        const tab = document.getElementById(id);

        if (id === activeId) {
            tab.className = 'tab-pill flex items-center gap-2 px-3 py-2 rounded-md text-sm font-semibold bg-[#07569b] text-white transition';
        } else {
            tab.className = 'tab-pill flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium text-[#65778a] hover:text-[#07569b] transition';
        }
    });

    const selectedType = activeId === 'tab-barang' ? 'barang' : 'ruangan';

    // Sesuaikan radio tipe inventaris pada form.
    const selectedRadio = document.querySelector(
        `input[name="asset_type"][value="${selectedType}"]`
    );

    if (selectedRadio) {
        selectedRadio.checked = true;
    }

    toggleAssetType(selectedType);
}


// Memfilter daftar berdasarkan tab, pencarian, kategori, dan status.
function filterAssets() {
    const searchValue = document.getElementById('search-input').value.toLowerCase().trim();

    const categoryValue = document.getElementById('category-filter').value;
    const statusValue = document.getElementById('status-filter').value;

    const assets = document.querySelectorAll('.asset-row');

    let visibleCount = 0;

    assets.forEach(asset => {
        const typeMatch = asset.dataset.type === currentType;
        const categoryMatch = !categoryValue || asset.dataset.category === categoryValue;
        const statusMatch = !statusValue || asset.dataset.status === statusValue;
        const searchMatch = asset.textContent.toLowerCase().includes(searchValue);

        const isVisible = typeMatch && categoryMatch && statusMatch && searchMatch;

        asset.classList.toggle('hidden', !isVisible);

        if (isVisible) {
            visibleCount++;
        }
    });

    // Perbarui informasi jumlah data.
    document.getElementById('data-information').innerHTML =
        `Menampilkan <strong class="text-[#172b40]">${visibleCount}</strong> data ${currentType}`;

    document.getElementById('pagination-information').textContent =
        `Menampilkan ${visibleCount} data ${currentType}`;

    // Tampilkan pesan jika tidak ada data yang sesuai.
    document.getElementById('empty-state').classList.toggle('hidden', visibleCount > 0);
}


// Generate kode inventaris otomatis untuk contoh tampilan.
function generateCode() {
    const codeInput = document.getElementById('form-kode');

    const prefix = currentType === 'barang' ? 'ITM-' : 'RM-';
    const randomNumber = Math.floor(Math.random() * 900) + 100;

    codeInput.value = prefix + randomNumber;
}


// Mengarahkan admin ke bagian form input.
function scrollToForm() {
    const formElement = document.getElementById('form-panel');

    if (formElement) {
        formElement.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

        const nameInput = document.getElementById('form-nama');

        if (nameInput) {
            setTimeout(() => nameInput.focus(), 400);
        }
    }
}


// Menampilkan notifikasi ketika form disimpan.
function handleSaveAsset() {
    const nameInput = document.getElementById('form-nama');
    const codeInput = document.getElementById('form-kode');

    if (!nameInput.value.trim() || !codeInput.value.trim()) {
        return;
    }

    const toast = document.createElement('div');

    toast.className = 'fixed bottom-5 right-5 bg-[#16845b] text-white px-4 py-3 rounded-lg text-sm font-semibold shadow-lg flex items-center gap-2 z-50';

    const icon = document.createElement('span');
    icon.className = 'material-symbols-outlined text-lg';
    icon.textContent = 'check_circle';

    const message = document.createElement('span');
    message.textContent = `Data ${nameInput.value} berhasil disimpan!`;

    toast.appendChild(icon);
    toast.appendChild(message);

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);

    // Reset nama setelah simulasi penyimpanan.
    nameInput.value = '';
}


// Mengatur tampilan pilihan kondisi aset.
function initializeConditionOptions() {
    document.querySelectorAll('.condition-option input').forEach(input => {
        input.addEventListener('change', function () {

            document.querySelectorAll('.condition-option').forEach(option => {
                option.classList.remove(
                    'border-[#16845b]',
                    'bg-[#e5f5ed]',
                    'text-[#16845b]'
                );

                option.classList.add(
                    'border-[#e3eaf0]',
                    'text-[#65778a]'
                );
            });

            const selected = this.closest('.condition-option');

            if (selected) {
                selected.classList.remove(
                    'border-[#e3eaf0]',
                    'text-[#65778a]'
                );

                selected.classList.add(
                    'border-[#16845b]',
                    'bg-[#e5f5ed]',
                    'text-[#16845b]'
                );
            }
        });
    });
}


// Mengatur ulang jumlah ketika form di-reset.
function initializeFormReset() {
    const assetForm = document.getElementById('asset-form');

    assetForm.addEventListener('reset', function () {
        setTimeout(() => {
            currentCount = currentType === 'barang' ? 5 : 20;

            document.getElementById('counter-val').textContent = currentCount;

            // Kembalikan pilihan kondisi ke Baik.
            document.querySelectorAll('.condition-option').forEach(option => {
                option.classList.remove(
                    'border-[#16845b]',
                    'bg-[#e5f5ed]',
                    'text-[#16845b]'
                );

                option.classList.add(
                    'border-[#e3eaf0]',
                    'text-[#65778a]'
                );
            });

            const firstCondition = document.querySelector('.condition-option');

            if (firstCondition) {
                firstCondition.classList.remove(
                    'border-[#e3eaf0]',
                    'text-[#65778a]'
                );

                firstCondition.classList.add(
                    'border-[#16845b]',
                    'bg-[#e5f5ed]',
                    'text-[#16845b]'
                );
            }
        }, 0);
    });
}


// Menyiapkan seluruh event halaman.
function initializeAssetPage() {

    // Event klik tab Barang.
    document.getElementById('tab-barang').addEventListener('click', function () {
        setActiveTab('tab-barang');
    });

    // Event klik tab Ruangan.
    document.getElementById('tab-ruangan').addEventListener('click', function () {
        setActiveTab('tab-ruangan');
    });

    // Event pencarian.
    document.getElementById('search-input').addEventListener('input', filterAssets);

    // Event filter kategori.
    document.getElementById('category-filter').addEventListener('change', filterAssets);

    // Event filter status.
    document.getElementById('status-filter').addEventListener('change', filterAssets);

    // Inisialisasi pilihan kondisi dan reset form.
    initializeConditionOptions();
    initializeFormReset();

    // Membuka tab sesuai parameter URL dari sidebar.
    const params = new URLSearchParams(window.location.search);
    const selectedTab = params.get('tab');

    if (selectedTab === 'ruangan') {
        setActiveTab('tab-ruangan');
    } else {
        setActiveTab('tab-barang');
    }
}


// Jalankan inisialisasi setelah halaman selesai dimuat.
document.addEventListener('DOMContentLoaded', initializeAssetPage);
