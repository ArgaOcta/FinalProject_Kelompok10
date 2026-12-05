
<div class="borrow-backdrop" id="borrow-modal-backdrop" aria-hidden="true">
    <section class="borrow-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">

        <header class="borrow-header">
            <div>
                <span class="borrow-eyebrow">BORROWHUB / PENGAJUAN</span>
                <h2 id="modal-title">Ajukan Fasilitas</h2>
                <p>Lengkapi detail peminjaman atau reservasi.</p>
            </div>

            <button type="button" class="borrow-close" id="close-modal-btn" aria-label="Tutup">
                <span class="material-symbols-outlined">close</span>
            </button>
        </header>

        {{-- Tab khusus modal --}}
        <div class="borrow-tabs">
            <button type="button" class="borrow-tab active" id="modal-tab-barang">
                <span class="material-symbols-outlined">inventory_2</span>
                Pinjam Barang
            </button>
            <button type="button" class="borrow-tab" id="modal-tab-ruangan">
                <span class="material-symbols-outlined">meeting_room</span>
                Booking Ruangan
            </button>
        </div>

        <form id="borrowing-form">
            <input type="hidden" id="request-type" name="request_type" value="barang">

            {{-- Aset terpilih --}}
            <div class="borrow-selected">
                <div class="borrow-selected-image">
                    <img id="modal-asset-image" src="" alt="" hidden>
                    <span class="material-symbols-outlined" id="modal-asset-placeholder">inventory_2</span>
                </div>
                <div class="borrow-selected-info">
                    <span>Fasilitas dipilih</span>
                    <strong id="modal-asset-title">Pilih fasilitas</strong>
                    <small id="modal-asset-location">Lokasi fasilitas</small>
                </div>
                <span class="borrow-status" id="modal-asset-status">Tersedia</span>
            </div>

            <div class="borrow-form-grid">
                {{-- Pilih aset --}}
                <div class="borrow-field full">
                    <label for="asset-select" id="asset-select-label">Pilih Barang</label>
                    <div class="borrow-input-wrap">
                        <span class="material-symbols-outlined">category</span>
                        <select id="asset-select" name="asset" required></select>
                    </div>
                </div>

                {{-- Jumlah barang --}}
                <div class="borrow-field full" id="barang-fields">
                    <label>Jumlah unit</label>
                    <div class="borrow-quantity">
                        <div>
                            <strong id="unit-description">Maksimal 4 unit</strong>
                            <small>Sesuaikan jumlah yang dibutuhkan</small>
                        </div>
                        <div class="borrow-quantity-control">
                            <button type="button" id="unit-dec" aria-label="Kurangi jumlah">−</button>
                            <input type="number" id="unit-count" name="quantity" value="1" min="1" max="4" readonly>
                            <button type="button" id="unit-inc" aria-label="Tambah jumlah">+</button>
                        </div>
                    </div>
                </div>

                {{-- Waktu ruangan --}}
                <div class="borrow-field full" id="ruangan-fields" hidden>
                    <label>Waktu penggunaan</label>

                    <div class="borrow-form-grid">
                        <div class="borrow-field">
                            <label for="booking-start-time">Jam mulai</label>
                            <div class="borrow-input-wrap">
                                <span class="material-symbols-outlined">schedule</span>
                                <input
                                    type="time"
                                    id="booking-start-time"
                                    name="booking_start_time"
                                    required
                                >
                            </div>
                        </div>

                        <div class="borrow-field">
                            <label for="booking-end-time">Jam selesai</label>
                            <div class="borrow-input-wrap">
                                <span class="material-symbols-outlined">schedule</span>
                                <input
                                    type="time"
                                    id="booking-end-time"
                                    name="booking_end_time"
                                    required
                                >
                            </div>
                        </div>
                    </div>
</div>

                {{-- Tanggal mulai --}}
                <div class="borrow-field">
                    <label for="start-date" id="date-label">Tanggal peminjaman</label>
                    <div class="borrow-input-wrap">
                        <span class="material-symbols-outlined">calendar_today</span>
                        <input type="date" id="start-date" name="start_date" required>
                    </div>
                </div>

                {{-- Tanggal kembali --}}
                <div class="borrow-field" id="end-date-group">
                    <label for="end-date">Tanggal pengembalian</label>
                    <div class="borrow-input-wrap">
                        <span class="material-symbols-outlined">event</span>
                        <input type="date" id="end-date" name="end_date" required>
                    </div>
                </div>

                {{-- Keperluan --}}
                <div class="borrow-field full">
                    <label for="keperluan-select">Keperluan</label>
                    <div class="borrow-input-wrap">
                        <span class="material-symbols-outlined">school</span>
                        <select id="keperluan-select" name="purpose" required>
                            <option value="kuliah">Kuliah / Praktikum</option>
                            <option value="penelitian">Penelitian / Tugas Akhir</option>
                            <option value="ukm">Kegiatan Organisasi / UKM</option>
                            <option value="konten">Produksi Konten Kampus</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Ketentuan peminjaman --}}
            <div class="borrow-rules" id="rules-info">
                <span class="material-symbols-outlined">info</span>
                <span>Denda keterlambatan Rp5.000/hari. Barang hilang wajib diganti.</span>
            </div>

            {{-- Aksi modal --}}
            <footer class="borrow-actions">
                <button type="button" class="borrow-cancel" id="cancel-modal-btn">Batal</button>
                <button type="submit" class="borrow-submit">
                    <span id="submit-label">Kirim Pengajuan</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </footer>
        </form>
    </section>
</div>
