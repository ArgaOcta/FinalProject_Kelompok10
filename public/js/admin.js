document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('[data-request-search]');
    const requestCards = Array.from(document.querySelectorAll('[data-request-card]'));
    const filterButtons = Array.from(document.querySelectorAll('[data-status-filter]'));
    const actionMessage = document.querySelector('[data-action-message]');
    const visibleCount = document.querySelector('[data-visible-count]');
    let activeStatus = 'all';

    if (!searchInput || !actionMessage || !visibleCount || requestCards.length === 0) {
        return;
    }

    function applyFilters() {
        const query = searchInput.value.trim().toLowerCase();
        let visible = 0;

        requestCards.forEach(function (card) {
            const matchesStatus = activeStatus === 'all' || card.dataset.status === activeStatus;
            const matchesQuery = card.dataset.search.toLowerCase().includes(query);
            const isVisible = matchesStatus && matchesQuery;

            card.classList.toggle('hidden', !isVisible);
            visible += isVisible ? 1 : 0;
        });

        visibleCount.textContent = query || activeStatus !== 'all'
            ? `Menampilkan ${visible} hasil dari 42 permohonan aktif`
            : 'Menampilkan 5 dari 42 permohonan aktif';
    }

    function updateDetails(card) {
        requestCards.forEach(function (requestCard) {
            const selected = requestCard === card;
            requestCard.classList.toggle('is-selected', selected);
            requestCard.setAttribute('aria-pressed', String(selected));
        });

        const details = {
            '[data-detail-id]': `#${card.dataset.requestId}`,
            '[data-detail-status]': card.dataset.statusLabel,
            '[data-detail-asset]': card.dataset.asset,
            '[data-detail-location]': card.dataset.location,
            '[data-detail-initials]': card.dataset.initials,
            '[data-detail-borrower]': card.dataset.borrower,
            '[data-detail-affiliation]': card.dataset.affiliation,
            '[data-detail-purpose]': card.dataset.purpose,
            '[data-detail-duration]': card.dataset.duration,
            '[data-detail-document]': card.dataset.document,
            '[data-approve-label]': `Setujui Pengajuan #${card.dataset.requestId}`,
        };

        Object.keys(details).forEach(function (selector) {
            const element = document.querySelector(selector);
            if (element) {
                element.textContent = details[selector];
            }
        });

        const icon = document.querySelector('[data-detail-icon]');
        if (icon) {
            icon.textContent = card.dataset.icon;
        }

        const equipmentList = document.querySelector('[data-detail-equipment]');
        if (equipmentList) {
            equipmentList.replaceChildren();
            card.dataset.equipment.split('|').forEach(function (equipment) {
                const item = document.createElement('span');
                item.className = 'rounded-full bg-surface-container-lowest px-2 py-0.5 font-label-sm text-[11px] font-medium text-on-surface';
                item.textContent = equipment;
                equipmentList.appendChild(item);
            });
        }
    }

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            activeStatus = button.dataset.statusFilter;
            filterButtons.forEach(function (filterButton) {
                const active = filterButton === button;
                filterButton.classList.toggle('is-active', active);
                filterButton.setAttribute('aria-pressed', String(active));
            });
            applyFilters();
        });
    });

    searchInput.addEventListener('input', applyFilters);

    requestCards.forEach(function (card) {
        card.addEventListener('click', function () {
            updateDetails(card);
            actionMessage.hidden = true;
        });

        card.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                updateDetails(card);
                actionMessage.hidden = true;
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            searchInput.focus();
        }
    });

    document.querySelector('[data-export-requests]').addEventListener('click', function () {
        const rows = requestCards
            .filter(function (card) {
                return !card.classList.contains('hidden');
            })
            .map(function (card) {
                return [card.dataset.requestId, card.dataset.asset, card.dataset.borrower, card.dataset.statusLabel];
            });

        const escapeCsv = function (value) {
            return `"${String(value).replace(/"/g, '""')}"`;
        };
        const csv = [
            ['Kode', 'Aset / Ruangan', 'Peminjam', 'Status'].map(escapeCsv).join(','),
            ...rows.map(function (row) {
                return row.map(escapeCsv).join(',');
            }),
        ].join('\r\n');
        const file = new Blob([csv], { type: 'text/csv;charset=utf-8' });
        const downloadUrl = URL.createObjectURL(file);
        const link = document.createElement('a');

        link.href = downloadUrl;
        link.download = 'permohonan-borrowhub.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.setTimeout(function () {
            URL.revokeObjectURL(downloadUrl);
        }, 1000);
    });

    document.querySelectorAll('[data-admin-action]').forEach(function (button) {
        button.addEventListener('click', function () {
            const actionNames = {
                approve: 'Persetujuan',
                reject: 'Penolakan',
                revise: 'Permintaan revisi',
                contact: 'Kontak peminjam',
                document: 'Pratinjau dokumen',
                detail: 'Detail permohonan',
            };
            const actionName = actionNames[button.dataset.adminAction];

            actionMessage.textContent = `${actionName} belum terhubung ke backend.`;
            actionMessage.hidden = false;
        });
    });

    document.querySelector('[data-status-filter="all"]').classList.add('is-active');
    applyFilters();
});
