
// =========================================
// KATEGORI - BORROWHUB
// =========================================

// Menyimpan filter kategori yang sedang aktif.
let activeCategoryFilter = 'all';

// Mengambil elemen pencarian.
const searchInput = document.getElementById('search-input');

// Menjalankan filter kategori dan pencarian.
function applyCategoryFilter() {
    const cards = document.querySelectorAll('.category-card');
    const query = searchInput ? searchInput.value.toLowerCase().trim() : '';

    let visibleCount = 0;

    cards.forEach(card => {
        const cardType = card.dataset.type;
        const cardText = card.textContent.toLowerCase();

        const matchesType =
            activeCategoryFilter === 'all' ||
            cardType === activeCategoryFilter;

        const matchesSearch = cardText.includes(query);

        // Kartu ditampilkan jika sesuai filter dan pencarian.
        if (matchesType && matchesSearch) {
            card.classList.remove('hidden');
            visibleCount++;
        } else {
            card.classList.add('hidden');
        }
    });

    // Memperbarui jumlah kategori yang tampil.
    const visibleCountElement = document.getElementById('visible-count');

    if (visibleCountElement) {
        visibleCountElement.textContent = visibleCount;
    }

    // Menampilkan pesan jika tidak ada kategori ditemukan.
    const emptyState = document.getElementById('empty-state');

    if (emptyState) {
        emptyState.classList.toggle('hidden', visibleCount !== 0);
    }
}

// Mengatur filter berdasarkan tipe kategori.
function filterCategory(type, btnElement) {
    activeCategoryFilter = type;

    // Mengubah tampilan tombol filter aktif.
    document.querySelectorAll('.cat-filter-btn').forEach(button => {
        button.classList.remove('active');
    });

    btnElement.classList.add('active');

    applyCategoryFilter();
}

// Menjalankan pencarian secara langsung.
if (searchInput) {
    searchInput.addEventListener('input', applyCategoryFilter);
}

// Membuka modal tambah kategori.
function openAddModal() {
    const modal = document.getElementById('add-modal');

    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        const nameInput = document.getElementById('category-name');

        if (nameInput) {
            setTimeout(() => nameInput.focus(), 100);
        }
    }
}

// Menutup modal tambah kategori.
function closeAddModal() {
    const modal = document.getElementById('add-modal');

    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

// Menutup modal menggunakan tombol Escape.
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeAddModal();
    }
});

// Menangani pengiriman form kategori.
function handleFormSubmit(event) {
    event.preventDefault();

    // Mengambil data dari form.
    const categoryName = document.getElementById('category-name').value.trim();
    const categoryCode = document.getElementById('category-code').value.trim();

    if (!categoryName || !categoryCode) {
        alert('Nama dan kode kategori wajib diisi.');
        return;
    }

    // Data belum disimpan ke database.
    alert('Form kategori berhasil divalidasi. Fitur penyimpanan database belum dihubungkan.');

    document.getElementById('category-form').reset();
    closeAddModal();
}

// Aksi edit kategori.
function editCategory(code) {
    alert('Kategori dengan kode ' + code + ' dipilih untuk diedit. Fitur edit database belum dihubungkan.');
}

// Aksi hapus kategori.
function deleteCategory(code) {
    const confirmation = confirm(
        'Apakah kamu yakin ingin menghapus kategori ' + code + '?'
    );

    if (confirmation) {
        alert('Fitur hapus database belum dihubungkan.');
    }
}
