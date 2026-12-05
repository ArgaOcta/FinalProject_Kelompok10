
document.addEventListener('DOMContentLoaded', () => {

    // ==========================================
    // 1. KONFIGURASI API DAN TOKEN LOGIN
    // ==========================================

    const API = '/api';

    // Mengambil token login dari localStorage atau sessionStorage.
    // Token digunakan untuk mengakses API yang membutuhkan autentikasi.
    const token =
        localStorage.getItem('borrowhub_token') ||
        sessionStorage.getItem('borrowhub_token');

    // Mengambil elemen HTML yang akan digunakan oleh dashboard.
    const requestList = document.querySelector('[data-request-list]');
    const searchInput = document.querySelector('[data-request-search]');
    const refreshButton = document.querySelector('[data-refresh-dashboard]');
    const exportButton = document.querySelector('[data-export-requests]');
    const detailPanel = document.querySelector('.admin-verification-panel');
    const actionMessage = document.querySelector('[data-action-message]');

    // Menghentikan script jika elemen utama dashboard tidak ditemukan.
    if (!requestList || !detailPanel) return;

    // Variabel untuk menyimpan data dan kondisi dashboard.
    let requests = [];
    let selectedKey = null;
    let activeFilter = 'all';
    let isProcessing = false;

    // Fungsi singkat untuk mengambil elemen HTML berdasarkan selector.
    const $ = (selector) => document.querySelector(selector);


    // ==========================================
    // 2. FUNGSI BANTUAN
    // ==========================================

    // Mengamankan teks sebelum dimasukkan ke dalam HTML.
    // Tujuannya untuk mencegah karakter HTML berbahaya.
    const escapeHTML = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[character]);

    // Header untuk setiap permintaan API.
    // Authorization membawa token agar server mengenali pengguna.
    const headers = {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token || ''}`
    };

    // Fungsi umum untuk mengirim permintaan ke API Laravel.
    // Bisa digunakan untuk GET, PATCH, maupun metode lainnya.
    async function apiRequest(endpoint, options = {}) {
        const response = await fetch(`${API}${endpoint}`, {
            ...options,
            headers: {
                ...headers,
                ...(options.headers || {})
            }
        });

        // Mengubah respons server menjadi JSON.
        const result = await response.json().catch(() => ({}));

        // Menangani jika server mengembalikan status error.
        if (!response.ok) {
            if (response.status === 401 || response.status === 403) {
                throw new Error('Sesi login berakhir atau akun tidak memiliki akses admin. Silakan login kembali.');
            }

            throw new Error(result.message || 'Terjadi kesalahan saat menghubungi server.');
        }

        return result;
    }

    // Mengubah format tanggal agar lebih mudah dibaca.
    function formatDate(value, withTime = false) {
        if (!value) return '-';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) {
            return String(value);
        }

        return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            ...(withTime ? {
                hour: '2-digit',
                minute: '2-digit'
            } : {})
        }).format(date);
    }

    // Menggabungkan tanggal mulai dan tanggal selesai.
    function formatDateRange(start, end, withTime = false) {
        if (!start && !end) return '-';

        return `${formatDate(start, withTime)} – ${formatDate(end, withTime)}`;
    }

    // Mengambil dua huruf awal nama untuk avatar pengguna.
    function getInitials(name) {
        return String(name || 'User')
            .trim()
            .split(/\s+/)
            .slice(0, 2)
            .map(part => part.charAt(0))
            .join('')
            .toUpperCase();
    }

    // Mengubah status dari database menjadi tulisan yang lebih mudah dipahami.
    function getStatusLabel(status) {
        const labels = {
            pending: 'Menunggu Persetujuan',
            approved: 'Disetujui',
            borrowed: 'Sedang Dipinjam',
            overdue: 'Terlambat',
            returned: 'Dikembalikan',
            completed: 'Selesai',
            rejected: 'Ditolak',
            cancelled: 'Dibatalkan'
        };

        return labels[status] || status || 'Tidak diketahui';
    }

    // Menentukan warna badge berdasarkan status pengajuan.
    function getStatusClass(status) {
        if (status === 'pending') {
            return 'bg-[#fff1e4] text-[#b96b16]';
        }

        if (['approved', 'borrowed'].includes(status)) {
            return 'bg-[#e5f5ed] text-[#16845b]';
        }

        if (['returned', 'completed'].includes(status)) {
            return 'bg-[#eaf3fb] text-[#07569b]';
        }

        if (status === 'overdue') {
            return 'bg-[#fff1e4] text-[#b96b16]';
        }

        return 'bg-[#f1f5f9] text-[#65778a]';
    }

    // Menentukan ikon berdasarkan kategori barang.
    function getItemIcon(categoryName = '') {
        const category = String(categoryName).toLowerCase();

        if (category.includes('kamera')) return 'photo_camera';
        if (category.includes('audio')) return 'mic';
        if (category.includes('proyektor') || category.includes('multimedia')) return 'videocam';
        if (category.includes('laptop') || category.includes('komputer')) return 'laptop_mac';
        if (category.includes('olahraga')) return 'sports';
        if (category.includes('elektronik')) return 'devices';

        return 'inventory_2';
    }


    // ==========================================
    // 3. MENGOLAH DATA DARI API
    // ==========================================

    // Mengubah data peminjaman barang dari API
    // menjadi format yang seragam untuk ditampilkan.
    function normalizeItem(borrowing) {
        const item = borrowing.item || {};
        const user = borrowing.user || {};
        const category = item.category || {};

        return {
            key: `item-${borrowing.id}`,
            id: borrowing.id,
            type: 'item',
            typeLabel: 'Peminjaman Barang',
            status: borrowing.status,
            asset: item.name || 'Barang tidak diketahui',
            category: category.name || 'Barang',
            icon: getItemIcon(category.name),
            borrower: user.name || 'Pengguna',
            affiliation: user.nim || user.email || 'Civitas Kampus',
            schedule: formatDateRange(
                borrowing.borrow_date,
                borrowing.expected_return_date
            ),
            purpose: borrowing.notes || 'Tidak ada keterangan keperluan.',
            duration: formatDateRange(
                borrowing.borrow_date,
                borrowing.expected_return_date
            ),
            location: item.location || 'Lokasi belum tersedia',
            extra: `Jumlah barang yang diajukan: ${Number(borrowing.quantity || 0)} unit.`,
            search: [
                borrowing.id,
                item.name,
                category.name,
                user.name,
                user.nim,
                user.email,
                borrowing.notes
            ].join(' ').toLowerCase(),
            rawDate: borrowing.created_at || borrowing.borrow_date,
            quantity: Number(borrowing.quantity || 0)
        };
    }

    // Mengubah data booking ruangan dari API
    // menjadi format yang seragam untuk ditampilkan.
    function normalizeFacility(booking) {
        const facility = booking.facility || {};
        const user = booking.user || {};
        const category = facility.category || {};

        return {
            key: `facility-${booking.id}`,
            id: booking.id,
            type: 'facility',
            typeLabel: 'Booking Ruangan',
            status: booking.status,
            asset: facility.name || 'Ruangan tidak diketahui',
            category: category.name || 'Ruangan',
            icon: 'meeting_room',
            borrower: user.name || 'Pengguna',
            affiliation: user.nim || user.email || 'Civitas Kampus',
            schedule: formatDateRange(
                booking.start_time,
                booking.end_time,
                true
            ),
            purpose: booking.purpose || 'Tidak ada keterangan keperluan.',
            duration: formatDateRange(
                booking.start_time,
                booking.end_time,
                true
            ),
            location: facility.location || 'Lokasi belum tersedia',
            extra: `Kapasitas ruangan: ${facility.capacity ?? '-'} orang.`,
            search: [
                booking.id,
                facility.name,
                category.name,
                facility.location,
                user.name,
                user.nim,
                user.email,
                booking.purpose
            ].join(' ').toLowerCase(),
            rawDate: booking.created_at || booking.start_time,
            quantity: null
        };
    }


    // ==========================================
    // 4. FILTER DAN PENCARIAN DATA
    // ==========================================

    // Mengambil data berdasarkan kata kunci pencarian
    // dan filter status yang sedang dipilih.
    function getFilteredRequests() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();

        return requests.filter(request => {
            const matchesSearch = !keyword || request.search.includes(keyword);

            let matchesStatus = true;

            if (activeFilter === 'pending') {
                matchesStatus = request.status === 'pending';
            } else if (activeFilter === 'approved') {
                matchesStatus = request.status === 'approved';
            } else if (activeFilter === 'completed') {
                matchesStatus = ['returned', 'completed'].includes(request.status);
            }

            return matchesSearch && matchesStatus;
        });
    }


    // ==========================================
    // 5. MEMPERBARUI STATISTIK DASHBOARD
    // ==========================================

    // Menghitung jumlah peminjaman aktif, booking ruangan,
    // dan pengajuan yang masih menunggu persetujuan.
    function updateMetrics() {
        const itemActiveStatuses = ['approved', 'borrowed', 'overdue'];

        const activeItems = requests.filter(request =>
            request.type === 'item' &&
            itemActiveStatuses.includes(request.status)
        );

        const pendingCount = requests.filter(request =>
            request.status === 'pending'
        ).length;

        // Menentukan rentang waktu hari ini.
        const today = new Date();
        const todayStart = new Date(
            today.getFullYear(),
            today.getMonth(),
            today.getDate()
        );
        const tomorrow = new Date(todayStart);
        tomorrow.setDate(tomorrow.getDate() + 1);

        // Menghitung booking ruangan yang masih aktif hari ini.
        const activeRoomsToday = requests.filter(request => {
            if (request.type !== 'facility' || request.status !== 'approved') {
                return false;
            }

            const booking = request.rawBooking;

            if (!booking?.start_time || !booking?.end_time) {
                return false;
            }

            const start = new Date(booking.start_time);
            const end = new Date(booking.end_time);

            return start < tomorrow && end > todayStart;
        }).length;

        // Menampilkan hasil perhitungan ke elemen HTML.
        $('[data-metric="borrowed"]').textContent = activeItems.length;
        $('[data-metric="rooms"]').textContent = activeRoomsToday;
        $('[data-metric="pending"]').textContent = pendingCount;
        $('[data-metric="approval"]').textContent = pendingCount;

        // Memperbarui jumlah data pada setiap tab filter.
        $('[data-filter-count="all"]').textContent = requests.length;

        $('[data-filter-count="pending"]').textContent =
            requests.filter(request => request.status === 'pending').length;

        $('[data-filter-count="approved"]').textContent =
            requests.filter(request => request.status === 'approved').length;

        $('[data-filter-count="completed"]').textContent =
            requests.filter(request =>
                ['returned', 'completed'].includes(request.status)
            ).length;
    }


    // ==========================================
    // 6. MENAMPILKAN KARTU PENGAJUAN
    // ==========================================

    // Membuat tampilan kartu pengajuan berdasarkan data API.
    function renderCard(request) {
        const selected = request.key === selectedKey;
        const statusLabel = getStatusLabel(request.status);

        return `
            <article
                class="admin-request-card ${selected
                    ? 'is-selected border-[#07569b] bg-[#f8fbff]'
                    : 'border-[#e3eaf0] bg-white'} cursor-pointer rounded-xl border p-3.5 shadow-sm transition hover:border-[#9bbbd6] hover:shadow-md"
                role="button"
                tabindex="0"
                aria-pressed="${selected}"
                data-request-card
                data-request-key="${escapeHTML(request.key)}"
            >
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#eaf3fb] text-[#07569b]">
                        <span class="material-symbols-outlined text-[22px]">
                            ${escapeHTML(request.icon)}
                        </span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded bg-[#f1f5f9] px-2 py-0.5 font-mono text-[10px] font-semibold text-[#65778a]">
                                #${escapeHTML(request.id)}
                            </span>
                            <span class="text-[11px] text-[#65778a]">
                                ${escapeHTML(request.typeLabel)}
                            </span>
                        </div>

                        <h2 class="mt-1.5 truncate text-sm font-bold text-[#172b40]">
                            ${escapeHTML(request.asset)}
                        </h2>

                        <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-[#65778a]">
                            <span class="font-semibold text-[#34495e]">
                                ${escapeHTML(request.borrower)}
                            </span>
                            <span>${escapeHTML(request.affiliation)}</span>
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">schedule</span>
                                ${escapeHTML(request.schedule)}
                            </span>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-col items-end gap-2">
                        <span class="rounded-md px-2 py-1 text-[10px] font-semibold ${getStatusClass(request.status)}">
                            ${escapeHTML(statusLabel)}
                        </span>
                        <span class="material-symbols-outlined text-[18px] text-[#9aabba]">
                            chevron_right
                        </span>
                    </div>
                </div>
            </article>
        `;
    }

    // Mengatur tampilan tombol filter sesuai pilihan pengguna.
    function updateFilterButtons() {
        document.querySelectorAll('[data-status-filter]').forEach(button => {
            const active = button.dataset.statusFilter === activeFilter;

            button.setAttribute('aria-pressed', String(active));

            button.classList.toggle('bg-[#07569b]', active);
            button.classList.toggle('text-white', active);
            button.classList.toggle('font-semibold', active);

            button.classList.toggle('text-[#65778a]', !active);
            button.classList.toggle('font-medium', !active);
        });
    }

    // Menampilkan seluruh kartu pengajuan yang sesuai filter.
    function renderList() {
        const filtered = getFilteredRequests();

        // Memilih pengajuan pertama jika pengajuan sebelumnya
        // tidak lagi tersedia pada filter yang dipilih.
        if (!filtered.some(request => request.key === selectedKey)) {
            selectedKey = filtered[0]?.key || null;
        }

        // Menampilkan pesan jika tidak ada data yang cocok.
        if (filtered.length === 0) {
            const hasRequests = requests.length > 0;

            requestList.innerHTML = `
                <div class="rounded-xl border border-dashed border-[#e3eaf0] bg-white p-8 text-center">
                    <span class="material-symbols-outlined mb-2 block text-3xl text-[#9aabba]">
                        ${hasRequests ? 'search_off' : 'inbox'}
                    </span>
                    <p class="text-sm font-semibold text-[#34495e]">
                        ${hasRequests ? 'Pengajuan tidak ditemukan' : 'Belum ada pengajuan'}
                    </p>
                    <p class="mt-1 text-xs text-[#65778a]">
                        ${hasRequests
                            ? 'Coba ubah kata kunci atau filter status.'
                            : 'Pengajuan dari pengguna akan muncul di sini.'}
                    </p>
                </div>
            `;
        } else {
            // Membuat kartu berdasarkan data yang sudah difilter.
            requestList.innerHTML = filtered.map(renderCard).join('');
        }

        // Memperbarui informasi jumlah pengajuan yang ditampilkan.
        $('[data-visible-count]').textContent =
            `Menampilkan ${filtered.length} dari ${requests.length} pengajuan`;

        updateFilterButtons();
        renderDetail();
    }


    // ==========================================
    // 7. MENAMPILKAN DETAIL PENGAJUAN
    // ==========================================

    // Mengisi panel detail berdasarkan kartu yang dipilih.
    function renderDetail() {
        const request = requests.find(item => item.key === selectedKey);

        const approveButton = $('[data-admin-action="approve"]');
        const rejectButton = $('[data-admin-action="reject"]');

        // Jika belum ada kartu yang dipilih, kosongkan detail.
        if (!request) {
            $('[data-detail-id]').textContent = 'Belum dipilih';
            $('[data-detail-status]').textContent = '-';
            $('[data-detail-status]').className =
                'rounded-md bg-[#f1f5f9] px-2 py-1 text-[10px] font-semibold text-[#65778a]';

            $('[data-detail-icon]').textContent = 'inventory_2';
            $('[data-detail-asset]').textContent = 'Pilih pengajuan untuk melihat detail';
            $('[data-detail-location]').textContent = '-';
            $('[data-detail-initials]').textContent = '-';
            $('[data-detail-borrower]').textContent = '-';
            $('[data-detail-affiliation]').textContent = '-';
            $('[data-detail-purpose]').textContent = '-';
            $('[data-detail-duration]').textContent = '-';
            $('[data-detail-extra]').textContent = '-';
            $('[data-approve-label]').textContent = 'Setujui Pengajuan';

            approveButton.disabled = true;
            rejectButton.disabled = true;
            return;
        }

        // Mengisi seluruh informasi detail pengajuan.
        $('[data-detail-id]').textContent = `#${request.id}`;

        const statusElement = $('[data-detail-status]');
        statusElement.textContent = getStatusLabel(request.status);
        statusElement.className =
            `rounded-md px-2 py-1 text-[10px] font-semibold ${getStatusClass(request.status)}`;

        $('[data-detail-icon]').textContent = request.icon;
        $('[data-detail-asset]').textContent = request.asset;
        $('[data-detail-location]').textContent = request.location;
        $('[data-detail-initials]').textContent = getInitials(request.borrower);
        $('[data-detail-borrower]').textContent = request.borrower;
        $('[data-detail-affiliation]').textContent = request.affiliation;
        $('[data-detail-purpose]').textContent = request.purpose;
        $('[data-detail-duration]').textContent = request.duration;
        $('[data-detail-extra-label]').textContent = request.typeLabel;
        $('[data-detail-extra]').textContent = request.extra;

        // Tombol approve dan reject hanya aktif jika status masih pending.
        const canProcess = request.status === 'pending' && !isProcessing;

        approveButton.disabled = !canProcess;
        rejectButton.disabled = !canProcess;

        $('[data-approve-label]').textContent =
            `Setujui Pengajuan #${request.id}`;
    }


    // ==========================================
    // 8. PESAN NOTIFIKASI
    // ==========================================

    // Menampilkan pesan berhasil, gagal, atau proses sedang berlangsung.
    function showMessage(message, type = 'info') {
        if (!actionMessage) return;

        actionMessage.hidden = false;
        actionMessage.textContent = message;

        actionMessage.className = 'rounded-lg px-3 py-2 text-xs';

        if (type === 'success') {
            actionMessage.classList.add('bg-[#e5f5ed]', 'text-[#16845b]');
        } else if (type === 'error') {
            actionMessage.classList.add('bg-[#fff1e4]', 'text-[#b96b16]');
        } else {
            actionMessage.classList.add('bg-[#f5f8fb]', 'text-[#65778a]');
        }
    }


    // ==========================================
    // 9. MENGAMBIL DATA DASHBOARD DARI API
    // ==========================================

    // Mengambil data peminjaman barang dan booking ruangan
    // secara bersamaan menggunakan Promise.all().
    async function loadDashboard() {

        // Memeriksa apakah token login tersedia.
        if (!token) {
            requestList.innerHTML = `
                <div class="rounded-xl border border-[#f4d5d5] bg-[#fff5f5] p-5 text-sm text-[#c43d3d]">
                    Token login tidak ditemukan. Silakan login kembali sebagai admin.
                </div>
            `;
            return;
        }

        // Menampilkan indikator loading ketika data sedang diambil.
        requestList.innerHTML = `
            <div class="rounded-xl border border-[#e3eaf0] bg-white p-8 text-center text-sm text-[#65778a]">
                <span class="material-symbols-outlined mb-2 block animate-spin text-2xl text-[#07569b]">progress_activity</span>
                Mengambil data pengajuan...
            </div>
        `;

        try {
            // Mengambil dua jenis data dari endpoint API Laravel.
            const [itemResult, facilityResult] = await Promise.all([
                apiRequest('/item-borrowings'),
                apiRequest('/facility-bookings')
            ]);

            // Memastikan data yang diterima berbentuk array.
            const itemData = Array.isArray(itemResult.data) ? itemResult.data : [];
            const facilityData = Array.isArray(facilityResult.data) ? facilityResult.data : [];

            // Mengubah data API ke format yang digunakan dashboard.
            const itemRequests = itemData.map(normalizeItem);

            const facilityRequests = facilityData.map(booking => {
                const normalized = normalizeFacility(booking);
                normalized.rawBooking = booking;
                return normalized;
            });

            // Menggabungkan data barang dan ruangan,
            // kemudian mengurutkannya dari pengajuan terbaru.
            requests = [...itemRequests, ...facilityRequests].sort((a, b) => {
                const dateA = new Date(a.rawDate || 0).getTime();
                const dateB = new Date(b.rawDate || 0).getTime();

                return dateB - dateA;
            });

            // Memperbarui statistik dan daftar pengajuan.
            updateMetrics();
            renderList();

            // Menampilkan waktu terakhir dashboard diperbarui.
            $('[data-last-updated]').textContent =
                `Diperbarui ${new Intl.DateTimeFormat('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                }).format(new Date())}`;

        } catch (error) {
            // Menampilkan pesan error jika pengambilan data gagal.
            requestList.innerHTML = `
                <div class="rounded-xl border border-[#f4d5d5] bg-[#fff5f5] p-5 text-sm text-[#c43d3d]">
                    <p class="font-semibold">Gagal mengambil data dashboard</p>
                    <p class="mt-1">${escapeHTML(error.message)}</p>
                    <button type="button" data-retry-dashboard
                        class="mt-3 rounded-lg bg-white px-3 py-2 text-xs font-semibold text-[#07569b]">
                        Coba lagi
                    </button>
                </div>
            `;
        }
    }


    // ==========================================
    // 10. PROSES PERSETUJUAN DAN PENOLAKAN
    // ==========================================

    // Mengirim tindakan admin ke API untuk menyetujui
    // atau menolak pengajuan peminjaman.
    async function processAction(action) {

        // Mencegah tindakan ganda atau tanpa pengajuan terpilih.
        if (isProcessing || !selectedKey) return;

        const request = requests.find(item => item.key === selectedKey);

        // Hanya pengajuan pending yang dapat diproses.
        if (!request || request.status !== 'pending') {
            showMessage('Hanya pengajuan berstatus pending yang dapat diproses.', 'error');
            return;
        }

        const actionLabel = action === 'approve' ? 'menyetujui' : 'menolak';

        // Meminta konfirmasi admin sebelum mengubah status pengajuan.
        const confirmed = window.confirm(
            `Apakah kamu yakin ingin ${actionLabel} pengajuan ${request.typeLabel.toLowerCase()} #${request.id}?`
        );

        if (!confirmed) return;

        isProcessing = true;
        renderDetail();
        showMessage('Sedang memproses pengajuan...');

        // Menentukan endpoint berdasarkan jenis pengajuan.
        const endpoint = request.type === 'item'
            ? `/item-borrowings/${request.id}/${action}`
            : `/facility-bookings/${request.id}/${action}`;

        try {
            // Mengirim perubahan status ke backend menggunakan PATCH.
            const result = await apiRequest(endpoint, {
                method: 'PATCH',
                body: JSON.stringify({})
            });

            // Menampilkan pesan berhasil dari server.
            showMessage(result.message || 'Status pengajuan berhasil diperbarui.', 'success');

            // Mengambil ulang data agar dashboard menampilkan status terbaru.
            await loadDashboard();

            const updatedRequest = requests.find(item => item.key === request.key);

            if (updatedRequest) {
                selectedKey = updatedRequest.key;
                renderList();
            }

            showMessage(result.message || 'Status pengajuan berhasil diperbarui.', 'success');

        } catch (error) {
            // Menampilkan pesan jika proses approve/reject gagal.
            showMessage(error.message, 'error');
        } finally {
            // Mengaktifkan kembali tombol setelah proses selesai.
            isProcessing = false;
            renderDetail();
        }
    }


    // ==========================================
    // 11. EXPORT DATA KE CSV
    // ==========================================

    // Mengunduh data pengajuan yang sedang ditampilkan
    // ke dalam file CSV agar dapat dibuka menggunakan Excel.
    function exportRequests() {
        const filtered = getFilteredRequests();

        if (filtered.length === 0) {
            showMessage('Tidak ada data untuk diekspor.', 'error');
            return;
        }

        // Menentukan judul kolom dan isi data CSV.
        const rows = [
            [
                'ID Pengajuan',
                'Jenis Pengajuan',
                'Nama Aset/Ruangan',
                'Kategori',
                'Nama Peminjam',
                'NIM/Email',
                'Status',
                'Jadwal',
                'Keperluan'
            ],
            ...filtered.map(request => [
                request.id,
                request.typeLabel,
                request.asset,
                request.category,
                request.borrower,
                request.affiliation,
                getStatusLabel(request.status),
                request.schedule,
                request.purpose
            ])
        ];

        // Mengubah data menjadi format CSV.
        const csv = '\uFEFF' + rows.map(row =>
            row.map(value => `"${String(value ?? '').replace(/"/g, '""')}"`).join(',')
        ).join('\n');

        // Membuat file sementara untuk diunduh oleh browser.
        const blob = new Blob([csv], {
            type: 'text/csv;charset=utf-8;'
        });

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = `borrowhub-pengajuan-${new Date().toISOString().slice(0, 10)}.csv`;

        document.body.appendChild(link);
        link.click();
        link.remove();

        // Menghapus URL sementara setelah proses unduh.
        URL.revokeObjectURL(url);
    }


    // ==========================================
    // 12. EVENT LISTENER
    // ==========================================

    // Memilih kartu pengajuan ketika diklik.
    requestList.addEventListener('click', event => {
        const card = event.target.closest('[data-request-card]');
        if (!card) return;

        selectedKey = card.dataset.requestKey;
        renderList();
    });

    // Memungkinkan kartu dipilih menggunakan keyboard Enter atau Space.
    requestList.addEventListener('keydown', event => {
        if (!['Enter', ' '].includes(event.key)) return;

        const card = event.target.closest('[data-request-card]');
        if (!card) return;

        event.preventDefault();
        selectedKey = card.dataset.requestKey;
        renderList();
    });

    // Mengatur filter berdasarkan tombol status yang dipilih.
    document.querySelectorAll('[data-status-filter]').forEach(button => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.statusFilter;
            renderList();
        });
    });

    // Memperbarui daftar secara langsung ketika pengguna mengetik pencarian.
    searchInput?.addEventListener('input', renderList);

    // Menangani klik tombol approve dan reject pada panel detail.
    detailPanel.addEventListener('click', event => {
        const button = event.target.closest('[data-admin-action]');
        if (!button || button.disabled) return;

        const action = button.dataset.adminAction;

        if (action === 'approve' || action === 'reject') {
            processAction(action);
        }
    });

    // Memuat ulang data ketika tombol refresh ditekan.
    refreshButton?.addEventListener('click', loadDashboard);

    // Menjalankan fungsi export ketika tombol export ditekan.
    exportButton?.addEventListener('click', exportRequests);

    // Memuat ulang data ketika tombol Coba Lagi ditekan.
    requestList.addEventListener('click', event => {
        if (event.target.closest('[data-retry-dashboard]')) {
            loadDashboard();
        }
    });


    // ==========================================
    // 13. INISIALISASI DASHBOARD
    // ==========================================

    // Menjalankan pengambilan data pertama kali
    // ketika halaman dashboard admin selesai dimuat.
    loadDashboard();

});
