<?php
// admin/partials/topbar.php
$admin_nama = $_SESSION['nama'] ?? 'Admin';
?>
<header class="adm-topbar">
    <div class="adm-topbar-left">
        <p class="adm-welcome-text">Welcome back,</p>
        <p class="adm-welcome-name"><?= htmlspecialchars($admin_nama) ?></p>
    </div>
    <div class="adm-topbar-right">
        <a href="index.php" class="adm-view-website" target="_blank">View Website</a>
    </div>
</header>
