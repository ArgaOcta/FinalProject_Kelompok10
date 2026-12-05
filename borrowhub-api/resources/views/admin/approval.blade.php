
@extends('layouts.admins.admin')

@section('title', 'Approval - BorrowHub')

@section('content')

<link rel="stylesheet" href="{{ asset('css/approval.css') }}">

<div class="approval-page">

    {{-- Header --}}
    <div class="approval-header">
        <div>
            <span class="approval-eyebrow">MANAJEMEN SARANA</span>
            <h1>Persetujuan & Pengembalian</h1>
            <p>Verifikasi pengajuan peminjaman barang, reservasi ruangan, dan pengembalian aset kampus.</p>
        </div>

        <div class="approval-header-date">
            <span class="material-symbols-outlined">calendar_month</span>
            <span>Data Pengajuan</span>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="approval-stats">
        <div class="approval-stat-card">
            <div class="approval-stat-icon pending-icon">
                <span class="material-symbols-outlined">pending_actions</span>
            </div>
            <div>
                <span>Menunggu Persetujuan</span>
                <h2 id="stat-pending">0 <small>Pengajuan</small></h2>
            </div>
        </div>

        <div class="approval-stat-card">
            <div class="approval-stat-icon active-icon">
                <span class="material-symbols-outlined">inventory_2</span>
            </div>
            <div>
                <span>Aset Sedang Dipinjam</span>
                <h2 id="stat-active">0 <small>Aset Aktif</small></h2>
            </div>
        </div>

        <div class="approval-stat-card">
            <div class="approval-stat-icon late-icon">
                <span class="material-symbols-outlined">warning</span>
            </div>
            <div>
                <span>Keterlambatan</span>
                <h2 id="stat-overdue">0 <small>Denda Berjalan</small></h2>
            </div>
        </div>
    </div>

    {{-- Konten utama --}}
    <div class="approval-content">

        {{-- Daftar pengajuan --}}
        <section class="approval-list-panel">

            <div class="approval-panel-heading">
                <div>
                    <h2>Daftar Pengajuan</h2>
                    <p>Kelola dan periksa seluruh aktivitas peminjaman.</p>
                </div>

                <span class="approval-total" id="approval-total">0 Pengajuan</span>
            </div>

            {{-- Filter --}}
            <div class="approval-filters">
                <button class="approval-filter active" data-filter="all">
                    Semua <span id="filter-all-count">0</span>
                </button>

                <button class="approval-filter" data-filter="barang">
                    Pinjam Barang <span id="filter-barang-count">0</span>
                </button>

                <button class="approval-filter" data-filter="ruangan">
                    Booking Ruangan <span id="filter-ruangan-count">0</span>
                </button>

                <button class="approval-filter" data-filter="pengembalian">
                    Pengembalian <span id="filter-pengembalian-count">0</span>
                </button>
            </div>

            {{-- Pencarian --}}
            <div class="approval-search">
                <span class="material-symbols-outlined">search</span>
                <input type="text" id="approval-search"
                    placeholder="Cari nama, barang, atau nomor pengajuan...">
            </div>

            {{-- Daftar dari API --}}
            <div class="approval-request-list" id="approval-request-list">
                <div style="padding:25px;text-align:center;">
                    Memuat data pengajuan...
                </div>
            </div>

            <div class="approval-empty" id="approval-empty" style="display:none;">
                <span class="material-symbols-outlined">search_off</span>
                <p>Pengajuan tidak ditemukan.</p>
            </div>

        </section>

        {{-- Panel detail --}}
        <aside class="approval-detail-panel">

            <div class="approval-detail-heading">
                <div>
                    <span class="approval-eyebrow">INFORMASI PENGAJUAN</span>
                    <h2 id="detail-ticket-id">Belum ada pengajuan</h2>
                </div>

                <span class="approval-status status-pending" id="detail-status-pill">-</span>
            </div>

            {{-- Mode detail --}}
            <div class="approval-mode">
                <button type="button" id="btn-mode-normal" class="active"
                    onclick="switchDetailView('normal')">
                    Detail Pengajuan
                </button>

                <button type="button" id="btn-mode-overdue"
                    onclick="switchDetailView('overdue')">
                    Keterlambatan
                </button>
            </div>

            <div class="approval-detail-body">

                <div class="approval-asset-preview">
                    <img id="detail-asset-img" src="" alt="Aset">
                </div>

                <div class="approval-asset-heading">
                    <div>
                        <span class="approval-eyebrow">ASET / FASILITAS</span>
                        <h3 id="detail-asset-title">-</h3>
                    </div>
                </div>

                <div class="approval-detail-grid">
                    <div>
                        <span>Nomor Seri / Kode</span>
                        <strong id="detail-asset-sn">-</strong>
                    </div>
                    <div>
                        <span>Lokasi Aset</span>
                        <strong id="detail-asset-loc">-</strong>
                    </div>
                </div>

                <div class="approval-detail-divider"></div>

                {{-- Peminjam --}}
                <div class="approval-section-title">
                    <span class="material-symbols-outlined">person</span>
                    Informasi Peminjam
                </div>

                <div class="approval-borrower">
                    <div class="approval-avatar" id="detail-borrower-initials">-</div>
                    <div>
                        <strong id="detail-borrower-name">-</strong>
                        <span id="detail-borrower-nim">-</span>
                    </div>
                </div>

                {{-- Detail peminjaman --}}
                <div class="approval-detail-grid">
                    <div>
                        <span>Durasi</span>
                        <strong id="detail-duration">-</strong>
                    </div>
                    <div>
                        <span>Jumlah</span>
                        <strong id="detail-qty">-</strong>
                    </div>
                </div>

                <div class="approval-purpose">
                    <span>Tujuan Penggunaan</span>
                    <p id="detail-purpose">-</p>
                </div>

                <div class="approval-detail-date">
                    <span class="material-symbols-outlined">calendar_month</span>
                    <span id="detail-timestamp">-</span>
                </div>

                {{-- Denda --}}
                <div class="approval-fee-box" id="detail-fee-box" style="display:none;">
                    <div class="approval-fee-heading">
                        <span class="material-symbols-outlined">payments</span>
                        <strong>Informasi Denda</strong>
                    </div>
                    <div class="approval-fee-content">
                        <span id="fee-desc">Keterlambatan pengembalian</span>
                        <strong id="fee-badge">Perlu Verifikasi</strong>
                    </div>
                </div>

                {{-- Checklist --}}
                <div class="approval-condition">
                    <div class="approval-section-title">
                        <span class="material-symbols-outlined">fact_check</span>
                        Verifikasi Kondisi
                    </div>

                    <label>
                        <input type="checkbox" id="chk-condition">
                        <span>Kondisi aset sesuai dan layak digunakan.</span>
                    </label>

                    <label>
                        <input type="checkbox" id="chk-identity">
                        <span>Identitas peminjam telah diverifikasi.</span>
                    </label>

                    <label>
                        <input type="checkbox" id="chk-document">
                        <span>Dokumen persyaratan telah diperiksa.</span>
                    </label>
                </div>

                {{-- Aksi normal --}}
                <div class="approval-actions" id="actions-normal">
                    <button type="button" class="approval-btn approval-btn-primary"
                        onclick="handleApproval('approve')">
                        <span class="material-symbols-outlined">check_circle</span>
                        Setujui Pengajuan
                    </button>

                    <div class="approval-actions-secondary">
                        <button type="button" class="approval-btn approval-btn-outline"
                            onclick="handleApproval('revision')">
                            Minta Revisi
                        </button>

                        <button type="button" class="approval-btn approval-btn-danger"
                            onclick="handleApproval('reject')">
                            Tolak
                        </button>
                    </div>
                </div>

                {{-- Aksi pengembalian --}}
                <div class="approval-actions" id="actions-overdue" style="display:none;">
                    <button type="button" class="approval-btn approval-btn-primary"
                        onclick="handleApproval('return')">
                        <span class="material-symbols-outlined">assignment_turned_in</span>
                        Konfirmasi Pengembalian
                    </button>

                    <button type="button" class="approval-btn approval-btn-outline"
                        onclick="handleApproval('reminder')">
                        Kirim Pengingat
                    </button>
                </div>

            </div>
        </aside>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/approval.js') }}"></script>
@endpush
