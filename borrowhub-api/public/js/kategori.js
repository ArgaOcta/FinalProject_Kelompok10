
document.addEventListener('DOMContentLoaded', () => {
    // Konfigurasi API dan autentikasi.
    const API = '/api';
    const token =
        localStorage.getItem('borrowhub_token') ||
        sessionStorage.getItem('borrowhub_token');

    const $ = id => document.getElementById(id);

    const grid = $('category-grid');
    const form = $('category-form');
    const modal = $('category-modal');
    const searchInput = $('search-input');

    let categories = [];
    let activeFilter = 'all';
    let editingId = null;

    // Memanggil API dengan token autentikasi.
    async function api(endpoint, options = {}) {
        const response = await fetch(`${API}${endpoint}`, {
            ...options,
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                Authorization: `Bearer ${token}`,
                ...options.headers
            }
        });

        const text = await response.text();
        const result = text ? JSON.parse(text) : {};

        if (!response.ok) {
            const errors = result.errors
                ? Object.values(result.errors).flat().join('\n')
                : '';

            throw new Error(errors || result.message || 'Terjadi kesalahan.');
        }

        return result;
    }

    // Mengamankan teks sebelum dimasukkan ke HTML.
    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    // Mengambil kategori dari database.
    async function loadCategories() {
        $('loading-state').classList.remove('hidden');
        $('empty-state').classList.add('hidden');
        grid.innerHTML = '';

        try {
            const result = await api('/categories');

            categories = Array.isArray(result.data) ? result.data : [];

            updateStatistics();
            renderCategories();
        } catch (error) {
            console.error('Gagal memuat kategori:', error);

            $('empty-state').querySelector('strong').textContent =
                'Gagal memuat kategori';

            $('empty-state').querySelector('p').textContent =
                error.message;

            $('empty-state').classList.remove('hidden');
        } finally {
            $('loading-state').classList.add('hidden');
        }
    }

    // Memperbarui statistik dan jumlah filter.
    function updateStatistics() {
        const totalItems = categories.filter(c => c.type === 'item').length;
        const totalFacilities = categories.filter(c => c.type === 'facility').length;

        $('total-categories').textContent = categories.length;
        $('total-items').textContent = totalItems;
        $('total-facilities').textContent = totalFacilities;
        $('display-total').textContent = categories.length;

        $('filter-all-count').textContent = categories.length;
        $('filter-item-count').textContent = totalItems;
        $('filter-facility-count').textContent = totalFacilities;
    }

    // Menampilkan kategori sesuai pencarian dan filter.
    function renderCategories() {
        const keyword = searchInput.value.toLowerCase().trim();

        const filtered = categories.filter(category => {
            const matchesSearch = category.name.toLowerCase().includes(keyword);
            const matchesFilter =
                activeFilter === 'all' || category.type === activeFilter;

            return matchesSearch && matchesFilter;
        });

        grid.innerHTML = '';
        $('visible-count').textContent = filtered.length;

        $('empty-state').classList.toggle('hidden', filtered.length > 0);

        if (filtered.length === 0) return;

        filtered.forEach(category => {
            const isItem = category.type === 'item';
            const type = isItem ? 'barang' : 'ruangan';
            const label = isItem ? 'Barang' : 'Ruangan';
            const icon = isItem ? 'inventory_2' : 'meeting_room';

            const card = document.createElement('article');
            card.className = 'category-card';
            card.dataset.type = category.type;

            card.innerHTML = `
                <div class="category-card-top">
                    <div class="category-icon ${type}">
                        <span class="material-symbols-outlined">${icon}</span>
                    </div>

                    <span class="category-type ${type}">${label}</span>
                </div>

                <div class="category-card-content">
                    <h2>${escapeHTML(category.name)}</h2>

                    <div class="category-code">
                        <span class="material-symbols-outlined">tag</span>
                        ID Kategori: ${escapeHTML(category.id)}
                    </div>

                    <p>Kategori ${label.toLowerCase()} BorrowHub.</p>
                </div>

                <div class="category-card-footer">
                    <div class="category-count">
                        <strong>${label}</strong>
                        <span>· ID ${escapeHTML(category.id)}</span>
                    </div>

                    <div class="category-actions">
                        <button type="button" title="Edit kategori"
                            data-action="edit" data-id="${Number(category.id)}">
                            <span class="material-symbols-outlined">edit</span>
                        </button>

                        <button type="button" class="delete" title="Hapus kategori"
                            data-action="delete" data-id="${Number(category.id)}">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                </div>
            `;

            grid.appendChild(card);
        });
    }

    // Mengatur filter kategori.
    document.querySelectorAll('.cat-filter-btn').forEach(button => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.filter;

            document.querySelectorAll('.cat-filter-btn').forEach(btn => {
                btn.classList.toggle('active', btn === button);
            });

            renderCategories();
        });
    });

    // Pencarian kategori.
    searchInput.addEventListener('input', renderCategories);

    // Membuka modal tambah kategori.
    function openAddModal() {
        editingId = null;
        form.reset();

        $('modal-title').textContent = 'Tambah Kategori';
        $('modal-description').textContent = 'Lengkapi informasi kategori baru.';
        $('submit-category-btn').innerHTML =
            '<span class="material-symbols-outlined">save</span> Simpan Kategori';

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        setTimeout(() => $('category-name').focus(), 100);
    }

    // Menutup modal.
    function closeModal() {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        form.reset();
        editingId = null;
    }

    $('add-category-btn').addEventListener('click', openAddModal);
    $('close-modal-btn').addEventListener('click', closeModal);
    $('cancel-modal-btn').addEventListener('click', closeModal);
    $('modal-overlay').addEventListener('click', closeModal);

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    // Membuka modal edit dengan data kategori terpilih.
    function editCategory(id) {
        const category = categories.find(c => Number(c.id) === Number(id));
        if (!category) return alert('Kategori tidak ditemukan.');

        editingId = category.id;
        $('category-name').value = category.name;

        const typeInput = document.querySelector(
            `input[name="entity_type"][value="${category.type}"]`
        );

        if (typeInput) typeInput.checked = true;

        $('modal-title').textContent = 'Edit Kategori';
        $('modal-description').textContent = 'Perbarui informasi kategori.';
        $('submit-category-btn').innerHTML =
            '<span class="material-symbols-outlined">save</span> Simpan Perubahan';

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    // Menambah atau memperbarui kategori.
    form.addEventListener('submit', async event => {
        event.preventDefault();

        const name = $('category-name').value.trim();
        const type = document.querySelector(
            'input[name="entity_type"]:checked'
        )?.value;

        if (!name || !type) return alert('Lengkapi data kategori.');

        const button = $('submit-category-btn');
        const previousId = editingId;

        button.disabled = true;
        button.textContent = 'Menyimpan...';

        try {
            await api(
                previousId !== null ? `/categories/${previousId}` : '/categories',
                {
                    method: previousId !== null ? 'PUT' : 'POST',
                    body: JSON.stringify({ name, type })
                }
            );

            alert(previousId !== null
                ? 'Kategori berhasil diperbarui.'
                : 'Kategori berhasil ditambahkan.');

            closeModal();
            await loadCategories();
        } catch (error) {
            console.error(error);
            alert(error.message);
        } finally {
            button.disabled = false;
            button.innerHTML =
                '<span class="material-symbols-outlined">save</span> Simpan Kategori';
        }
    });

    // Menangani tombol edit dan hapus pada kartu.
    grid.addEventListener('click', async event => {
        const button = event.target.closest('[data-action]');
        if (!button) return;

        const id = Number(button.dataset.id);

        if (button.dataset.action === 'edit') {
            editCategory(id);
        }

        if (button.dataset.action === 'delete') {
            const category = categories.find(c => Number(c.id) === id);
            if (!category) return;

            if (!confirm(`Yakin ingin menghapus kategori "${category.name}"?`)) {
                return;
            }

            try {
                await api(`/categories/${id}`, { method: 'DELETE' });
                alert('Kategori berhasil dihapus.');
                await loadCategories();
            } catch (error) {
                console.error(error);
                alert(error.message);
            }
        }
    });

    // Memulai halaman kategori.
    if (!token) {
        $('loading-state').classList.add('hidden');
        alert('Sesi login tidak ditemukan. Silakan login kembali.');
        return;
    }

    loadCategories();
});
