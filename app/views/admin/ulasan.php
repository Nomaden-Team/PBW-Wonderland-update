<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ulasan - Wonderland Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<div class="adm-wrapper">
    <?php include __DIR__ . '/partials/topbar.php'; ?>
    <main class="adm-main">

        <div class="adm-page-header">
            <div>
                <h1 class="adm-page-title">Kelola Ulasan</h1>
                <p class="adm-page-sub">Manage ulasan & feedback pengunjung</p>
            </div>
        </div>

        <!-- Stat Cards Ulasan -->
        <div class="adm-ulasan-stats">
            <div class="adm-ulasan-stat-card" style="background:#D97706">
                <p class="adm-ulasan-stat-label">Total Ulasan</p>
                <p class="adm-ulasan-stat-value"><?= $total ?></p>
            </div>
            <div class="adm-ulasan-stat-card" style="background:#16A34A">
                <p class="adm-ulasan-stat-label">Published</p>
                <p class="adm-ulasan-stat-value"><?= $pub ?></p>
            </div>
            <div class="adm-ulasan-stat-card" style="background:#2563EB">
                <p class="adm-ulasan-stat-label">Pending</p>
                <p class="adm-ulasan-stat-value"><?= $pend ?></p>
            </div>
            <div class="adm-ulasan-stat-card" style="background:#9333EA">
                <p class="adm-ulasan-stat-label">Rata-rata Rating</p>
                <p class="adm-ulasan-stat-value"><?= $avg ?></p>
            </div>
        </div>

        <!-- Filter -->
        <div class="adm-card" style="margin-bottom:20px;padding:16px 20px;">
            <form method="GET" action="index.php" class="adm-filter-bar" style="margin:0">
                <input type="hidden" name="page" value="admin_ulasan">
                <div class="adm-search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="adm-search-input" placeholder="Cari ulasan..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <select name="status" class="adm-select-filter" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="published" <?= $filter==='published'?'selected':'' ?>>Published</option>
                    <option value="pending"   <?= $filter==='pending'?'selected':'' ?>>Pending</option>
                    <option value="hidden"    <?= $filter==='hidden'?'selected':'' ?>>Hidden</option>
                </select>
            </form>
        </div>

        <!-- Daftar Ulasan -->
        <div class="adm-ulasan-list">
        <?php if (empty($ulasans)): ?>
            <div class="adm-card adm-empty">Tidak ada ulasan ditemukan</div>
        <?php else: ?>
        <?php foreach ($ulasans as $ul): ?>
        <div class="adm-ulasan-item">
            <div class="adm-ulasan-content">
                <div class="adm-ulasan-top">
                    <div>
                        <p class="adm-ulasan-name"><?= htmlspecialchars($ul['nama']) ?>
                            <span class="adm-stars">
                                <?php for ($i=1; $i<=5; $i++): ?>
                                    <i class="<?= $i <= $ul['rating'] ? 'fas' : 'far' ?> fa-star"></i>
                                <?php endfor; ?>
                            </span>
                        </p>
                        <p class="adm-ulasan-email"><?= htmlspecialchars($ul['email']) ?></p>
                    </div>
                    <span class="adm-badge adm-badge-<?= strtolower($ul['status']) ?>"><?= ucfirst($ul['status']) ?></span>
                </div>
                <span class="adm-ulasan-wahana-tag"><?= htmlspecialchars($ul['nama_wahana'] ?? '-') ?></span>
                <p class="adm-ulasan-text"><?= htmlspecialchars($ul['komentar']) ?></p>
                <div class="adm-ulasan-meta">
                    <span><?= $ul['created_at'] ?></span>
                    <span><i class="far fa-thumbs-up"></i> <?= $ul['likes'] ?? 0 ?> likes</span>
                </div>
            </div>
            <div class="adm-ulasan-actions">
                <a href="#" class="adm-btn-detail"><i class="far fa-eye"></i> Detail</a>
                <?php if ($ul['status'] !== 'hidden'): ?>
                <form method="POST" action="index.php?page=admin_ulasan">
                    <input type="hidden" name="action" value="hide">
                    <input type="hidden" name="id" value="<?= $ul['id'] ?>">
                    <button type="submit" class="adm-btn-hide">Hide</button>
                </form>
                <?php else: ?>
                <form method="POST" action="index.php?page=admin_ulasan">
                    <input type="hidden" name="action" value="publish">
                    <input type="hidden" name="id" value="<?= $ul['id'] ?>">
                    <button type="submit" class="adm-btn-approve" style="width:auto;padding:6px 14px">Publish</button>
                </form>
                <?php endif; ?>
                <form method="POST" action="index.php?page=admin_ulasan" onsubmit="return confirm('Hapus ulasan ini?')">
                    <input type="hidden" name="action" value="hapus">
                    <input type="hidden" name="id" value="<?= $ul['id'] ?>">
                    <button type="submit" class="adm-btn-icon del"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
        </div>
    </main>
</div>
<button class="adm-help-btn">?</button>
</body>
</html>
