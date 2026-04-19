<?php $active_page = $active_page ?? 'dashboard'; ?>
<aside class="adm-sidebar">
    <div class="adm-sidebar-brand" style="padding: 2rem 1.5rem;">
        <span style="color: #1a1a1a; font-weight: 800; font-size: 1.4rem;">Wonder<span style="color: #dc3545;">land</span></span>
    </div>

    <nav class="adm-nav">
        <p style="font-size: 0.65rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; padding-left: 1.8rem; margin-bottom: 10px; letter-spacing: 0.5px;">Main Menu</p>
        
        <a href="index.php?page=admin_dashboard" class="adm-nav-link <?= $active_page === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
        </a>
        <a href="index.php?page=admin_reservasi" class="adm-nav-link <?= $active_page === 'reservasi' ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i> <span>Reservasi</span>
        </a>
        <a href="index.php?page=admin_wahana" class="adm-nav-link <?= $active_page === 'wahana' ? 'active' : '' ?>">
            <i class="bi bi-ticket-perforated"></i> <span>Wahana</span>
        </a>

        <p style="font-size: 0.65rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; padding-left: 1.8rem; margin-top: 25px; margin-bottom: 10px; letter-spacing: 0.5px;">Secondary</p>

        <a href="index.php?page=admin_ulasan" class="adm-nav-link <?= $active_page === 'ulasan' ? 'active' : '' ?>">
            <i class="bi bi-chat-left-text"></i> <span>Ulasan</span>
        </a>
        <a href="index.php?page=admin_foto_user" class="adm-nav-link <?= $active_page === 'foto_user' ? 'active' : '' ?>">
            <i class="bi bi-images"></i> <span>Foto User</span>
        </a>
        <a href="index.php?page=admin_pricelist" class="adm-nav-link <?= $active_page === 'pricelist' ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> <span>Price List</span>
        </a>
    </nav>
</aside>