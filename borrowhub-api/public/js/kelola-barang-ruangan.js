
/* ==========================================
   KONFIGURASI DAN STATE
========================================== */

const API = '/api';
const token = localStorage.getItem('borrowhub_token') ||
              sessionStorage.getItem('borrowhub_token');

let currentType = 'barang';
let currentCount = 1;
let editingId = null;
let assets = [];
let categories = [];

const $ = id => document.getElementById(id);


/* ==========================================
   HELPER API
========================================== */

async function api(url, options = {}) {
    const response = await fetch(API + url, {
        ...options,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`,
            ...options.headers
        }
    });

    const result = await response.json();

    if (!response.ok) {
        const errors = Object.values(result.errors || {}).flat();
        throw new Error(errors.join('\n') || result.message || 'Terjadi kesalahan API.');
    }

    return result;
}

function getRows(result) {
    return Array.isArray(result) ? result :
        result.data?.data || result.data || [];
}

function notify(message) {
    alert(message);
}

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#39;'
    })[char]);
}


/* ==========================================
   KATEGORI DAN INVENTARIS
========================================== */

async function loadCategories() {
    const result = await api('/categories');
    categories = getRows(result);

    ['form-kategori', 'category-filter'].forEach(id => {
        const select = $(id);
        const first = select.options[0];

        select.innerHTML = '';
        select.appendChild(first);

        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name || category.category_name;
            select.appendChild(option);
        });
    });
}

async function loadAssets() {
    $('assets-list-container').innerHTML =
        '<div class="bg-white border rounded-xl p-8 text-center text-sm text-[#65778a]">Memuat data...</div>';

    try {
        const endpoint = currentType === 'barang' ? '/items' : '/facilities';
        const result = await api(endpoint);

        assets = getRows(result);
        renderAssets();
    } catch (error) {
        $('assets-list-container').innerHTML = '';
        $('empty-state').classList.remove('hidden');
        notify(error.message);
    }
}


/* ==========================================
   RENDER DAN FILTER
========================================== */

function renderAssets() {
    const search = $('search-input').value.toLowerCase();
    const category = $('category-filter').value;
    const status = $('status-filter').value;

    const filtered = assets.filter(asset => {
        const code = asset.item_code || asset.room_code || '';
        const state = currentType === 'barang' ? asset.condition : asset.status;

        return (
            (asset.name || '').toLowerCase().includes(search) ||
            code.toLowerCase().includes(search)
        ) &&
        (!category || String(asset.category_id) === category) &&
        (!status || state === status);
    });

    $('assets-list-container').innerHTML = filtered.map(asset => {
        const item = currentType === 'barang';
        const code = item ? asset.item_code : asset.room_code;
        const state = item ? asset.condition : asset.status;
        const category = asset.category?.name || 'Tanpa kategori';

        const labels = {
            good: 'Baik',
            damaged: 'Rusak',
            maintenance: item ? 'Dalam Perbaikan' : 'Perawatan',
            available: 'Tersedia',
            closed: 'Ditutup'
        };

        const detail = item
            ? `Stok tersedia: ${asset.available_quantity} dari ${asset.total_quantity} unit`
            : `Kapasitas: ${asset.capacity} orang • ${asset.location}`;

        return `
            <div class="bg-white border border-[#e3eaf0] rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs text-[#07569b] font-semibold">${escapeHTML(code)}</p>
                    <h3 class="font-bold text-[#172b40] mt-1">${escapeHTML(asset.name)}</h3>
                    <p class="text-xs text-[#65778a] mt-1">${escapeHTML(category)}</p>
                    <p class="text-xs text-[#65778a] mt-1">${escapeHTML(detail)}</p>
                    <span class="inline-block mt-2 px-2 py-1 rounded text-xs font-semibold bg-[#eaf3fb] text-[#07569b]">
                        ${labels[state] || escapeHTML(state)}
                    </span>
                </div>

                <div class="flex gap-2 shrink-0">
                    <button onclick="editAsset(${asset.id})"
                        class="px-3 py-2 rounded-lg border border-[#e3eaf0] text-xs font-semibold hover:bg-[#f5f8fb]">
                        Edit
                    </button>

                    <button onclick="deleteAsset(${asset.id})"
                        class="px-3 py-2 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100">
                        Hapus
                    </button>
                </div>
            </div>
        `;
    }).join('');

    $('empty-state').classList.toggle('hidden', filtered.length !== 0);
    $('data-information').textContent = `${filtered.length} data ditemukan`;
    $('pagination-information').textContent = `Menampilkan ${filtered.length} data`;

    updateSummary();
}

function updateSummary() {
    const item = currentType === 'barang';

    const ready = assets.filter(asset =>
        item ? asset.condition === 'good' : asset.status === 'available'
    ).length;

    const maintenance = assets.filter(asset =>
        asset.condition === 'maintenance' || asset.status === 'maintenance'
    ).length;

    const other = assets.length - ready - maintenance;

    $('summary-ready').textContent = `${ready} ${item ? 'Baik' : 'Tersedia'}`;
    $('summary-maintenance').textContent = `${maintenance} Perawatan`;
    $('summary-other').textContent = `${other} Lainnya`;
}


/* ==========================================
   PERGANTIAN TIPE DAN STATUS
========================================== */

function setActiveTab(type) {
    currentType = type;
    editingId = null;

    const item = type === 'barang';

    // Sinkronkan radio dan style tab.
    document.querySelector(`[name="asset_type"][value="${type}"]`).checked = true;

    ['barang', 'ruangan'].forEach(name => {
        $(`label-type-${name}`).classList.toggle('active', name === type);
        $(`tab-${name}`).classList.toggle('bg-[#07569b]', name === type);
        $(`tab-${name}`).classList.toggle('text-white', name === type);
        $(`tab-${name}`).classList.toggle('text-[#65778a]', name !== type);
    });

    // Ubah judul dan keterangan.
    $('page-heading').textContent = item ? 'Kelola Barang' : 'Kelola Ruangan';
    $('page-description').textContent = item
        ? 'Kelola data inventaris barang kampus.'
        : 'Kelola data ruangan kampus.';

    $('form-heading').textContent = item ? 'Form Input Barang' : 'Form Input Ruangan';
    $('form-description').textContent = item
        ? 'Tambahkan inventaris barang baru'
        : 'Tambahkan ruangan baru';

    $('label-code').textContent = item ? 'Kode Barang' : 'Kode Ruangan';
    $('label-title').textContent = item ? 'Nama Barang' : 'Nama Ruangan';

    $('location-field').classList.toggle('hidden', item);
    $('form-lokasi').required = !item;

    $('stepper-unit-label').textContent = item ? 'Kuantitas:' : 'Kapasitas Orang:';
    $('search-input').placeholder = item ? 'Cari barang...' : 'Cari ruangan...';

    // Status menyesuaikan tipe.
    const conditions = item
        ? [['good', 'Baik'], ['maintenance', 'Servis'], ['damaged', 'Rusak']]
        : [['available', 'Tersedia'], ['maintenance', 'Perawatan'], ['closed', 'Ditutup']];

    document.querySelectorAll('.condition-option').forEach((label, index) => {
        const [value, text] = conditions[index];
        label.querySelector('input').value = value;
        label.querySelector('span:last-child').textContent = text;
    });

    $('status-filter').innerHTML =
        '<option value="">Semua Status</option>' +
        conditions.map(([value, text]) => `<option value="${value}">${text}</option>`).join('');

    $('category-filter').value = '';
    $('search-input').value = '';

    resetForm();
    loadAssets();
}

function updateConditionStyle() {
    document.querySelectorAll('.condition-option').forEach(label => {
        label.classList.toggle(
            'active',
            label.querySelector('input').checked
        );
    });
}


/* ==========================================
   FORM TAMBAH DAN EDIT
========================================== */

function adjustCount(delta) {
    currentCount = Math.max(1, currentCount + delta);
    $('counter-val').textContent = currentCount;
}

function generateCode() {
    const prefix = currentType === 'barang' ? 'ITM' : 'RM';
    $('form-kode').value = `${prefix}-${Math.floor(100 + Math.random() * 900)}`;
}

function resetForm() {
    $('asset-form').reset();

    // Pertahankan tipe yang sedang aktif.
    document.querySelector(`[name="asset_type"][value="${currentType}"]`).checked = true;

    editingId = null;
    currentCount = 1;

    $('counter-val').textContent = 1;
    $('form-mode-label').textContent = 'Tambah';

    $('save-asset-button').innerHTML =
        '<span class="material-symbols-outlined text-lg">save</span> Simpan Data';

    const defaultStatus = currentType === 'barang' ? 'good' : 'available';
    document.querySelector(`[name="condition"][value="${defaultStatus}"]`).checked = true;

    updateConditionStyle();
}

function editAsset(id) {
    const asset = assets.find(item => item.id === id);
    if (!asset) return;

    editingId = id;

    $('form-kode').value = asset.item_code || asset.room_code;
    $('form-nama').value = asset.name;
    $('form-kategori').value = asset.category_id;

    currentCount = Number(
        currentType === 'barang' ? asset.total_quantity : asset.capacity
    );

    $('counter-val').textContent = currentCount;
    $('form-lokasi').value = asset.location || '';

    const status = currentType === 'barang' ? asset.condition : asset.status;
    const radio = document.querySelector(`[name="condition"][value="${status}"]`);
    if (radio) radio.checked = true;

    $('form-mode-label').textContent = 'Edit';
    $('save-asset-button').innerHTML =
        '<span class="material-symbols-outlined text-lg">save</span> Simpan Perubahan';

    updateConditionStyle();
    scrollToForm();
}

async function handleSaveAsset() {
    const item = currentType === 'barang';
    const status = document.querySelector('[name="condition"]:checked')?.value;

    const payload = {
        [item ? 'item_code' : 'room_code']: $('form-kode').value.trim(),
        name: $('form-nama').value.trim(),
        category_id: Number($('form-kategori').value),
        ...(item
            ? {
                total_quantity: currentCount,
                condition: status
            }
            : {
                capacity: currentCount,
                location: $('form-lokasi').value.trim(),
                status
            })
    };

    // Saat edit barang, pertahankan jumlah stok yang tersedia.
    if (item) {
        const existing = assets.find(asset => asset.id === editingId);
        payload.available_quantity = existing
            ? existing.available_quantity
            : currentCount;
    }

    const endpoint = item ? '/items' : '/facilities';
    const url = editingId ? `${endpoint}/${editingId}` : endpoint;

    try {
        await api(url, {
            method: editingId ? 'PUT' : 'POST',
            body: JSON.stringify(payload)
        });

        notify(editingId ? 'Data berhasil diperbarui.' : 'Data berhasil ditambahkan.');
        resetForm();
        await loadAssets();
    } catch (error) {
        notify(error.message);
    }
}


/* ==========================================
   HAPUS DATA
========================================== */

async function deleteAsset(id) {
    if (!confirm('Yakin ingin menghapus data ini?')) return;

    const endpoint = currentType === 'barang' ? '/items' : '/facilities';

    try {
        await api(`${endpoint}/${id}`, { method: 'DELETE' });
        notify('Data berhasil dihapus.');
        await loadAssets();
    } catch (error) {
        notify(error.message);
    }
}


/* ==========================================
   INISIALISASI
========================================== */

function scrollToForm() {
    $('form-panel').scrollIntoView({ behavior: 'smooth' });
}

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        notify('Sesi admin tidak ditemukan. Silakan login kembali.');
        return;
    }

    try {
        await loadCategories();

        $('asset-form').addEventListener('submit', event => {
            event.preventDefault();
            handleSaveAsset();
        });

        $('search-input').addEventListener('input', renderAssets);
        $('category-filter').addEventListener('change', renderAssets);
        $('status-filter').addEventListener('change', renderAssets);

        document.querySelectorAll('.condition-option input').forEach(radio => {
            radio.addEventListener('change', updateConditionStyle);
        });

        document.querySelectorAll('[name="asset_type"]').forEach(radio => {
            radio.addEventListener('change', () => setActiveTab(radio.value));
        });

        const tab = new URLSearchParams(window.location.search).get('tab');
        setActiveTab(tab === 'ruangan' ? 'ruangan' : 'barang');

    } catch (error) {
        notify(error.message);
    }
});
