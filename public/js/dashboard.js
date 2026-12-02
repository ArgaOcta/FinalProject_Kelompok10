
document.addEventListener('DOMContentLoaded', function () {
    const tabBarang = document.getElementById('catalog-tab-barang');
    const tabRuangan = document.getElementById('catalog-tab-ruangan');
    const searchInput = document.getElementById('catalog-search');
    const cards = document.querySelectorAll('[data-asset-card]');
    const emptyMessage = document.getElementById('catalog-empty');
    const resultCount = document.getElementById('catalog-result-count');

    let currentMode = 'barang';

    // Menampilkan aset berdasarkan tab dan kata pencarian.
    function filterCatalog() {
        const keyword = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach(card => {
            const type = card.dataset.type;
            const name = card.dataset.name.toLowerCase();
            const text = card.textContent.toLowerCase();

            const matchesType = type === currentMode;
            const matchesSearch = name.includes(keyword) || text.includes(keyword);
            const isVisible = matchesType && matchesSearch;

            card.hidden = !isVisible;

            if (isVisible) visibleCount++;
        });

        emptyMessage.classList.toggle('hidden', visibleCount !== 0);
        resultCount.textContent = `Menampilkan ${visibleCount} aset`;
    }

    // Mengubah tab katalog Barang dan Ruangan.
    function setMode(mode) {
        currentMode = mode;

        tabBarang.classList.toggle('active', mode === 'barang');
        tabRuangan.classList.toggle('active', mode === 'ruangan');

        filterCatalog();
    }

    tabBarang.addEventListener('click', () => setMode('barang'));
    tabRuangan.addEventListener('click', () => setMode('ruangan'));
    searchInput.addEventListener('input', filterCatalog);

    // Fungsi ini dipanggil oleh tombol Pinjam dan Booking pada kartu.
    window.selectAsset = function (name, location, type) {
        if (typeof window.openBorrowingModal !== 'function') {
            console.error('Modal belum siap. Periksa borrowing-modal.js.');
            return;
        }

        window.openBorrowingModal(name, location, type);
    };

    // Kondisi awal katalog.
    setMode('barang');
});
