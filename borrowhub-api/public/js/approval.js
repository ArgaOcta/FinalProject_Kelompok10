
// ========================================
// APPROVAL - BORROWHUB
// ========================================

document.addEventListener('DOMContentLoaded', () => {

    const API = '/api';
    const token = localStorage.getItem('borrowhub_token') ||
                  sessionStorage.getItem('borrowhub_token');

    const list = document.getElementById('approval-request-list');
    const search = document.getElementById('approval-search');
    const empty = document.getElementById('approval-empty');

    let requests = [];
    let selected = null;
    let filter = 'all';

    // ========================================
    // HELPER
    // ========================================

    const el = id => document.getElementById(id);

    const escapeHTML = value => String(value ?? '-').replace(/[&<>"']/g, char => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#039;'
    })[char]);

    const date = value => value
        ? new Date(value).toLocaleDateString('id-ID', {
            day: '2-digit', month: 'short', year: 'numeric'
        })
        : '-';

    const initials = name => (name || 'User')
        .split(' ').slice(0, 2).map(word => word[0]).join('').toUpperCase();

    const statusLabel = status => ({
        pending: 'Menunggu',
        approved: 'Disetujui',
        borrowed: 'Sedang Dipinjam',
        overdue: 'Terlambat',
        returned: 'Dikembalikan',
        rejected: 'Ditolak',
        completed: 'Selesai',
        cancelled: 'Dibatalkan'
    })[status] || status;

    const statusClass = status =>
        status === 'overdue' ? 'status-late' :
        ['approved', 'borrowed'].includes(status) ? 'status-active' :
        'status-pending';

    // ========================================
    // API
    // ========================================

    async function api(url, method = 'GET') {
        const response = await fetch(API + url, {
            method,
            headers: {
                Accept: 'application/json',
                Authorization: `Bearer ${token}`
            }
        });

        const result = await response.json();

        if (!response.ok) throw new Error(result.message || 'Request gagal.');

        return result.data;
    }

    // ========================================
    // MEMUAT DATA
    // ========================================

    async function loadData() {
        if (!token) {
            alert('Silakan login kembali.');
            return;
        }

        try {
            const [items, rooms] = await Promise.all([
                api('/item-borrowings'),
                api('/facility-bookings')
            ]);

            requests = [
                ...items.map(item => ({
                    ...item,
                    type: 'barang',
                    asset: item.item,
                    title: item.item?.name || 'Barang',
                    borrower: item.user?.name || 'Pengguna',
                    nim: item.user?.nim || item.user?.email || '-',
                    quantity: `${item.quantity} Unit`,
                    purpose: item.notes || '-',
                    start: item.borrow_date,
                    end: item.expected_return_date,
                    code: item.item?.item_code || '-'
                })),

                ...rooms.map(room => ({
                    ...room,
                    type: 'ruangan',
                    asset: room.facility,
                    title: room.facility?.name || 'Ruangan',
                    borrower: room.user?.name || 'Pengguna',
                    nim: room.user?.nim || room.user?.email || '-',
                    quantity: 'Booking Ruangan',
                    purpose: room.purpose || '-',
                    start: room.start_time,
                    end: room.end_time,
                    code: room.facility?.facility_code || '-'
                }))
            ].sort((a, b) =>
                new Date(b.created_at || b.start) -
                new Date(a.created_at || a.start)
            );

            updateStats();
            renderList();

            if (requests.length) selectRequest(requests[0].type, requests[0].id);
            else clearDetail();

        } catch (error) {
            console.error(error);
            list.innerHTML = `<p style="padding:20px;color:#c43d3d">${escapeHTML(error.message)}</p>`;
        }
    }

    // ========================================
    // STATISTIK
    // ========================================

    function updateStats() {
        const pending = requests.filter(r => r.status === 'pending').length;
        const active = requests.filter(r =>
            r.type === 'barang' && ['approved', 'borrowed'].includes(r.status)
        ).length;
        const overdue = requests.filter(r =>
            r.type === 'barang' && r.status === 'overdue'
        ).length;

        el('stat-pending').innerHTML = `${pending} <small>Pengajuan</small>`;
        el('stat-active').innerHTML = `${active} <small>Aset Aktif</small>`;
        el('stat-overdue').innerHTML = `${overdue} <small>Denda Berjalan</small>`;

        el('approval-total').textContent = `${requests.length} Pengajuan`;

        el('filter-all-count').textContent = requests.length;
        el('filter-barang-count').textContent =
            requests.filter(r => r.type === 'barang').length;
        el('filter-ruangan-count').textContent =
            requests.filter(r => r.type === 'ruangan').length;
        el('filter-pengembalian-count').textContent =
            requests.filter(r => r.type === 'barang' &&
                ['approved', 'borrowed', 'overdue'].includes(r.status)).length;
    }

    // ========================================
    // DAFTAR DAN FILTER
    // ========================================

    function renderList() {
        const keyword = search.value.toLowerCase();

        const filtered = requests.filter(r => {
            const categoryMatch =
                filter === 'all' ||
                (filter === 'barang' && r.type === 'barang') ||
                (filter === 'ruangan' && r.type === 'ruangan') ||
                (filter === 'pengembalian' && r.type === 'barang' &&
                    ['approved', 'borrowed', 'overdue'].includes(r.status));

            const searchMatch = [
                r.title, r.borrower, r.nim, r.id
            ].join(' ').toLowerCase().includes(keyword);

            return categoryMatch && searchMatch;
        });

        list.innerHTML = '';
        empty.style.display = filtered.length ? 'none' : 'block';

        filtered.forEach(r => {
            const button = document.createElement('button');
            button.className = 'approval-request';
            button.dataset.type = r.type;
            button.dataset.id = r.id;

            if (selected?.type === r.type && selected?.id === r.id) {
                button.classList.add('selected');
            }

            button.innerHTML = `
                <div class="approval-request-info">
                    <div class="approval-request-top">
                        <span class="approval-ticket">#${r.type === 'barang' ? 'BRW' : 'FAC'}-${r.id}</span>
                        <span class="approval-status ${statusClass(r.status)}">${statusLabel(r.status)}</span>
                    </div>
                    <h3>${escapeHTML(r.title)}</h3>
                    <p>${escapeHTML(r.borrower)}</p>
                    <div class="approval-request-meta">
                        <span>
                            <span class="material-symbols-outlined">calendar_today</span>
                            ${date(r.start)}
                        </span>
                        <span>
                            <span class="material-symbols-outlined">inventory_2</span>
                            ${escapeHTML(r.quantity)}
                        </span>
                    </div>
                </div>
            `;

            button.addEventListener('click', () => selectRequest(r.type, r.id));
            list.appendChild(button);
        });
    }

    document.querySelectorAll('.approval-filter').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.approval-filter').forEach(b =>
                b.classList.remove('active')
            );

            button.classList.add('active');
            filter = button.dataset.filter;
            renderList();
        });
    });

    search.addEventListener('input', renderList);

    // ========================================
    // DETAIL
    // ========================================

    function selectRequest(type, id) {
        selected = requests.find(r => r.type === type && r.id === id);
        if (!selected) return;

        renderList();

        const r = selected;
        const room = r.type === 'ruangan';
        const overdue = r.status === 'overdue';

        el('detail-ticket-id').textContent =
            `Rincian #${room ? 'FAC' : 'BRW'}-${r.id}`;

        el('detail-status-pill').textContent = statusLabel(r.status);
        el('detail-status-pill').className =
            `approval-status ${statusClass(r.status)}`;

        el('detail-asset-title').textContent = r.title;
        el('detail-asset-sn').textContent = r.code;
        el('detail-asset-loc').textContent = r.asset?.location || '-';

        el('detail-borrower-name').textContent = r.borrower;
        el('detail-borrower-nim').textContent = r.nim;
        el('detail-borrower-initials').textContent = initials(r.borrower);

        el('detail-duration').textContent = room
            ? 'Booking Ruangan'
            : `${Math.max(1, Math.ceil(
                (new Date(r.end) - new Date(r.start)) / 86400000
            ))} Hari`;

        el('detail-qty').textContent = r.quantity;
        el('detail-purpose').textContent = r.purpose;
        el('detail-timestamp').textContent = `${date(r.start)} – ${date(r.end)}`;

        const image = r.asset?.image_url || r.asset?.image;
        el('detail-asset-img').src = image || '';
        el('detail-asset-img').style.display = image ? '' : 'none';

        el('detail-fee-box').style.display = overdue ? 'block' : 'none';

        const pending = r.status === 'pending';
        const canReturn = !room &&
            ['approved', 'borrowed', 'overdue'].includes(r.status);
        const canComplete = room && r.status === 'approved';

        el('actions-normal').style.display = pending ? 'flex' : 'none';
        el('actions-overdue').style.display =
            canReturn || canComplete ? 'flex' : 'none';

        const returnButton = el('actions-overdue').querySelector(
            'button[onclick*="return"]'
        );

        returnButton.innerHTML = room
            ? '<span class="material-symbols-outlined">event_available</span> Selesaikan Booking'
            : '<span class="material-symbols-outlined">assignment_turned_in</span> Konfirmasi Pengembalian';

        const reminder = el('actions-overdue').querySelector(
            'button[onclick*="reminder"]'
        );

        reminder.style.display = overdue ? '' : 'none';

        switchDetailView(canReturn || canComplete ? 'overdue' : 'normal');
    }

    function clearDetail() {
        selected = null;

        [
            'detail-ticket-id', 'detail-asset-title', 'detail-asset-sn',
            'detail-asset-loc', 'detail-borrower-name', 'detail-borrower-nim',
            'detail-borrower-initials', 'detail-duration', 'detail-qty',
            'detail-purpose', 'detail-timestamp'
        ].forEach(id => el(id).textContent = '-');

        el('detail-asset-img').style.display = 'none';
        el('detail-fee-box').style.display = 'none';
        el('actions-normal').style.display = 'none';
        el('actions-overdue').style.display = 'none';
    }

    // ========================================
    // MODE DETAIL
    // ========================================

    window.switchDetailView = function (mode) {
        el('btn-mode-normal').classList.toggle('active', mode === 'normal');
        el('btn-mode-overdue').classList.toggle('active', mode === 'overdue');
    };

    // ========================================
    // AKSI APPROVAL
    // ========================================

    window.handleApproval = async function (action) {
        if (!selected) return;

        if (['revision', 'reminder'].includes(action)) {
            alert('Fitur ini belum tersedia pada backend.');
            return;
        }

        const r = selected;
        const room = r.type === 'ruangan';

        const endpoints = {
            approve: room
                ? `/facility-bookings/${r.id}/approve`
                : `/item-borrowings/${r.id}/approve`,
            reject: room
                ? `/facility-bookings/${r.id}/reject`
                : `/item-borrowings/${r.id}/reject`,
            return: room
                ? `/facility-bookings/${r.id}/complete`
                : `/item-borrowings/${r.id}/return`
        };

        const messages = {
            approve: 'Setujui pengajuan ini?',
            reject: 'Tolak pengajuan ini?',
            return: room ? 'Selesaikan booking ini?' : 'Konfirmasi pengembalian barang?'
        };

        if (!endpoints[action] || !confirm(messages[action])) return;

        try {
            const response = await fetch(API + endpoints[action], {
                method: 'PATCH',
                headers: {
                    Accept: 'application/json',
                    Authorization: `Bearer ${token}`
                }
            });

            const result = await response.json();

            if (!response.ok) throw new Error(result.message);

            alert(result.message);
            await loadData();

        } catch (error) {
            alert(error.message || 'Aksi gagal diproses.');
        }
    };

    // ========================================
    // MULAI
    // ========================================

    loadData();

});
