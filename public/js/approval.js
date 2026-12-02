
// ========================================
// APPROVAL - BORROWHUB
// ========================================

document.addEventListener('DOMContentLoaded', function () {

    const requestItems = document.querySelectorAll('.approval-request');
    const filterButtons = document.querySelectorAll('.approval-filter');
    const searchInput = document.getElementById('approval-search');
    const emptyMessage = document.getElementById('approval-empty');

    let activeFilter = 'all';
    let selectedType = 'normal';

    // Mengambil elemen detail
    const detailElements = {
        ticket: document.getElementById('detail-ticket-id'),
        status: document.getElementById('detail-status-pill'),
        image: document.getElementById('detail-asset-img'),
        title: document.getElementById('detail-asset-title'),
        serial: document.getElementById('detail-asset-sn'),
        location: document.getElementById('detail-asset-loc'),
        initials: document.getElementById('detail-borrower-initials'),
        borrower: document.getElementById('detail-borrower-name'),
        nim: document.getElementById('detail-borrower-nim'),
        duration: document.getElementById('detail-duration'),
        quantity: document.getElementById('detail-qty'),
        purpose: document.getElementById('detail-purpose'),
        timestamp: document.getElementById('detail-timestamp')
    };

    // Mengubah tampilan status pada panel detail
    function updateStatus(status) {
        detailElements.status.textContent = status;
        detailElements.status.className = 'approval-status';

        if (status.toLowerCase().includes('terlambat')) {
            detailElements.status.classList.add('status-late');
        } else if (status.toLowerCase().includes('dipinjam')) {
            detailElements.status.classList.add('status-active');
        } else {
            detailElements.status.classList.add('status-pending');
        }
    }

    // Memperbarui informasi pada panel detail
    function updateDetail(item) {
        detailElements.ticket.textContent = 'Rincian #' + item.dataset.id;
        detailElements.title.textContent = item.dataset.title;
        detailElements.borrower.textContent = item.dataset.borrower;
        detailElements.nim.textContent = item.dataset.nim;
        detailElements.duration.textContent = item.dataset.duration;
        detailElements.quantity.textContent = item.dataset.qty;
        detailElements.purpose.textContent = item.dataset.purpose;
        detailElements.serial.textContent = item.dataset.serial;
        detailElements.location.textContent = item.dataset.location;
        detailElements.initials.textContent = item.dataset.initials;
        detailElements.timestamp.textContent = item.dataset.date;
        detailElements.image.src = item.dataset.image;

        updateStatus(item.dataset.status);

        // Menyesuaikan panel berdasarkan jenis pengajuan
        selectedType = item.dataset.type;

        if (selectedType === 'overdue') {
            switchDetailView('overdue');
        } else {
            switchDetailView('normal');
        }
    }

    // Memilih salah satu pengajuan
    requestItems.forEach(function (item) {
        item.addEventListener('click', function () {

            requestItems.forEach(function (request) {
                request.classList.remove('selected');
            });

            item.classList.add('selected');
            updateDetail(item);
        });
    });

    // Mengatur filter kategori pengajuan
    function filterRequests() {
        const keyword = searchInput.value.toLowerCase();
        let visibleCount = 0;

        requestItems.forEach(function (item) {
            const category = item.dataset.category;
            const searchableText = item.textContent.toLowerCase();

            const matchesCategory =
                activeFilter === 'all' || category === activeFilter;

            const matchesSearch = searchableText.includes(keyword);

            const isVisible = matchesCategory && matchesSearch;

            item.style.display = isVisible ? 'flex' : 'none';

            if (isVisible) {
                visibleCount++;
            }
        });

        emptyMessage.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    // Event filter
    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {

            filterButtons.forEach(function (filter) {
                filter.classList.remove('active');
            });

            button.classList.add('active');
            activeFilter = button.dataset.filter;

            filterRequests();
        });
    });

    // Event pencarian
    searchInput.addEventListener('input', filterRequests);

    // Memilih pengajuan pertama saat halaman dibuka
    const firstRequest = document.querySelector('.approval-request.selected');

    if (firstRequest) {
        updateDetail(firstRequest);
    }

});

// ========================================
// DETAIL VIEW
// ========================================

// Mengganti mode panel detail normal dan keterlambatan
function switchDetailView(mode) {

    const normalButton = document.getElementById('btn-mode-normal');
    const overdueButton = document.getElementById('btn-mode-overdue');

    const normalActions = document.getElementById('actions-normal');
    const overdueActions = document.getElementById('actions-overdue');

    const feeBox = document.getElementById('detail-fee-box');

    if (!normalButton || !overdueButton) return;

    if (mode === 'overdue') {

        normalButton.classList.remove('active');
        overdueButton.classList.add('active');

        normalActions.style.display = 'none';
        overdueActions.style.display = 'flex';
        feeBox.style.display = 'block';

    } else {

        normalButton.classList.add('active');
        overdueButton.classList.remove('active');

        normalActions.style.display = 'flex';
        overdueActions.style.display = 'none';
        feeBox.style.display = 'none';
    }
}

// ========================================
// ACTION BUTTONS
// ========================================

// Simulasi aksi approval.
// Belum terhubung dengan database atau controller Laravel.
function handleApproval(action) {

    const messages = {
        approve: 'Pengajuan berhasil disetujui (simulasi).',
        revision: 'Permintaan revisi berhasil dibuat (simulasi).',
        reject: 'Pengajuan ditolak (simulasi).',
        return: 'Pengembalian berhasil dikonfirmasi (simulasi).',
        reminder: 'Pengingat berhasil dikirim (simulasi).'
    };

    const selectedAction = messages[action];

    if (selectedAction) {
        alert(selectedAction);
    }
}
