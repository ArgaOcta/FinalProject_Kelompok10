# 📋 PROGRESS PENGEMBANGAN PROYEK — BORROWHUB
**Arsitektur:** Monorepo (`borrowhub-api` Laravel + `borrowhub-fe` React JS)  
**Database:** 6 Tabel (`users`, `categories`, `items`, `facilities`, `item_borrowings`, `facility_bookings`)

---

## 1. DATABASE & SETUP AWAL (Laravel Migrations & Seeders)
- [] Desain ERD & Relasi Database
- [ ] Migration tabel `users` (`id`, `name`, `email`, `password`, `role`, `phone_number`)
- [ ] Migration tabel `categories` (`id`, `name`, `type` -> item/facility)
- [ ] Migration tabel `items` (`id`, `item_code`, `name`, `total_quantity`, `available_quantity`, `item_condition`, `category_id`)[cite: 7]
- [ ] Migration tabel `facilities` (`id`, `room_code`, `name`, `capacity`, `location`, `status`, `category_id`)[cite: 7]
- [ ] Migration tabel `item_borrowings` (`id`, `quantity`, `borrow_date`, `expected_return_date`, `actual_return_date`, `status`, `notes`, `user_id`, `item_id`, `approved_by`)[cite: 7]
- [ ] Migration tabel `facility_bookings` (`id`, `start_time`, `end_time`, `purpose`, `status`, `user_id`, `facility_id`, `approved_by`)[cite: 7]
- [ ] Seeder akun Admin & Data Dummy Awal

---

## 2. PEMBAGIAN TUGAS BACKEND (`borrowhub-api`)

### A. Modul Auth & Manajemen User (`@Nama_BE_1`)
- [ ] `POST /api/register` — Registrasi user baru (menyimpan `name`, `email`, `password`, `phone_number`, default `role`)[cite: 7]
- [ ] `POST /api/login` — Login & generate Token (Sanctum/JWT)[cite: 7]
- [ ] `POST /api/logout` — Hapus token sesi
- [ ] `GET /api/users` — List seluruh user terdaftar (khusus Admin)[cite: 7]

### B. Modul Master Data: Categories, Items & Facilities (`@Nama_BE_1` / `@Nama_BE_2`)
- [ ] `CRUD /api/categories` — Kelola kategori (dengan filter `type`: barang atau ruangan/fasilitas)[cite: 7]
- [ ] `CRUD /api/items` — Kelola data barang (stok total & stok tersedia `available_quantity`, kondisi barang `item_condition`)[cite: 7]
- [ ] `CRUD /api/facilities` — Kelola data ruangan/fasilitas (`room_code`, `capacity`, `location`, `status`)[cite: 7]

### C. Modul Transaksi Peminjaman Barang (`@Nama_BE_2`)
- [ ] `GET /api/item-borrowings` — List peminjaman (Admin lihat semua, User lihat milik sendiri)[cite: 7]
- [ ] `POST /api/item-borrowings` — Ajukan peminjaman barang (`quantity`, `borrow_date`, `expected_return_date`, `notes`, status awal `pending`)[cite: 7]
- [ ] `PUT /api/item-borrowings/{id}/approve` — Admin menyetujui/menolak peminjaman (isi `approved_by` & otomatis kurangi `available_quantity` di tabel `items`)[cite: 7]
- [ ] `PUT /api/item-borrowings/{id}/return` — Konfirmasi pengembalian barang (isi `actual_return_date`, ubah status `returned`, & otomatis tambah kembali `available_quantity`)[cite: 7]

### D. Modul Transaksi Booking Ruangan / Fasilitas (`@Nama_BE_3`)
- [ ] `GET /api/facility-bookings` — List booking ruangan (Admin lihat semua, User lihat milik sendiri)[cite: 7]
- [ ] `POST /api/facility-bookings` — Ajukan booking ruangan (`start_time`, `end_time`, `purpose`, validasi bentrok jadwal)[cite: 7]
- [ ] `PUT /api/facility-bookings/{id}/approve` — Admin menyetujui/menolak booking (isi `approved_by` & update status ruangan)[cite: 7]

---

## 3. PEMBAGIAN TUGAS FRONTEND (`borrowhub-fe`)

### A. Autentikasi & Layout Utama (`@Nama_FE_1`)
- [ ] Setup Axios (`_api/index.js`) & Proteksi Route berdasarkan `role` (Admin vs User)[cite: 7]
- [ ] Halaman Login & Register[cite: 7]
- [ ] Navbar (User) & Sidebar Layout (Admin)

### B. Halaman User / Peminjam (`@Nama_FE_2`)
- [ ] Halaman Beranda / Katalog Barang (`items`) & Ruangan (`facilities`) beserta filter kategori (`categories`)[cite: 7]
- [ ] Modal / Form Ajukan Peminjaman Barang (`item_borrowings`)[cite: 7]
- [ ] Modal / Form Ajukan Booking Ruangan (`facility_bookings`)[cite: 7]
- [ ] Halaman Riwayat Peminjaman & Status Approval saya

### C. Halaman Dashboard Admin (`@Nama_FE_3`)
- [ ] Dashboard Overview (Ringkasan total barang, ruangan, peminjaman aktif, & pending approval)
- [ ] Halaman Kelola Kategori (`categories` — type item & facility)[cite: 7]
- [ ] Halaman Kelola Data Barang (`items` — stok & kondisi)[cite: 7]
- [ ] Halaman Kelola Data Ruangan (`facilities` — kode ruang, kapasitas, lokasi, status)[cite: 7]
- [ ] Halaman Approval & Pengembalian Barang (`item_borrowings` — tombol Approve, Reject, & Tandai Dikembalikan)[cite: 7]
- [ ] Halaman Approval Booking Ruangan (`facility_bookings` — tombol Approve & Reject)[cite: 7]

---

## 📝 LOG AKTIVITAS HARIAN (Update Setiap Selesai Ngoding)
> *Format: `[Tanggal - Jam] @Nama : Apa yang dikerjakan & endpoint/file terkait`*

- **[23 Nov - 10:05] @Tim_DB:** Desain database ERD selesai.
- **[23 Nov - 10:15] @Dzaky:** Setup folder monorepo `borrowhub` (`borrowhub-api` & `borrowhub-fe`) + aktifkan VS Code Live Share.