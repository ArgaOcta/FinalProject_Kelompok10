
document.addEventListener('DOMContentLoaded', function () {
    const historyList = document.getElementById('history-items');
    const loading = document.getElementById('history-loading');
    const errorBox = document.getElementById('history-error');
    const errorMessage = document.getElementById('history-error-message');
    const emptyBox = document.getElementById('history-empty');

    const searchInput = document.getElementById('history-search');
    const refreshButton = document.getElementById('history-refresh');
    const retryButton = document.getElementById('history-retry');
    const sortButton = document.getElementById('history-sort');

    const pagination = document.getElementById('history-pagination');
    const paginationInfo = document.getElementById('history-pagination-info');
    const paginationButtons = document.getElementById('history-pagination-buttons');

    let transactions = [];
    let activeFilter = 'all';
    let currentPage = 1;
    let sortNewest = true;

    const perPage = 5;

    const images = {
        'Sony Alpha A7 IV Kit': 'https://lh3.googleusercontent.com/aida-public/AB6AXuCh23qNgLpWpkDOhf5jS_rpAIE-L0yj4RGQ8tRBHmBQIfcQlc-cdI6fy4_kW89wEOLjlGlDqzquarW5dl0pvYYX8SEmHhaRefuktYIFwbDY3E_62Ifb-XC_QVY-vEN5n0kwpHlL084G2eYqU_xOsXwJfyIqdJXsiWbm7JQVmblC5AzlKXlhoGgLMiGXPaRHIb8VNRYjs7isUoO4TPySYhCFrGO_0ugY028qmjPT1dCR',
        'Epson EB-X500 Projector': 'https://lh3.googleusercontent.com/aida-public/AB6AXuD6h63Xpu94UCoPMTVcL4xhGHUPzXxvL4yxoInLrp0lw-QcERRN3heEfnUx3gLWK3NdOd-qI3KPpRLJ7qNYH7VLglRubGY2Xksbfzlt64jTFCCH-WiL_g6iM13U_hPiF9yIZyi8JecKjjhUKbEchEKrTVGvsH9btJt4qK_i6vVMGYor4mijJJbl6LGX5hXS14En19YXN7QmE98OraJOxJejDM8c7yxX6Qwd27SbtSUc',
        'Hollyland Lark M1 Wireless': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDbehwADZma0Hk4nzbaxoK2DJFRVVCLzJY2TpmuTAZSOI6jVl8WBgwJHbpShB-aLrLbxK-O1kyKLayHLHP6-bdZYncc3X5MKknKBxyXgnCVqK9GaD7QRFmFIDcssIgQhXNTafkBijdr0GiykWk104DBtVGxJ0u3CQzOxtym0PXDoXWDSKSYiUwM25CdXxyy1r8nha4PRqHYRAPlEVK1GjjUlIYDookzgUP_5iUmRC4v',
        'MacBook Pro M2 14"': 'https://lh3.googleusercontent.com/aida-public/AB6AXuC2i-WkkrZbTESCPqyeM01KCwIpqjahQFGrYQ5dHkaYZmpE0AJNyA7o3qowfHzdmubVx363HCuAdB95fplSPyz9_C6hoVqx1Jz_0hDZ8tFIywRX4A1T2NJNCzdAugZvYrAN2vvJdUPscCXYS_FuMF7oqGD-pqnxIXwIteP3d-De513ZyNMD2IYt-tJmZhCQhBS7p8BYZN7xZM2QqkuZcwmyX0bxyzHhLnrt8b6wszkk',
        'Auditorium Utama Gd. A': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDyTjodTR4F2eQmAk9yIPJutDJgdWbTmdzkKisoMH-yivA2aXkBNKSmBFw4HDAKszxL1GUEGT2mSoA8-9cQrMJribH5JVEm8LIG2PKpn0mDbxdTs7WWeLbnEbIWH7UYAziAeyJLQoAfMAg2TOuTsY-9CfES9eQqH7jqUA9aazcjl3-K7AngfScANz2bc9SOcfAi9wUlnsQ_cO2O3LHCK3KdFnmD68iWc21rT1sCC2GI',
        'Ruang Rapat Eksekutif': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDcXQpFc_hZuif1kQBkzOzRd4VsY2nffgWum0yUjByAYlPjvqK4Rtmqh-YBkqOQ3KyRgWxxjGErzbzY_FydCMdiOG5YjmNO778yF7_rVXf6T-F6T6GjmzVcP6pr33ucTlrZmCO5_k32YreaYywDrebTj3Mobbf9wojU1cOwHlC03xUkGSjq5hFtOHWsWBvphckCwnoR34RCpI4OUgkONFcz3faQBoisU9icPxEC3fZqFhAN'
    };

    function getToken() {
        return localStorage.getItem('borrowhub_token') ||
            sessionStorage.getItem('borrowhub_token');
    }

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function formatDate(value, includeTime = false) {
        if (!value) return '-';

        const date = new Date(value.replace(' ', 'T'));

        if (Number.isNaN(date.getTime())) return '-';

        const options = {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        };

        if (includeTime) {
            options.hour = '2-digit';
            options.minute = '2-digit';
            options.hour12 = false;
        }

        return new Intl.DateTimeFormat('id-ID', options).format(date);
    }

    function getStatus(status, type, record) {
        if (status === 'pending') {
            return { filter: 'pending', label: 'Menunggu Approval', className: 'pending' };
        }

        if (status === 'approved' || status === 'borrowed') {
            return { filter: 'ongoing', label: 'Disetujui', className: 'approved' };
        }

        if (status === 'overdue') {
            return { filter: 'ongoing', label: 'Terlambat Dikembalikan', className: 'rejected' };
        }

        if (status === 'returned' || status === 'completed') {
            return { filter: 'completed', label: 'Selesai', className: 'approved' };
        }

        if (status === 'rejected' || status === 'cancelled') {
            return { filter: 'rejected', label: status === 'rejected' ? 'Ditolak' : 'Dibatalkan', className: 'neutral' };
        }

        return { filter: 'other', label: status || 'Tidak diketahui', className: 'neutral' };
    }

    function normalizeItem(item) {
        const status = getStatus(item.status, 'item', item);

        return {
            id: item.id,
            type: 'item',
            code: `BRW-${String(item.id).padStart(3, '0')}`,
            name: item.item?.name || 'Barang tidak diketahui',
            category: item.item?.category?.name || 'Barang',
            image: images[item.item?.name] || '',
            location: item.item?.location || 'Lokasi belum tersedia',
            status: item.status,
            statusInfo: status,
            quantity: Number(item.quantity || 1),
            startDate: item.borrow_date,
            endDate: item.expected_return_date,
            purpose: item.notes || '-',
            createdAt: item.created_at
        };
    }

    function normalizeFacility(booking) {
        const status = getStatus(booking.status, 'facility', booking);

        return {
            id: booking.id,
            type: 'facility',
            code: `BKG-${String(booking.id).padStart(3, '0')}`,
            name: booking.facility?.name || 'Ruangan tidak diketahui',
            category: booking.facility?.category?.name || 'Ruangan',
            image: images[booking.facility?.name] || '',
            location: booking.facility?.location || 'Lokasi belum tersedia',
            status: booking.status,
            statusInfo: status,
            quantity: null,
            startDate: booking.start_time,
            endDate: booking.end_time,
            purpose: booking.purpose || '-',
            createdAt: booking.created_at
        };
    }

    async function fetchTransactions() {
        const token = getToken();

        if (!token) {
            throw new Error('Sesi login tidak ditemukan. Silakan login kembali.');
        }

        const headers = {
            Accept: 'application/json',
            Authorization: `Bearer ${token}`
        };

        const [itemResponse, facilityResponse] = await Promise.all([
            fetch('/api/item-borrowings', { headers }),
            fetch('/api/facility-bookings', { headers })
        ]);

        const itemResult = await itemResponse.json();
        const facilityResult = await facilityResponse.json();

        if (!itemResponse.ok) {
            throw new Error(itemResult.message || 'Gagal mengambil riwayat peminjaman barang.');
        }

        if (!facilityResponse.ok) {
            throw new Error(facilityResult.message || 'Gagal mengambil riwayat booking ruangan.');
        }

        const itemData = itemResult.data || [];
        const facilityData = facilityResult.data || [];

        transactions = [
            ...itemData.map(normalizeItem),
            ...facilityData.map(normalizeFacility)
        ];

        transactions.sort((a, b) =>
            new Date(b.createdAt || 0) - new Date(a.createdAt || 0)
        );
    }

    function updateStatistics() {
        const count = filter => transactions.filter(item =>
            item.statusInfo.filter === filter
        ).length;

        const pending = count('pending');
        const ongoing = count('ongoing');
        const completed = count('completed');
        const rejected = count('rejected');
        const overdue = transactions.filter(item =>
            item.status === 'overdue'
        ).length;

        document.getElementById('stat-pending').textContent = pending;
        document.getElementById('stat-ongoing').textContent = ongoing;
        document.getElementById('stat-completed').textContent = completed;
        document.getElementById('stat-overdue').textContent = overdue;

        document.getElementById('count-all').textContent = transactions.length;
        document.getElementById('count-pending').textContent = pending;
        document.getElementById('count-ongoing').textContent = ongoing;
        document.getElementById('count-completed').textContent = completed;
        document.getElementById('count-rejected').textContent = rejected;
    }

    function getFilteredTransactions() {
        const keyword = searchInput.value.toLowerCase().trim();

        return transactions.filter(item => {
            const matchesFilter =
                activeFilter === 'all' ||
                item.statusInfo.filter === activeFilter;

            const searchable = [
                item.code,
                item.name,
                item.category,
                item.location,
                item.purpose
            ].join(' ').toLowerCase();

            return matchesFilter && searchable.includes(keyword);
        }).sort((a, b) => {
            const first = new Date(a.createdAt || 0);
            const second = new Date(b.createdAt || 0);

            return sortNewest ? second - first : first - second;
        });
    }

    function renderCard(item) {
        const image = item.image
            ? `<img class="item-image" src="${item.image}" alt="${escapeHTML(item.name)}">`
            : `<div class="item-image history-image-placeholder"><span class="material-symbols-outlined">${item.type === 'item' ? 'inventory_2' : 'meeting_room'}</span></div>`;

        const dateLabel = item.type === 'item'
            ? `${formatDate(item.startDate)} – ${formatDate(item.endDate)}`
            : `${formatDate(item.startDate, true)} – ${formatDate(item.endDate, true)}`;

        const dateIcon = item.type === 'item' ? 'calendar_today' : 'schedule';
        const quantity = item.type === 'item'
            ? `<span><span class="material-symbols-outlined">inventory_2</span>${item.quantity} Unit</span>`
            : '';

        return `
            <article class="history-card ${item.status === 'overdue' ? 'overdue' : ''}">
                <div class="item-info">
                    ${image}

                    <div class="item-details">
                        <div class="item-tags">
                            <span class="booking-code">#${escapeHTML(item.code)}</span>
                            <span class="category">${escapeHTML(item.category)}</span>
                            <span class="status ${item.statusInfo.className}">
                                ${escapeHTML(item.statusInfo.label)}
                            </span>
                        </div>

                        <h2>${escapeHTML(item.name)}</h2>

                        <div class="item-meta">
                            <span>
                                <span class="material-symbols-outlined">${dateIcon}</span>
                                ${escapeHTML(dateLabel)}
                            </span>

                            ${quantity}

                            <span>
                                <span class="material-symbols-outlined">location_on</span>
                                ${escapeHTML(item.location)}
                            </span>

                            <span>
                                <span class="material-symbols-outlined">assignment</span>
                                ${escapeHTML(item.purpose)}
                            </span>
                        </div>
                    </div>
                </div>
            </article>
        `;
    }

    function renderPagination(total) {
        const totalPages = Math.ceil(total / perPage);

        paginationButtons.innerHTML = '';

        if (totalPages <= 1) {
            pagination.hidden = true;
            return;
        }

        pagination.hidden = false;

        function addButton(label, page, active = false, disabled = false) {
            const button = document.createElement('button');

            button.type = 'button';
            button.textContent = label;

            if (active) button.classList.add('current');
            button.disabled = disabled;

            button.addEventListener('click', function () {
                currentPage = page;
                renderTransactions();
            });

            paginationButtons.appendChild(button);
        }

        addButton('‹', Math.max(1, currentPage - 1), false, currentPage === 1);

        for (let page = 1; page <= totalPages; page++) {
            addButton(String(page), page, page === currentPage);
        }

        addButton('›', Math.min(totalPages, currentPage + 1), false, currentPage === totalPages);
    }

    function renderTransactions() {
        const filtered = getFilteredTransactions();
        const total = filtered.length;

        const totalPages = Math.ceil(total / perPage);

        if (currentPage > totalPages && totalPages > 0) {
            currentPage = totalPages;
        }

        const start = (currentPage - 1) * perPage;
        const visible = filtered.slice(start, start + perPage);

        historyList.innerHTML = visible.map(renderCard).join('');

        emptyBox.hidden = total !== 0;

        if (total === 0) {
            emptyBox.querySelector('p').textContent = transactions.length === 0
                ? 'Pengajuan peminjaman barang dan booking ruangan akan muncul di sini.'
                : 'Tidak ada transaksi yang sesuai dengan pencarian atau filter.';
        }

        paginationInfo.textContent = total === 0
            ? 'Menampilkan 0 transaksi'
            : `Menampilkan ${start + 1}–${Math.min(start + perPage, total)} dari ${total} transaksi`;

        renderPagination(total);
    }

    async function loadHistory() {
        loading.hidden = false;
        errorBox.hidden = true;
        emptyBox.hidden = true;
        historyList.innerHTML = '';
        pagination.hidden = true;

        try {
            await fetchTransactions();
            updateStatistics();
            renderTransactions();
        } catch (error) {
            console.error('Gagal memuat riwayat:', error);
            errorMessage.textContent = error.message;
            errorBox.hidden = false;
        } finally {
            loading.hidden = true;
        }
    }

    document.querySelectorAll('.filter-tab[data-filter]').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.filter-tab').forEach(tab =>
                tab.classList.remove('active')
            );

            this.classList.add('active');
            activeFilter = this.dataset.filter;
            currentPage = 1;

            renderTransactions();
        });
    });

    searchInput.addEventListener('input', function () {
        currentPage = 1;
        renderTransactions();
    });

    refreshButton.addEventListener('click', loadHistory);
    retryButton.addEventListener('click', loadHistory);

    sortButton.addEventListener('click', function () {
        sortNewest = !sortNewest;
        sortButton.innerHTML = `
            ${sortNewest ? 'Terbaru' : 'Terlama'}
            <span class="material-symbols-outlined">expand_more</span>
        `;

        currentPage = 1;
        renderTransactions();
    });

    loadHistory();
});
