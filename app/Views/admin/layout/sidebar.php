<?php
$segment = service('uri')->getSegment(1);
$user    = session('user') ?? 'Admin';
$initial = strtoupper(substr($user, 0, 1));
?>

<aside class="sidebar" id="adminSidebar">

    <div class="sidebar-brand">
        <div class="brand-logo">
            <i class="fa-solid fa-cow"></i>
        </div>
        <div>
            <h5>SIG PERSEBARAN HEWAN TERNAK BREBES</h5>
            <span>Admin Panel</span>
        </div>
    </div>

    <nav class="sidebar-nav">

        <div class="nav-label">Menu</div>

        <a href="<?= base_url('admin') ?>"
           class="menu-item <?= ($segment === 'admin') ? 'active' : '' ?>">
            <span class="menu-icon"><i class="fa-solid fa-gauge-high"></i></span>
            <span>Dashboard</span>
        </a>

        <a href="<?= base_url('populasi') ?>"
           class="menu-item <?= ($segment === 'populasi') ? 'active' : '' ?>">
            <span class="menu-icon"><i class="fa-solid fa-chart-bar"></i></span>
            <span>Data Populasi</span>
        </a>

        <a href="<?= base_url('kecamatan') ?>"
           class="menu-item <?= ($segment === 'kecamatan') ? 'active' : '' ?>">
            <span class="menu-icon"><i class="fa-solid fa-map-location-dot"></i></span>
            <span>Data Kecamatan</span>
        </a>

        <div class="nav-label" style="margin-top:10px;">Lainnya</div>

        <a href="<?= base_url('/') ?>" class="menu-item" target="_blank">
            <span class="menu-icon"><i class="fa-solid fa-globe"></i></span>
            <span>Lihat Website</span>
        </a>

        <a href="<?= base_url('logout') ?>"
           class="menu-item logout"
           onclick="return confirm('Yakin mau logout?')">
            <span class="menu-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
            <span>Logout</span>
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="user-avatar"><?= $initial ?></div>
        <div class="user-info">
            <small>Logged in as</small>
            <span><?= esc($user) ?></span>
        </div>
    </div>

</aside>

