<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Saya - Wonderland Samarinda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
/* ============================================================
   user-dashboard.css – Wonderland Samarinda User Portal
   Matches Figma design: sidebar merah, topbar putih, kartu bersih
   ============================================================ */

:root {
    --red:        #dc2626;
    --red-dark:   #b91c1c;
    --red-light:  #fee2e2;
    --yellow:     #f59e0b;
    --yellow-dk:  #d97706;
    --yellow-lt:  #fef3c7;
    --green:      #10b981;
    --green-dk:   #059669;
    --blue:       #2563eb;
    --sidebar-w:  165px;
    --bg:         #f8f7f4;
    --white:      #ffffff;
    --gray-50:    #f9fafb;
    --gray-100:   #f3f4f6;
    --gray-200:   #e5e7eb;
    --gray-400:   #9ca3af;
    --gray-600:   #4b5563;
    --gray-800:   #1f2937;
    --shadow-sm:  0 1px 3px rgba(0,0,0,.08);
    --shadow-md:  0 4px 16px rgba(0,0,0,.08);
    --shadow-lg:  0 8px 30px rgba(0,0,0,.10);
    --radius:     14px;
    --radius-sm:  8px;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body.ud-body {
    font-family: 'Poppins', sans-serif;
    background: var(--bg);
    color: var(--gray-800);
    display: flex;
    min-height: 100vh;
}

/* ============================================================
   SIDEBAR
   ============================================================ */
.ud-sidebar {
    width: var(--sidebar-w);
    min-height: 100vh;
    background: var(--red);
    display: flex;
    flex-direction: column;
    position: fixed;
    left: 0; top: 0;
    z-index: 100;
    padding: 0 0 20px;
}

.ud-sidebar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 20px 16px 16px;
    background: #b91c1c;
}

.ud-brand-icon {
    font-size: 1.4rem;
    color: var(--yellow);
    flex-shrink: 0;
}

.ud-brand-name {
    font-size: .88rem;
    font-weight: 800;
    color: white;
    line-height: 1.1;
}

.ud-brand-sub {
    font-size: .65rem;
    color: rgba(255,255,255,.7);
    margin-top: 1px;
}

.ud-sidebar-user {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 16px;
}

.ud-user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--yellow);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: .9rem;
    flex-shrink: 0;
}

.ud-user-name {
    font-size: .78rem;
    font-weight: 600;
    color: white;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 90px;
}

.ud-user-email {
    font-size: .62rem;
    color: rgba(255,255,255,.65);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 90px;
}

.ud-sidebar-divider {
    height: 1px;
    background: rgba(255,255,255,.2);
    margin: 0 16px 12px;
}

.ud-sidebar-nav {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 0 10px;
}

.ud-nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: var(--radius-sm);
    color: rgba(255,255,255,.8);
    font-size: .78rem;
    font-weight: 500;
    text-decoration: none;
    transition: background .15s, color .15s;
    cursor: pointer;
}

.ud-nav-item:hover {
    background: rgba(255,255,255,.15);
    color: white;
}

.ud-nav-item.active {
    background: white;
    color: var(--red);
    font-weight: 600;
}

.ud-nav-item.active svg { stroke: var(--red); }

.ud-sidebar-bottom {
    padding: 0 10px;
    display: flex;
    flex-direction: column;
    gap: 2px;
    border-top: 1px solid rgba(255,255,255,.2);
    padding-top: 12px;
    margin-top: 12px;
}

.ud-nav-logout { color: rgba(255,255,255,.7); }
.ud-nav-logout:hover { background: rgba(255,255,255,.12); color: white; }

/* ============================================================
   MAIN CONTENT
   ============================================================ */
.ud-main {
    margin-left: var(--sidebar-w);
    flex: 1;
    padding: 0 28px 40px;
    min-width: 0;
}

/* ============================================================
   TOPBAR
   ============================================================ */
.ud-topbar {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px 0 0;
    margin-bottom: 24px;
    position: relative;
}

.ud-topbar-left {
    display: flex;
    align-items: center;
    gap: 14px;
    flex: 1;
}

.ud-page-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(0,0,0,.15);
}

.ud-page-title {
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--gray-800);
    line-height: 1.2;
}

.ud-page-sub {
    font-size: .8rem;
    color: var(--gray-600);
    margin-top: 2px;
}

.ud-topbar-line {
    position: absolute;
    bottom: -12px;
    left: 0; right: 0;
    height: 3px;
    background: linear-gradient(to right, var(--red), var(--yellow), var(--green));
    border-radius: 2px;
}

/* ============================================================
   ALERTS
   ============================================================ */
.ud-alert {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    font-size: .82rem;
    font-weight: 500;
    margin-bottom: 20px;
}

.ud-alert-success {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
}

.ud-alert-error {
    background: #fee2e2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

/* ============================================================
   STAT CARDS
   ============================================================ */
.ud-stats-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin-bottom: 20px;
}

.ud-stats-3 { grid-template-columns: repeat(3, 1fr); }
.ud-stats-4 { grid-template-columns: repeat(4, 1fr); }

.ud-stat-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--gray-100);
    display: flex;
    align-items: center;
    gap: 16px;
}

.ud-stat-border-green { border-top: 3px solid #16a34a; }
.ud-stat-border-yellow { border-top: 3px solid var(--yellow); }
.ud-stat-border-blue { border-top: 3px solid var(--blue); }
.ud-stat-border-red { border-top: 3px solid var(--red); }

.ud-stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.ud-stat-num {
    font-size: 1.8rem;
    font-weight: 800;
    color: var(--gray-800);
    line-height: 1;
}

.ud-stat-label {
    font-size: .72rem;
    color: var(--gray-400);
    margin-top: 4px;
    font-weight: 500;
}

/* ============================================================
   CARDS
   ============================================================ */
.ud-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 22px;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--gray-100);
    margin-bottom: 20px;
}

.ud-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
    gap: 12px;
}

.ud-card-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
}

.ud-card-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.ud-card-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--gray-800);
}

/* ============================================================
   BUTTONS
   ============================================================ */
.ud-btn-red {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--red);
    color: white;
    border: none;
    padding: 9px 18px;
    border-radius: var(--radius-sm);
    font-size: .78rem;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    transition: background .15s, transform .1s;
    white-space: nowrap;
    text-decoration: none;
    position: relative;
}

.ud-btn-red:hover { background: var(--red-dark); transform: translateY(-1px); }

.ud-btn-yellow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, var(--yellow), var(--yellow-dk));
    color: white;
    border: none;
    padding: 9px 18px;
    border-radius: var(--radius-sm);
    font-size: .78rem;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    transition: opacity .15s, transform .1s;
    white-space: nowrap;
    position: relative;
}

.ud-btn-yellow:hover { opacity: .9; transform: translateY(-1px); }

.ud-btn-full { width: 100%; justify-content: center; padding: 12px; font-size: .85rem; }

.ud-btn-soon {
    font-size: .58rem;
    font-weight: 700;
    background: #fbbf24;
    color: #7c2d12;
    padding: 2px 5px;
    border-radius: 4px;
    letter-spacing: .5px;
}

.ud-btn-red-full {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--red);
    color: white;
    border: none;
    padding: 11px;
    border-radius: var(--radius-sm);
    font-size: .82rem;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    transition: background .15s;
}
.ud-btn-red-full:hover { background: var(--red-dark); }

.ud-btn-outline-sm {
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    color: var(--gray-600);
    border: 1.5px solid var(--gray-200);
    padding: 11px 20px;
    border-radius: var(--radius-sm);
    font-size: .82rem;
    font-weight: 500;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    transition: border-color .15s;
}
.ud-btn-outline-sm:hover { border-color: var(--gray-400); }

/* ============================================================
   FOTO GRID
   ============================================================ */
.ud-foto-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 12px;
}

.ud-foto-item {
    position: relative;
    border-radius: var(--radius-sm);
    overflow: hidden;
    aspect-ratio: 1;
    background: var(--gray-100);
}

.ud-foto-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .3s;
}

.ud-foto-item:hover img { transform: scale(1.04); }

.ud-foto-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    font-size: .62rem;
    font-weight: 700;
    padding: 3px 7px;
    border-radius: 4px;
    letter-spacing: .3px;
}

.ud-badge-approved { background: #dcfce7; color: #15803d; }
.ud-badge-pending  { background: #fef3c7; color: #92400e; }
.ud-badge-rejected { background: #fee2e2; color: #991b1b; }

.ud-foto-delete-form { position: absolute; bottom: 8px; right: 8px; }

.ud-foto-delete-btn {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background: rgba(220,38,38,.85);
    color: white;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .15s;
}

.ud-foto-delete-btn:hover { background: var(--red-dark); }

/* ============================================================
   EMPTY STATE
   ============================================================ */
.ud-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 32px 20px;
    gap: 10px;
}

.ud-empty-large { padding: 48px 20px; }

.ud-empty-bg {
    width: 72px;
    height: 72px;
    background: var(--gray-100);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.ud-empty-icon-gradient {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--red), var(--yellow));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(220,38,38,.2);
}

.ud-empty-text { font-size: .82rem; color: var(--gray-400); font-weight: 500; }

.ud-empty-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--gray-800);
}

.ud-empty-desc {
    font-size: .8rem;
    color: var(--gray-600);
    text-align: center;
    max-width: 280px;
}

/* ============================================================
   RESERVASI LIST (dashboard)
   ============================================================ */
.ud-reservasi-list { display: flex; flex-direction: column; gap: 0; }

.ud-reservasi-item {
    padding: 16px 0;
    border-bottom: 1px solid var(--gray-100);
}
.ud-reservasi-item:last-child { border-bottom: none; }

.ud-reservasi-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 10px;
}

.ud-reservasi-left {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.ud-reservasi-name { font-weight: 600; font-size: .9rem; }

.ud-reservasi-price {
    font-weight: 700;
    font-size: .9rem;
    color: var(--yellow-dk);
    white-space: nowrap;
}

.ud-reservasi-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

.ud-meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .75rem;
    color: var(--gray-600);
}

.ud-meta-label {
    font-size: .65rem;
    color: var(--gray-400);
    text-transform: uppercase;
    letter-spacing: .4px;
    display: block;
    line-height: 1;
}

/* ============================================================
   RESERVASI CARD (reservasi.php)
   ============================================================ */
.ud-reservasi-card { padding: 20px 22px; }

.ud-reservasi-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 18px;
}

.ud-booking-code {
    font-size: .72rem;
    color: var(--gray-400);
    margin-top: 4px;
}

.ud-harga-amount {
    font-weight: 700;
    font-size: 1rem;
    color: var(--red);
    text-align: right;
}

.ud-harga-label {
    font-size: .65rem;
    color: var(--gray-400);
    text-align: right;
}

.ud-reservasi-meta-detail {
    gap: 20px;
    margin-bottom: 16px;
}

.ud-reservasi-meta-detail .ud-meta-item {
    align-items: flex-start;
}

.ud-reservasi-actions {
    display: flex;
    gap: 10px;
    margin-top: 4px;
}

/* ============================================================
   STATUS BADGES
   ============================================================ */
.ud-badge-status {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: .68rem;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 20px;
    letter-spacing: .2px;
}

.ud-badge-confirmed { background: #dcfce7; color: #15803d; }
.ud-badge-pending   { background: #fef3c7; color: #92400e; }
.ud-badge-completed { background: #dbeafe; color: #1d4ed8; }
.ud-badge-cancelled { background: #fee2e2; color: #991b1b; }

/* ============================================================
   MODAL COMING SOON
   ============================================================ */
.ud-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.45);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    pointer-events: none;
    transition: opacity .2s;
    padding: 20px;
}

.ud-modal-overlay.active {
    opacity: 1;
    pointer-events: all;
}

.ud-modal {
    background: white;
    border-radius: 20px;
    padding: 36px 32px;
    max-width: 380px;
    width: 100%;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    transform: scale(.95);
    transition: transform .2s;
}

.ud-modal-overlay.active .ud-modal { transform: scale(1); }

.ud-modal-icon {
    width: 72px;
    height: 72px;
    background: linear-gradient(135deg, var(--red), var(--yellow));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    box-shadow: 0 8px 24px rgba(220,38,38,.2);
}

.ud-modal-title {
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--gray-800);
    margin-bottom: 10px;
}

.ud-modal-desc {
    font-size: .83rem;
    color: var(--gray-600);
    line-height: 1.6;
    margin-bottom: 18px;
}

.ud-modal-info {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    text-align: left;
    margin-bottom: 22px;
}

.ud-modal-info-title {
    font-size: .75rem;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 8px;
}

.ud-modal-info ul {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.ud-modal-info li {
    font-size: .78rem;
    color: #15803d;
    font-weight: 500;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width: 900px) {
    .ud-stats-4 { grid-template-columns: repeat(2, 1fr); }
    .ud-stats-3 { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 640px) {
    :root { --sidebar-w: 0px; }
    .ud-sidebar { display: none; }
    .ud-main { margin-left: 0; padding: 0 16px 40px; }
    .ud-stats-3, .ud-stats-4 { grid-template-columns: repeat(2, 1fr); }
    .ud-page-title { font-size: 1.1rem; }
    .ud-reservasi-card-top { flex-direction: column; }
}
    </style>
</head>
<body class="ud-body">

<?php $activePage = 'reservasi'; require __DIR__ . '/partials/sidebar.php'; ?>

<main class="ud-main">
    <div class="ud-topbar">
        <div class="ud-topbar-left">
            <div class="ud-page-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <svg width="22" height="22" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div>
                <h1 class="ud-page-title">Reservasi Saya</h1>
                <p class="ud-page-sub">Kelola dan lihat semua reservasi kunjungan Anda</p>
            </div>
        </div>
        <button class="ud-btn-red" onclick="showComingSoon()">
            <span class="ud-btn-soon">SOON</span>
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Reservasi
        </button>
        <div class="ud-topbar-line" style="background: linear-gradient(to right, #f59e0b, #dc2626);"></div>
    </div>

    <?php
    $reservasis = $reservasis ?? [];
    $totalKonfirmasi = count(array_filter($reservasis, fn($r) => ($r['status'] ?? '') === 'terjadwal'));
    $totalMenunggu   = count(array_filter($reservasis, fn($r) => ($r['status'] ?? '') === 'pending'));
    $totalSelesai    = count(array_filter($reservasis, fn($r) => ($r['status'] ?? '') === 'selesai'));
    $totalAll        = count($reservasis);
    ?>
    <div class="ud-stats-row ud-stats-4">
        <div class="ud-stat-card ud-stat-border-green">
            <div class="ud-stat-info"><div class="ud-stat-label">Dikonfirmasi</div><div class="ud-stat-num"><?= $totalKonfirmasi ?></div></div>
            <div class="ud-stat-icon" style="background:#dcfce7; color:#16a34a;"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9,11 12,14 22,4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg></div>
        </div>
        <div class="ud-stat-card ud-stat-border-yellow">
            <div class="ud-stat-info"><div class="ud-stat-label">Menunggu</div><div class="ud-stat-num"><?= $totalMenunggu ?></div></div>
            <div class="ud-stat-icon" style="background:#fef3c7; color:#d97706;"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg></div>
        </div>
        <div class="ud-stat-card ud-stat-border-blue">
            <div class="ud-stat-info"><div class="ud-stat-label">Selesai</div><div class="ud-stat-num"><?= $totalSelesai ?></div></div>
            <div class="ud-stat-icon" style="background:#dbeafe; color:#2563eb;"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg></div>
        </div>
        <div class="ud-stat-card ud-stat-border-red">
            <div class="ud-stat-info"><div class="ud-stat-label">Total</div><div class="ud-stat-num"><?= $totalAll ?></div></div>
            <div class="ud-stat-icon" style="background:#fee2e2; color:#dc2626;"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
        </div>
    </div>

    <?php if (!empty($reservasis)): ?>
        <?php foreach ($reservasis as $r):
            $st = $r['status'] ?? 'terjadwal';
            $borderMap = ['terjadwal'=>'#16a34a','selesai'=>'#2563eb','dibatalkan'=>'#dc2626','pending'=>'#d97706'];
            $stLabel = ['terjadwal'=>'Dikonfirmasi','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan','pending'=>'Menunggu'];
            $stClass = ['terjadwal'=>'confirmed','selesai'=>'completed','dibatalkan'=>'cancelled','pending'=>'pending'];
        ?>
        <div class="ud-card ud-reservasi-card" style="border-left:4px solid <?= $borderMap[$st] ?? '#e5e7eb' ?>;">
            <div class="ud-reservasi-card-top">
                <div>
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                        <span class="ud-reservasi-name"><?= htmlspecialchars($r['nama_kegiatan']) ?></span>
                        <span class="ud-badge-status ud-badge-<?= $stClass[$st] ?? 'confirmed' ?>"><?= $stLabel[$st] ?? $st ?></span>
                    </div>
                </div>
                <?php if (!empty($r['harga'])): ?>
                <div class="ud-reservasi-harga">
                    <div class="ud-harga-amount">Rp <?= number_format($r['harga'], 0, ',', '.') ?></div>
                    <div class="ud-harga-label">Total Harga</div>
                </div>
                <?php endif; ?>
            </div>
            <div class="ud-reservasi-meta ud-reservasi-meta-detail">
                <span class="ud-meta-item">
                    <svg width="14" height="14" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <div><div class="ud-meta-label">Tanggal Kunjungan</div><strong><?= date('l, j F Y', strtotime($r['tanggal'])) ?></strong></div>
                </span>
                <?php if (!empty($r['jam_mulai'])): ?>
                <span class="ud-meta-item">
                    <svg width="14" height="14" fill="none" stroke="#f59e0b" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>
                    <div><div class="ud-meta-label">Waktu</div><strong><?= date('H:i', strtotime($r['jam_mulai'])) ?> WIB</strong></div>
                </span>
                <?php endif; ?>
                <?php if (!empty($r['jumlah_peserta'])): ?>
                <span class="ud-meta-item">
                    <svg width="14" height="14" fill="none" stroke="#10b981" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    <div><div class="ud-meta-label">Jumlah Orang</div><strong><?= $r['jumlah_peserta'] ?> Orang</strong></div>
                </span>
                <?php endif; ?>
            </div>
            <?php if ($st === 'terjadwal'): ?>
            <div class="ud-reservasi-actions">
                <button class="ud-btn-red-full" onclick="alert('Fitur E-Ticket segera hadir!')">Lihat E-Ticket</button>
                <button class="ud-btn-outline-sm" onclick="alert('Detail segera hadir!')">Detail</button>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="ud-card">
            <div class="ud-empty-state ud-empty-large">
                <div class="ud-empty-icon-gradient" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
                    <svg width="36" height="36" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <h3 class="ud-empty-title">Belum Ada Reservasi</h3>
                <p class="ud-empty-desc">Tambahkan reservasi baru untuk kunjungan Anda!</p>
                <button class="ud-btn-red" onclick="showComingSoon()">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Reservasi
                </button>
            </div>
        </div>
    <?php endif; ?>
</main>

<div class="ud-modal-overlay" id="comingSoonModal" onclick="hideComingSoon(event)">
    <div class="ud-modal">
        <div class="ud-modal-icon"><svg width="32" height="32" fill="white" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></div>
        <h2 class="ud-modal-title">Coming Soon!</h2>
        <p class="ud-modal-desc">Fitur <strong>Tambah Reservasi</strong> sedang dalam pengembangan.</p>
        <div class="ud-modal-info">
            <p class="ud-modal-info-title">Untuk sementara, Anda dapat:</p>
            <ul><li>✓ Hubungi kami via WhatsApp</li><li>✓ Kunjungi langsung loket tiket</li><li>✓ Telepon ke customer service</li></ul>
        </div>
        <button class="ud-btn-red ud-btn-full" onclick="hideComingSoon()">Mengerti</button>
    </div>
</div>
<script>
function showComingSoon(){document.getElementById('comingSoonModal').classList.add('active');}
function hideComingSoon(e){if(!e||e.target===document.getElementById('comingSoonModal')){document.getElementById('comingSoonModal').classList.remove('active');}}
</script>
</body>
</html>
