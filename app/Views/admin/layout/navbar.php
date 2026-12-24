<?php
$segment = service('uri')->getSegment(1);
$pageMap = [
    'admin'     => 'Dashboard',
    'populasi'  => 'Data Populasi',
    'kecamatan' => 'Data Kecamatan',
];
$pageTitle = $pageMap[$segment] ?? 'Admin';
?>

<header class="topnav">

    <div class="topnav-left">
        <button class="btn-toggle" onclick="toggleSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="breadcrumb-nav">
            <span><i class="fa-solid fa-house" style="font-size:10px;"></i></span>
            <span style="color:#cbd5e1;">/</span>
            <b><?= $pageTitle ?></b>
        </div>
    </div>

    <div class="topnav-right">

        <div class="nav-pill d-none d-md-flex">
            <i class="fa-regular fa-calendar" style="color:#94a3b8;font-size:11px;"></i>
            <span style="color:var(--muted);" id="topDate">—</span>
        </div>

        <div class="nav-pill">
            <i class="fa-solid fa-circle-user" style="color:var(--primary);font-size:13px;"></i>
            <span><?= esc(session('user') ?? 'Admin') ?></span>
        </div>

        <a href="<?= base_url('logout') ?>"
           class="nav-pill danger d-none d-md-flex"
           onclick="return confirm('Yakin mau logout?')">
            <i class="fa-solid fa-right-from-bracket" style="font-size:12px;"></i>
        </a>

    </div>

</header>

<script>
(function(){
    const d = new Date();
    const el = document.getElementById('topDate');
    if (el) el.textContent = d.toLocaleDateString('id-ID', {weekday:'short', day:'numeric', month:'short', year:'numeric'});
})();
</script>
