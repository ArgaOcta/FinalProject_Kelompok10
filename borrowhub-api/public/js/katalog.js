
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('catalog-search');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const assetCards = document.querySelectorAll('.asset-card');
    const emptyMessage = document.getElementById('empty-catalog');

    let activeCategory = 'semua';

    // Menjalankan filter berdasarkan kategori dan kata kunci.
    function filterCatalog() {
        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        assetCards.forEach(card => {
            const category = card.dataset.category;
            const name = card.dataset.name.toLowerCase();

            const matchesCategory =
                activeCategory === 'semua' || category === activeCategory;

            const matchesSearch = name.includes(keyword);

            const isVisible = matchesCategory && matchesSearch;

            card.hidden = !isVisible;

            if (isVisible) visibleCount++;
        });

        emptyMessage.hidden = visibleCount > 0;
    }

    // Mengganti kategori katalog.
    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            filterButtons.forEach(item => item.classList.remove('active'));

            this.classList.add('active');
            activeCategory = this.dataset.filter;

            filterCatalog();
        });
    });

    // Pencarian aset.
    searchInput.addEventListener('input', filterCatalog);
});
