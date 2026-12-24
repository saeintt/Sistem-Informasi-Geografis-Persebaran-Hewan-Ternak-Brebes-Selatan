<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | SIG PERSEBARAN HEWAN TERNAK BREBES</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;0,9..40,900;1,9..40,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        :root {
            --primary:      #0a3d39;
            --primary-mid:  #1a5c55;
            --primary-light:#e8f4f3;
            --text:         #1e293b;
            --muted:        #64748b;
            --bg:           #f4f7f6;
            --card:         #ffffff;
            --sidebar-w:    240px;
            --radius:       14px;
            --shadow:       0 2px 12px rgba(10,61,57,0.08);
            --shadow-hover: 0 8px 28px rgba(10,61,57,0.14);
            --transition:   0.25s cubic-bezier(.4,0,.2,1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--primary);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 1100;
            box-shadow: 2px 0 20px rgba(0,0,0,0.15);
            transition: left var(--transition);
        }

        .sidebar-brand {
            padding: 22px 18px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 10px;
        }

        .sidebar-brand .brand-logo {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.12);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: rgba(255,255,255,0.90);
            flex-shrink: 0;
        }

        .sidebar-brand h5 {
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            margin: 0;
            line-height: 1.3;
        }

        .sidebar-brand span {
            color: rgba(255,255,255,0.45);
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            display: block;
        }

        .sidebar-nav {
            flex: 1;
            padding: 14px 10px;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 700;
            color: rgba(255,255,255,0.30);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 8px 10px 6px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            margin: 2px 0;
            border-radius: 10px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: var(--transition);
        }

        .menu-item .menu-icon {
            width: 30px; height: 30px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px;
            background: rgba(255,255,255,0.06);
            flex-shrink: 0;
            transition: var(--transition);
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }

        .menu-item:hover .menu-icon {
            background: rgba(255,255,255,0.14);
        }

        .menu-item.active {
            background: rgba(255,255,255,0.12);
            color: #fff;
            font-weight: 600;
        }

        .menu-item.active .menu-icon {
            background: rgba(255,255,255,0.20);
            color: #fff;
        }

        .menu-item.logout { color: rgba(255,150,150,0.75); }
        .menu-item.logout:hover {
            background: rgba(239,68,68,0.12);
            color: #fca5a5;
        }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 10px;
        }

        .user-avatar {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; color: #fff;
            font-weight: 700; flex-shrink: 0;
        }

        .user-info small { color: rgba(255,255,255,0.35); font-size: 10px; display: block; }
        .user-info span  { color: rgba(255,255,255,0.85); font-weight: 600; font-size: 12px; display: block; }

        /* ===== TOPNAV ===== */
        .topnav {
            position: fixed;
            top: 0; left: var(--sidebar-w); right: 0;
            height: 56px;
            background: #fff;
            border-bottom: 1px solid #e8f0ef;
            display: flex; align-items: center;
            padding: 0 20px;
            z-index: 1050;
            box-shadow: 0 1px 8px rgba(10,61,57,0.06);
            transition: left var(--transition);
        }

        .topnav-left { display: flex; align-items: center; gap: 12px; flex: 1; }

        .btn-toggle {
            width: 34px; height: 34px;
            background: var(--bg);
            border: none; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--primary);
            font-size: 14px; transition: var(--transition);
        }
        .btn-toggle:hover { background: var(--primary-light); }

        .breadcrumb-nav { display: flex; align-items: center; gap: 6px; }
        .breadcrumb-nav span { font-size: 12px; color: #94a3b8; }
        .breadcrumb-nav b { font-size: 13px; color: var(--text); font-weight: 600; }

        .topnav-right { display: flex; align-items: center; gap: 8px; }

        .nav-pill {
            display: flex; align-items: center; gap: 7px;
            padding: 6px 12px;
            background: var(--bg);
            border-radius: 8px;
            font-size: 12px; font-weight: 500;
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
        }
        .nav-pill:hover { background: var(--primary-light); color: var(--primary); }
        .nav-pill.danger { color: #b91c1c; }
        .nav-pill.danger:hover { background: #fee2e2; }

        /* ===== CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-w);
            padding-top: 56px;
            min-height: 100vh;
        }

        .content-wrapper { padding: 24px 24px 40px; }

        /* ===== OVERLAY ===== */
        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.40);
            z-index: 1090;
        }

        /* ===== CARDS ===== */
        .card-premium {
            background: var(--card);
            border: 1px solid rgba(10,61,57,0.06);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        .card-premium:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        /* STAT CARDS */
        .stat-card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 20px;
            border: 1px solid rgba(10,61,57,0.06);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
            flex-shrink: 0;
        }

        /* Semua stat icon pakai warna tema hijau dengan variasi opacity */
        .stat-icon.green  { background: var(--primary); }
        .stat-icon.blue   { background: var(--primary-mid); }
        .stat-icon.amber  { background: #1a6b63; }
        .stat-icon.purple { background: #0d5249; }
        .stat-icon.teal   { background: var(--primary); }

        .stat-bar.green  { background: var(--primary); }
        .stat-bar.blue   { background: var(--primary-mid); }
        .stat-bar.amber  { background: #1a6b63; }
        .stat-bar.purple { background: #0d5249; }

        .stat-label { font-size: 11px; color: var(--muted); font-weight: 500; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 24px; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-sub   { font-size: 11px; margin-top: 5px; font-weight: 500; color: var(--muted); }

        /* ===== TABLES ===== */
        .table { margin: 0; }

        .table thead th {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 12px 16px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            border-color: #f1f5f9;
            font-size: 13px;
        }

        .table tbody tr { transition: var(--transition); }
        .table tbody tr:hover { background: #f8faf9; }

        .badge-num {
            background: var(--primary-light);
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 7px;
            font-weight: 700;
            font-size: 12px;
            display: inline-block;
            min-width: 32px;
            text-align: center;
        }

        .kec-name { font-weight: 600; color: var(--primary); }

        /* ===== BUTTONS ===== */
        .btn-modern {
            background: var(--primary);
            border: none; color: #fff;
            padding: 9px 18px;
            border-radius: 10px;
            font-weight: 600; font-size: 13px;
            transition: var(--transition);
            display: inline-flex; align-items: center; gap: 7px;
        }
        .btn-modern:hover {
            background: var(--primary-mid);
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-edit-modern {
            background: #fef9c3; color: #854d0e;
            border: none; padding: 6px 12px;
            border-radius: 8px; font-size: 12px;
            font-weight: 600; cursor: pointer;
            transition: var(--transition);
            display: inline-flex; align-items: center; gap: 5px;
        }
        .btn-edit-modern:hover { background: #fde68a; }

        .btn-delete-modern {
            background: #fee2e2; color: #b91c1c;
            border: none; padding: 6px 12px;
            border-radius: 8px; font-size: 12px;
            font-weight: 600; cursor: pointer;
            transition: var(--transition);
            display: inline-flex; align-items: center; gap: 5px;
            text-decoration: none;
        }
        .btn-delete-modern:hover { background: #fecaca; }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .page-title h4 { margin: 0; font-weight: 700; color: var(--text); font-size: 18px; }
        .page-title p  { margin: 3px 0 0; font-size: 12px; color: var(--muted); }

        /* ===== MODALS ===== */
        .modal-premium .modal-content {
            border: none; border-radius: 16px;
            box-shadow: 0 16px 48px rgba(0,0,0,0.18);
            overflow: hidden;
        }
        .modal-premium .modal-header {
            background: var(--primary);
            color: #fff; border: none; padding: 18px 22px;
        }
        .modal-premium .modal-header .btn-close { filter: invert(1) brightness(2); }
        .modal-premium .modal-body {
            padding: 22px; max-height: 72vh; overflow-y: auto;
        }
        .modal-premium .modal-body label {
            font-weight: 600; font-size: 11px; color: var(--primary);
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 5px; display: block;
        }
        .modal-premium .form-control, .modal-premium .form-select {
            border-radius: 10px; padding: 10px 13px;
            border: 1.5px solid #e2e8f0; font-size: 13px;
            transition: var(--transition);
        }
        .modal-premium .form-control:focus, .modal-premium .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(10,61,57,0.10);
        }
        .modal-premium .modal-footer { border: none; padding: 14px 22px; background: #f8fafc; }

        /* Pastikan modal selalu di tengah area konten, bukan terhalang sidebar */
        @media (min-width: 992px) {
            .modal { padding-left: var(--sidebar-w) !important; }
        }

        .btn-save {
            background: var(--primary);
            border: none; color: #fff;
            padding: 9px 20px; border-radius: 10px;
            font-weight: 700; font-size: 13px;
            transition: var(--transition);
            display: inline-flex; align-items: center; gap: 7px;
        }
        .btn-save:hover { background: var(--primary-mid); color: #fff; }

        .btn-update {
            background: #b45309;
            border: none; color: #fff;
            padding: 9px 20px; border-radius: 10px;
            font-weight: 700; font-size: 13px;
            transition: var(--transition);
            display: inline-flex; align-items: center; gap: 7px;
        }
        .btn-update:hover { background: #92400e; color: #fff; }

        /* ===== FILTER SELECT ===== */
        .filter-select {
            border-radius: 10px; padding: 8px 13px;
            border: 1.5px solid #e2e8f0; font-weight: 500;
            font-size: 13px; min-width: 150px;
            transition: var(--transition); background: #fff;
        }
        .filter-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(10,61,57,0.10);
            outline: none;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            padding: 48px 20px; text-align: center; color: #cbd5e1;
        }
        .empty-state i { font-size: 40px; display: block; margin-bottom: 12px; }
        .empty-state h6 { color: #94a3b8; font-weight: 600; margin-bottom: 5px; }
        .empty-state p { font-size: 13px; }

        /* ===== ALERT ===== */
        .alert { border-radius: 10px; border: none; font-size: 13px; font-weight: 500; }

        /* ===== WELCOME BOX ===== */
        .welcome-box {
            background: var(--primary);
            border-radius: var(--radius);
            padding: 20px 24px;
            color: #fff;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; border: none; box-shadow: none; }
        ::-webkit-scrollbar-thumb {
            background: rgba(10,61,57,0.28);
            border-radius: 100px;
        }
        ::-webkit-scrollbar-thumb:hover { background: rgba(10,61,57,0.50); }
        ::-webkit-scrollbar-corner { background: transparent; }
        * { scrollbar-width: thin; scrollbar-color: rgba(10,61,57,0.28) transparent; }

        /* ===== ANIMATION ===== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeInUp 0.4s ease forwards; }
        .delay-1 { animation-delay: 0.05s; opacity: 0; }
        .delay-2 { animation-delay: 0.10s; opacity: 0; }
        .delay-3 { animation-delay: 0.15s; opacity: 0; }
        .delay-4 { animation-delay: 0.20s; opacity: 0; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .sidebar { left: calc(-1 * var(--sidebar-w)); }
            .sidebar.open { left: 0; }
            .sidebar-overlay.show { display: block; }
            .topnav { left: 0; }
            .main-content { margin-left: 0; }
        }
        @media (max-width: 576px) {
            .content-wrapper { padding: 16px 14px 32px; }
            .stat-value { font-size: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<?= $this->include('admin/layout/sidebar') ?>
<?= $this->include('admin/layout/navbar') ?>

<div class="main-content">
    <div class="content-wrapper">
        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById('adminSidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('show');
        if (window.map) setTimeout(() => window.map.invalidateSize(), 280);
    }
    function closeSidebar() {
        document.getElementById('adminSidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
    function animateCounter(el) {
        const target = parseFloat(el.dataset.target.replace(/,/g, '')) || 0;
        const isDecimal = el.dataset.target.includes('.');
        let start = 0;
        const duration = 1000;
        const step = target / (duration / 16);
        const timer = setInterval(() => {
            start += step;
            if (start >= target) { start = target; clearInterval(timer); }
            el.textContent = isDecimal
                ? start.toFixed(1)
                : new Intl.NumberFormat('id-ID').format(Math.floor(start));
        }, 16);
    }
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-target]').forEach(el => animateCounter(el));
    });
</script>
</body>
</html>


