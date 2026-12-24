<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIG PERSEBARAN HEWAN TERNAK BREBES | Sistem Informasi Geografis</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;0,9..40,900;1,9..40,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
:root {
    --primary:       #0a3d39;
    --primary-mid:   #1a5c55;
    --accent:        #ffffff;
    --accent-light:  #ffffff;
    --text:          #1e293b;
    --muted:         #64748b;
    --bg:            #f0f4f4;
    --card:          #ffffff;
    --radius:        18px;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }

body {
    font-family: 'DM Sans', 'Segoe UI', sans-serif;
    background: var(--bg);
    color: var(--text);
    overflow-x: hidden;
}

/* ===================== NAVBAR ===================== */
.navbar {
    position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 40px; height: 62px;
    background: rgba(8,40,37,0.80);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    transition: all 0.4s ease;
}
.navbar.scrolled {
    background: rgba(8,40,37,0.97);
    box-shadow: 0 2px 24px rgba(0,0,0,0.30);
    height: 56px;
}
.nav-brand {
    display: flex; align-items: center;
    color: #fff; font-weight: 700; font-size: 15px;
    text-decoration: none; letter-spacing: 0.2px;
}
.nav-brand .brand-icon { display: none; }
.nav-links {
    display: flex; align-items: center; gap: 0;
}
.nav-links a {
    color: rgba(255,255,255,0.70);
    text-decoration: none; font-size: 13px; font-weight: 500;
    padding: 6px 13px; border-radius: 7px;
    transition: all 0.2s;
    letter-spacing: 0.1px;
}
.nav-links a:hover, .nav-links a.active {
    background: rgba(255,255,255,0.10); color: #fff;
}
.nav-btn {
    background: rgba(255,255,255,0.12) !important;
    border: 1px solid rgba(255,255,255,0.25) !important;
    color: #fff !important; font-weight: 600 !important;
    padding: 6px 16px !important; border-radius: 8px !important;
    font-size: 13px !important;
    margin-left: 6px;
}
.nav-btn:hover {
    background: rgba(255,255,255,0.20) !important;
    color: #fff !important;
}
.nav-logout {
    color: rgba(255,255,255,0.55) !important;
    font-size: 12px !important;
}
.nav-logout:hover { color: rgba(255,255,255,0.85) !important; }
.hamburger { display: none; background: none; border: none; color: #fff; font-size: 18px; cursor: pointer; }
</style>

<style>
/* ===================== HERO ===================== */
.hero {
    min-height: 100vh;
    background:
        linear-gradient(175deg, rgba(4,22,20,0.80) 0%, rgba(8,40,37,0.60) 50%, rgba(4,22,20,0.78) 100%),
        url('https://images.unsplash.com/photo-1500595046743-cd271d694d30?q=80&w=1920') center/cover no-repeat fixed;
    display: flex; align-items: center; justify-content: center;
    text-align: center; flex-direction: column;
    padding: 100px 24px 80px;
    position: relative; overflow: hidden;
}
.hero::after {
    content: ''; position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
    pointer-events: none; opacity: 0.5;
}
.hero::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(ellipse 80% 60% at 50% 50%, transparent 40%, rgba(0,0,0,0.50) 100%);
    pointer-events: none;
}
.hero-lines {
    position: absolute; inset: 0; pointer-events: none; overflow: hidden;
}
.hero-lines span {
    position: absolute; border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.04);
    animation: ringPulse 8s ease-in-out infinite;
}
.hero-lines span:nth-child(1) { width: 600px; height: 600px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: 0s; }
.hero-lines span:nth-child(2) { width: 420px; height: 420px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: 2s; }
.hero-lines span:nth-child(3) { width: 260px; height: 260px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: 4s; }

.hero-inner { position: relative; z-index: 2; max-width: 700px; margin: 0 auto; }

.hero-badge {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.16);
    backdrop-filter: blur(12px);
    color: rgba(255,255,255,0.85); font-size: 10px; font-weight: 700;
    padding: 6px 15px; border-radius: 100px;
    margin-bottom: 20px; letter-spacing: 2px; text-transform: uppercase;
    animation: fadeInDown 0.8s ease;
}
.hero h1 {
    font-size: clamp(32px, 5vw, 58px);
    font-weight: 900; color: #fff;
    line-height: 1.08; letter-spacing: -1px;
    margin-bottom: 16px;
    animation: fadeInUp 0.9s ease 0.1s both;
    text-shadow: 0 2px 30px rgba(0,0,0,0.25);
    text-transform: uppercase;
}
.hero h1 span { color: #fff; opacity: 1; font-weight: 900; }
.hero-sub {
    font-size: 11px; font-weight: 700; letter-spacing: 3px;
    text-transform: uppercase; color: rgba(255,255,255,0.45);
    margin-bottom: 8px; display: block;
    animation: fadeInUp 0.9s ease 0.05s both;
}
.hero p {
    max-width: 480px; margin: 0 auto; font-size: 14px;
    color: rgba(255,255,255,0.62); line-height: 1.80;
    margin-bottom: 36px;
    animation: fadeInUp 0.9s ease 0.2s both;
    font-weight: 400;
}
.hero-btns {
    display: flex; gap: 12px; flex-wrap: wrap; justify-content: center;
    animation: fadeInUp 0.9s ease 0.3s both;
}
.btn-hero-primary {
    background: #fff;
    color: #0a3d39; font-weight: 700; font-size: 13px;
    padding: 12px 26px; border-radius: 10px;
    text-decoration: none; border: none; cursor: pointer;
    transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px;
    box-shadow: 0 6px 24px rgba(0,0,0,0.22);
    letter-spacing: 0.1px;
}
.btn-hero-primary:hover {
    transform: translateY(-2px); box-shadow: 0 12px 32px rgba(0,0,0,0.30);
    background: rgba(255,255,255,0.93); color: #0a3d39;
}
.btn-hero-outline {
    background: transparent; border: 1.5px solid rgba(255,255,255,0.35);
    color: #fff; font-weight: 600; font-size: 13px;
    padding: 11px 26px; border-radius: 10px;
    text-decoration: none; transition: all 0.3s;
    display: inline-flex; align-items: center; gap: 8px;
    backdrop-filter: blur(8px); letter-spacing: 0.1px;
}
.btn-hero-outline:hover {
    background: rgba(255,255,255,0.10); border-color: rgba(255,255,255,0.60);
    color: #fff; transform: translateY(-2px);
}
/* Stats bar */
.hero-stats { display: none; }
.hero-divider { display: none; }

/* ===================== SECTIONS ===================== */
.section { padding: 80px 0; }
.section-header { text-align: center; margin-bottom: 52px; }
.section-header .tag {
    display: inline-block; background: #f1f5f9; color: #475569;
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1.5px; padding: 5px 14px; border-radius: 100px;
    margin-bottom: 14px;
}
.section-header h2 { font-size: clamp(26px, 4vw, 38px); font-weight: 800; color: var(--text); line-height: 1.2; margin-bottom: 12px; }
.section-header p { color: var(--muted); font-size: 15px; max-width: 540px; margin: 0 auto; line-height: 1.7; }

/* CONTAINER */
.wrap { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

/* ===================== MAP ===================== */
.map-section { background: #f8fafc; padding: 64px 0; }
.map-card {
    background: #fff; border-radius: var(--radius);
    box-shadow: 0 4px 24px rgba(0,0,0,0.07);
    overflow: hidden; border: 1px solid rgba(0,0,0,0.06);
}
.map-card-header {
    padding: 14px 20px;
    background: #fff;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;
}
.map-card-header h3 { font-size: 14px; font-weight: 600; color: var(--text); margin: 0; }
.map-card-toolbar {
    display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
}
.map-select {
    border-radius: 8px; border: 1px solid #e2e8f0;
    padding: 6px 10px; font-size: 12px; font-weight: 500;
    color: var(--text); background: #f8fafc;
    cursor: pointer; outline: none;
    transition: border-color 0.2s;
    font-family: inherit;
}
.map-select:focus { border-color: var(--primary); background: #fff; }
.map-hint { font-size: 11px; color: #94a3b8; white-space: nowrap; }
#map { height: 520px; }
@media (max-width: 768px) { #map { height: 360px; } }

/* Stats bar di bawah peta */
.map-stats-bar {
    display: flex; align-items: center; justify-content: center;
    padding: 18px 24px;
    border-top: 1px solid #f1f5f9;
    background: #fff;
    gap: 0;
}
.map-stat-item {
    flex: 1; text-align: center; padding: 4px 16px;
}
.map-stat-num {
    font-size: 22px; font-weight: 900;
    color: var(--primary); display: block;
    line-height: 1; letter-spacing: -0.5px;
}
.map-stat-lbl {
    font-size: 10px; color: var(--muted);
    font-weight: 600; margin-top: 4px; display: block;
    text-transform: uppercase; letter-spacing: 1.5px;
}
.map-stat-divider {
    width: 1px; height: 36px;
    background: #e2e8f0; flex-shrink: 0;
}

/* ===================== JENIS CARD SOUND ===================== */
.jenis-card { cursor: pointer; }
.jenis-card .sound-ripple {
    position: absolute; inset: 0; border-radius: 16px;
    pointer-events: none;
    background: radial-gradient(circle, rgba(10,61,57,0.18) 0%, transparent 70%);
    opacity: 0; transform: scale(0.8);
    transition: opacity 0.4s ease, transform 0.4s ease;
}
.jenis-card.playing .sound-ripple {
    opacity: 1; transform: scale(1);
}
.jenis-card .sound-icon {
    position: absolute; top: 8px; right: 10px;
    font-size: 11px; color: rgba(10,61,57,0.35);
    transition: color 0.2s, transform 0.2s;
}
.jenis-card:hover .sound-icon { color: rgba(10,61,57,0.65); }
.jenis-card.playing .sound-icon {
    color: var(--primary); transform: scale(1.3);
    animation: soundPulse 0.5s ease infinite alternate;
}
@keyframes soundPulse {
    from { transform: scale(1.1); }
    to   { transform: scale(1.4); }
}
/* Toast notif kecil */
#soundToast {
    position: fixed; bottom: 28px; left: 50%; transform: translateX(-50%) translateY(20px);
    background: rgba(10,61,57,0.92); color: #fff;
    padding: 9px 20px; border-radius: 100px;
    font-size: 12px; font-weight: 600; font-family: 'DM Sans', sans-serif;
    pointer-events: none; opacity: 0;
    transition: opacity 0.3s, transform 0.3s;
    z-index: 9999; white-space: nowrap;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.25);
}
.jenis-section { background: var(--bg); }
.jenis-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 16px;
}
@media (max-width: 991px) { .jenis-grid { grid-template-columns: repeat(4, 1fr); } }
@media (max-width: 768px)  { .jenis-grid { grid-template-columns: repeat(2, 1fr); } }

.jenis-card {
    background: var(--card);
    border-radius: 16px;
    padding: 24px 14px 20px;
    text-align: center;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    transition: all 0.35s cubic-bezier(.4,0,.2,1);
    cursor: default; position: relative; overflow: hidden;
}
.jenis-card::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(10,61,57,0.06), transparent);
    opacity: 0; transition: opacity 0.3s;
}
.jenis-card:hover { transform: translateY(-8px); box-shadow: 0 16px 40px rgba(0,0,0,0.12); }
.jenis-card:hover::before { opacity: 1; }
.jenis-img {
    width: 82px; height: 82px;
    object-fit: cover; border-radius: 14px;
    margin: 0 auto 14px; display: block;
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
    transition: transform 0.35s;
}
.jenis-card:hover .jenis-img { transform: scale(1.08); }
.jenis-card h5 { font-size: 14px; font-weight: 700; color: var(--text); margin-bottom: 8px; }
.jenis-card p { font-size: 12px; color: var(--muted); line-height: 1.6; margin: 0; }
</style>

<style>
/* ===================== DATA TABLE ===================== */
.data-section { background: #fff; padding: 64px 0; }
.table-card {
    background: var(--card); border-radius: var(--radius);
    box-shadow: 0 4px 24px rgba(0,0,0,0.06);
    overflow: hidden; border: 1px solid rgba(0,0,0,0.06);
}
.table-card-header {
    padding: 16px 20px 0;
    border-bottom: 1px solid #f1f5f9;
}
.table-card-header h4 { font-size: 14px; font-weight: 600; margin: 0 0 12px; color: var(--text); }
.table-card-toolbar {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    padding-bottom: 12px;
}
.table-filter-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 12px; border-radius: 7px; font-size: 11px; font-weight: 600;
    cursor: pointer; border: 1px solid #e2e8f0; background: #f8fafc;
    color: var(--muted); transition: all 0.2s; font-family: inherit;
}
.table-filter-btn.active, .table-filter-btn:hover {
    background: var(--primary); color: #fff; border-color: var(--primary);
}
.data-table { width: 100%; border-collapse: collapse; font-size: 12px; }
.data-table thead th {
    background: var(--primary);
    color: #fff; padding: 11px 12px; text-align: center;
    font-size: 11px; font-weight: 600; text-transform: uppercase;
    letter-spacing: 0.3px; white-space: nowrap; border: none;
}
.data-table tbody td {
    padding: 10px 12px; text-align: center;
    border-bottom: 1px solid #f1f5f9; font-size: 12px;
}
.data-table tbody tr:last-child td { border-bottom: none; }
.data-table tbody tr { transition: background 0.15s; }
.data-table tbody tr:hover { background: #f8fafc; }
.data-table .kec-col { text-align: left; font-weight: 600; color: var(--primary); font-size: 12px; }
.data-table tfoot td { background: #f8fafc; font-weight: 700; color: var(--text); padding: 11px 12px; }
.total-badge {
    display: inline-block; background: #f1f5f9;
    color: var(--primary); font-weight: 700; font-size: 12px;
    padding: 3px 8px; border-radius: 6px;
}

/* ===================== KONTAK ===================== */
.kontak-section { background: var(--bg); padding: 64px 0; }
.kontak-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
@media (max-width: 768px) { .kontak-grid { grid-template-columns: 1fr; } }
.kontak-card {
    background: var(--card); border-radius: var(--radius);
    padding: 32px; border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 24px rgba(0,0,0,0.06);
}
.kontak-card h4 { font-size: 17px; font-weight: 700; color: var(--text); margin-bottom: 24px; text-align: center; }
.info-item {
    display: flex; gap: 14px; margin-bottom: 18px;
    padding-bottom: 16px; border-bottom: 1px solid #f1f5f9;
}
.info-item:last-child { border-bottom: none; margin-bottom: 0; }
.info-icon {
    width: 40px; height: 40px; border-radius: 11px;
    background: #f1f5f9; color: #475569;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; flex-shrink: 0; margin-top: 2px;
}
.info-item b { font-size: 13px; font-weight: 700; color: var(--text); display: block; margin-bottom: 2px; }
.info-item a { color: var(--primary); text-decoration: none; font-size: 13px; }
.info-item a:hover { text-decoration: underline; }
.info-item p { margin: 0; color: var(--muted); font-size: 13px; }
.about-text { color: var(--muted); font-size: 14px; line-height: 1.8; text-align: justify; }

/* ===================== FOOTER ===================== */
.footer {
    background: linear-gradient(135deg, #051e1c, #0a3d39);
    color: rgba(255,255,255,0.55); padding: 32px 24px; text-align: center;
    border-top: 1px solid rgba(255,255,255,0.06);
}
.footer p { margin: 0; font-size: 13px; }
.footer a { color: rgba(255,255,255,0.80); text-decoration: none; }
.footer a:hover { color: #fff; text-decoration: underline; }

/* ===================== POPUP ===================== */
.leaflet-popup-content-wrapper {
    border-radius: 16px; padding: 0; overflow: hidden;
    box-shadow: 0 12px 40px rgba(0,0,0,0.20);
    animation: popupIn 0.25s ease;
}
.leaflet-popup-content { margin: 0 !important; }
.popup-card { font-family: 'DM Sans', sans-serif; width: 250px; }
.popup-title {
    background: linear-gradient(135deg, var(--primary), var(--primary-mid));
    color: #fff; padding: 12px 14px; font-weight: 700; font-size: 13px;
    display: flex; align-items: center; gap: 8px;
}
.popup-body { padding: 12px; }
.popup-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 7px 0; border-bottom: 1px solid #f1f5f9; font-size: 12px;
}
.popup-row:last-child { border-bottom: none; }
.popup-row .lbl { color: var(--muted); display: flex; align-items: center; gap: 6px; }
.popup-row .val { font-weight: 700; color: var(--text); }
.popup-total {
    background: #f1f5f9; padding: 10px 14px;
    text-align: center; font-weight: 800; font-size: 13px; color: var(--primary);
    border-top: 1px solid #e2e8f0;
}

/* ===================== LEGEND & FILTER ===================== */
.legend-card {
    background: #fff; padding: 14px 16px; border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.14); font-size: 12px; min-width: 130px;
    border: 1px solid rgba(0,0,0,0.06);
}
.legend-item { display: flex; align-items: center; gap: 8px; margin-top: 7px; color: #374151; font-weight: 500; }
.legend-dot { width: 13px; height: 13px; border-radius: 4px; display: inline-block; }
.filter-map {
    background: rgba(255,255,255,0.95); padding: 10px 12px;
    border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.14);
    border: 1px solid rgba(0,0,0,0.06); backdrop-filter: blur(8px);
}
.filter-map select {
    display: block; width: 100%; margin-bottom: 6px;
    border-radius: 8px; border: 1.5px solid #e2e8f0;
    padding: 7px 10px; font-size: 12px; font-weight: 500;
    color: var(--text); background: #fff;
    transition: border-color 0.2s;
}
.filter-map select:last-child { margin-bottom: 0; }
.filter-map select:focus { outline: none; border-color: var(--primary); }

/* ===================== ANIMATIONS ===================== */
@keyframes fadeInUp   { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeInDown { from { opacity:0; transform:translateY(-20px); } to { opacity:1; transform:translateY(0); } }
@keyframes popupIn    { from { opacity:0; transform:scale(0.90); } to { opacity:1; transform:scale(1); } }
@keyframes ringPulse  { 0%,100% { opacity:0.4; transform:translate(-50%,-50%) scale(1); } 50% { opacity:0.15; transform:translate(-50%,-50%) scale(1.04); } }

/* ===================== CUSTOM SCROLLBAR ===================== */
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
::-webkit-scrollbar-track {
    background: transparent;
    border: none;
    box-shadow: none;
}
::-webkit-scrollbar-thumb {
    background: rgba(10,61,57,0.28);
    border-radius: 100px;
}
::-webkit-scrollbar-thumb:hover {
    background: rgba(10,61,57,0.50);
}
::-webkit-scrollbar-corner { background: transparent; }
* { scrollbar-width: thin; scrollbar-color: rgba(10,61,57,0.28) transparent; }
.reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.65s ease, transform 0.65s ease; }
.reveal.visible { opacity: 1; transform: translateY(0); }

/* ===================== MOBILE ===================== */
@media (max-width: 768px) {
    .navbar { padding: 0 20px; }
    .nav-links { display: none; flex-direction: column; position: absolute; top: 62px; right: 0; left: 0;
                 background: rgba(8,40,37,0.98); padding: 12px 16px; gap: 2px;
                 border-bottom: 1px solid rgba(255,255,255,0.08); }
    .nav-links.open { display: flex; }
    .nav-links a { padding: 9px 12px; }
    .hamburger { display: block; }
    .hero h1 { font-size: 36px; letter-spacing: -1px; }
    .hero-stats { gap: 0; }
    .hero-stat { padding: 14px 20px; }
    .map-card-toolbar { gap: 6px; }
    .table-card-toolbar { gap: 6px; }
}
</style>

</head>
<body>

<!-- ===================== NAVBAR ===================== -->
<nav class="navbar" id="mainNav">
    <a class="nav-brand" href="#">SIG PERSEBARAN HEWAN TERNAK BREBES</a>
    <button class="hamburger" id="hamburger" onclick="toggleMenu()">
        <i class="fa-solid fa-bars"></i>
    </button>
    <div class="nav-links" id="navLinks">
        <a href="#" class="active">Beranda</a>
        <a href="#peta">Peta</a>
        <a href="#jenis">Jenis</a>
        <a href="#data">Data</a>
        <a href="#kontak">Kontak</a>
        <?php if (session()->get('login')): ?>
        <a href="<?= base_url('admin') ?>" class="nav-btn">Dashboard</a>
        <a href="<?= base_url('logout') ?>" class="nav-logout">Logout</a>
        <?php else: ?>
        <a href="<?= base_url('login') ?>" class="nav-btn">Login Admin</a>
        <?php endif; ?>
    </div>
</nav>

<!-- ===================== HERO ===================== -->
<section class="hero" id="hero">
    <!-- decorative rings -->
    <div class="hero-lines">
        <span></span><span></span><span></span>
    </div>
    <div class="hero-inner">
        <div class="hero-badge"><i class="fa-solid fa-map-location-dot"></i> Sistem Informasi Geografis</div>
        <span class="hero-sub">Kabupaten Brebes</span>
        <h1>SIG PERSEBARAN<br>HEWAN TERNAK BREBES</h1>
        <p>Pemetaan persebaran populasi hewan ternak Kabupaten Brebes secara interaktif, akurat, dan mudah diakses oleh masyarakat.</p>
        <div class="hero-btns">
            <a href="#peta" class="btn-hero-primary">
                <i class="fa-solid fa-map"></i> Lihat Peta Interaktif
            </a>
            <a href="#data" class="btn-hero-outline">
                <i class="fa-solid fa-table-list"></i> Lihat Data Lengkap
            </a>
        </div>
    </div>
</section>
<section class="map-section" id="peta">
<div class="wrap">
    <div class="section-header reveal">
        <span class="tag">Peta Interaktif</span>
        <h2>Sebaran Populasi Ternak</h2>
        <p>Klik wilayah kecamatan untuk melihat detail data populasi ternak secara lengkap.</p>
    </div>
    <div class="map-card reveal">
        <div class="map-card-header">
            <h3>Peta Kabupaten Brebes</h3>
            <div class="map-card-toolbar">
                <select class="map-select" id="mapTahunSelect" onchange="applyMapFilter()">
                    <option value="">Semua Tahun</option>
                    <option value="2024" <?= (isset($tahun) && $tahun=='2024') ? 'selected' : '' ?>>2024</option>
                    <option value="2025" <?= (isset($tahun) && $tahun=='2025') ? 'selected' : '' ?>>2025</option>
                </select>
                <select class="map-select" id="mapJenisSelect" onchange="applyMapFilter()">
                    <option value="">Semua Jenis</option>
                    <option value="kuda">Kuda</option>
                    <option value="sapi">Sapi</option>
                    <option value="kerbau">Kerbau</option>
                    <option value="kambing">Kambing</option>
                    <option value="domba">Domba</option>
                    <option value="ayam_petelur">Ayam Petelur</option>
                    <option value="ayam_pedaging">Ayam Pedaging</option>
                    <option value="ayam_kampung">Ayam Kampung</option>
                    <option value="itik">Itik</option>
                    <option value="puyuh">Puyuh</option>
                </select>
                <span class="map-hint">Klik kecamatan untuk detail</span>
            </div>
        </div>
        <div id="map"></div>

        <!-- Stats bar bawah peta -->
        <div class="map-stats-bar">
            <div class="map-stat-item">
                <span class="map-stat-num">17</span>
                <span class="map-stat-lbl">Kecamatan</span>
            </div>
            <div class="map-stat-divider"></div>
            <div class="map-stat-item">
                <span class="map-stat-num">10</span>
                <span class="map-stat-lbl">Jenis Ternak</span>
            </div>
            <div class="map-stat-divider"></div>
            <div class="map-stat-item">
                <span class="map-stat-num">2</span>
                <span class="map-stat-lbl">Tahun Data</span>
            </div>
        </div>

    </div>
</div>
</section>

<!-- ===================== JENIS TERNAK ===================== -->
<section class="section jenis-section" id="jenis">
<div class="wrap">
    <div class="section-header reveal">
        <span class="tag">Kategori</span>
        <h2>Jenis Hewan Ternak</h2>
        <p>10 kategori hewan ternak yang didata dan dipantau di seluruh wilayah Kabupaten Brebes.</p>
    </div>
    <div class="jenis-grid">

        <div class="jenis-card reveal" data-sound="horse">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/kuda.jpg" alt="Kuda" class="jenis-img">
            <h5>Kuda</h5>
            <p>Dimanfaatkan sebagai alat transportasi, olahraga, dan wisata.</p>
        </div>
        <div class="jenis-card reveal" data-sound="cow">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/sapi.jpg" alt="Sapi" class="jenis-img">
            <h5>Sapi</h5>
            <p>Penghasil daging dan susu dengan nilai ekonomi tinggi.</p>
        </div>
        <div class="jenis-card reveal" data-sound="buffalo">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/kerbau.jpg" alt="Kerbau" class="jenis-img">
            <h5>Kerbau</h5>
            <p>Dimanfaatkan untuk pekerjaan pertanian dan penghasil daging.</p>
        </div>
        <div class="jenis-card reveal" data-sound="goat">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/kambing.jpg" alt="Kambing" class="jenis-img">
            <h5>Kambing</h5>
            <p>Mudah dipelihara dan menghasilkan daging serta susu.</p>
        </div>
        <div class="jenis-card reveal" data-sound="sheep">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/domba.jpg" alt="Domba" class="jenis-img">
            <h5>Domba</h5>
            <p>Menghasilkan daging dan wol dengan perawatan relatif mudah.</p>
        </div>
        <div class="jenis-card reveal" data-sound="chicken">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/ayam-petelur.jpg" alt="Ayam Petelur" class="jenis-img">
            <h5>Ayam Petelur</h5>
            <p>Dibudidayakan khusus untuk menghasilkan telur konsumsi.</p>
        </div>
        <div class="jenis-card reveal" data-sound="chicken">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/ayam-pedaging.jpg" alt="Ayam Pedaging" class="jenis-img">
            <h5>Ayam Pedaging</h5>
            <p>Dikembangkan untuk produksi daging unggas berkualitas.</p>
        </div>
        <div class="jenis-card reveal" data-sound="chicken">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/ayam-kampung.jpg" alt="Ayam Kampung" class="jenis-img">
            <h5>Ayam Kampung</h5>
            <p>Daya tahan baik dan banyak dipelihara masyarakat lokal.</p>
        </div>
        <div class="jenis-card reveal" data-sound="duck">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/itik.jpg" alt="Itik" class="jenis-img">
            <h5>Itik</h5>
            <p>Unggas penghasil telur dan daging yang banyak dibudidayakan.</p>
        </div>
        <div class="jenis-card reveal" data-sound="quail">
            <div class="sound-ripple"></div>
            <i class="fa-solid fa-volume-high sound-icon"></i>
            <img src="img/puyuh.jpg" alt="Puyuh" class="jenis-img">
            <h5>Puyuh</h5>
            <p>Unggas kecil penghasil telur dengan nutrisi tinggi.</p>
        </div>

    </div>
</div>
</section>

<!-- ===================== DATA TABLE ===================== -->
<section class="data-section" id="data">
<div class="wrap">
    <div class="section-header reveal">
        <span class="tag">Tabel Data</span>
        <h2>Data Populasi Lengkap</h2>
        <p>Ringkasan data populasi hewan ternak per kecamatan di Kabupaten Brebes.</p>
    </div>
    <div class="table-card reveal">
        <div class="table-card-header">
            <h4>Populasi Ternak per Kecamatan</h4>
            <div class="table-card-toolbar">
                <span style="font-size:11px;color:#94a3b8;">
                    <?= !empty($tahun) ? "Tahun $tahun" : 'Semua Tahun (Gabungan)' ?> &nbsp;Â·&nbsp;
                    <span id="rowCount"><?= count($tabel) ?></span> kecamatan
                </span>
            </div>
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table" id="dataTable">
                <thead>
                    <tr>
                        <th class="text-start" style="padding-left:16px;">Kecamatan</th>
                        <th>Kuda</th><th>Sapi</th><th>Kerbau</th>
                        <th>Kambing</th><th>Domba</th>
                        <th>Petelur</th><th>Pedaging</th><th>Kampung</th>
                        <th>Itik</th><th>Puyuh</th><th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tabel as $r): ?>
                    <tr data-tahun="">
                        <td class="kec-col" style="padding-left:16px;"><?= esc($r->nama_kecamatan) ?></td>
                        <td><?= number_format($r->kuda) ?></td>
                        <td><?= number_format($r->sapi) ?></td>
                        <td><?= number_format($r->kerbau) ?></td>
                        <td><?= number_format($r->kambing) ?></td>
                        <td><?= number_format($r->domba) ?></td>
                        <td><?= number_format($r->ayam_petelur) ?></td>
                        <td><?= number_format($r->ayam_pedaging) ?></td>
                        <td><?= number_format($r->ayam_kampung) ?></td>
                        <td><?= number_format($r->itik) ?></td>
                        <td><?= number_format($r->puyuh) ?></td>
                        <td><span class="total-badge"><?= number_format($r->total) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</section>

<!-- ===================== KONTAK ===================== -->
<section class="section kontak-section" id="kontak">
<div class="wrap">
    <div class="section-header reveal">
        <span class="tag">Informasi</span>
        <h2>Kontak & Tentang Kami</h2>
        <p>Hubungi kami untuk informasi lebih lanjut tentang data peternakan Kabupaten Brebes.</p>
    </div>
    <div class="kontak-grid">
        <div class="kontak-card reveal">
            <h4><i class="fa-solid fa-address-book me-2" style="color:#475569;"></i>Hubungi Kami</h4>
            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-building"></i></div>
                <div><b>DPKH Brebes</b><p>Jl. Taman Siswa No. 28 Brebes 52212</p></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                <div><b>Email</b><a href="mailto:kannakbrebes@yahoo.com">kannakbrebes@yahoo.com</a></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fa-brands fa-whatsapp"></i></div>
                <div><b>WhatsApp</b><a href="https://wa.me/02836176485" target="_blank">02836176485</a></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fa-brands fa-instagram"></i></div>
                <div><b>Instagram</b><a href="https://instagram.com/dpkhbrebes" target="_blank">@dpkhbrebes</a></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fa-brands fa-facebook"></i></div>
                <div><b>Facebook</b><a href="https://facebook.com/DinasPeternakandanKesehatanHewanKabupatenBrebes" target="_blank">DPKH Kab. Brebes</a></div>
            </div>
        </div>
        <div class="kontak-card reveal">
            <h4><i class="fa-solid fa-circle-info me-2" style="color:#475569;"></i>Tentang Website</h4>
            <p class="about-text">
                Website Sistem Informasi Geografis (SIG) Pemetaan Populasi Hewan Ternak Kabupaten Brebes berbasis Web GIS ini dibuat untuk memberikan informasi mengenai persebaran populasi hewan ternak pada setiap kecamatan di Kabupaten Brebes secara interaktif dan mudah diakses.
            </p>
            <br>
            <p class="about-text">
                Data populasi hewan ternak yang ditampilkan diperoleh dari website resmi Dinas Peternakan dan Kesehatan Hewan Kabupaten Brebes sebagai sumber data utama, kemudian diolah dan divisualisasikan dalam bentuk peta digital interaktif.
            </p>
            <br>
            <p class="about-text">
                Sistem ini diharapkan dapat membantu masyarakat, pemerintah, dan pihak terkait dalam memperoleh informasi populasi hewan ternak secara lebih cepat, akurat, dan informatif.
            </p>
        </div>
    </div>
</div>
</section>

<!-- ===================== FOOTER ===================== -->
<footer class="footer">
    <p>
        Â© <?= date('Y') ?> <strong style="color:rgba(255,255,255,0.85);">SIG PERSEBARAN HEWAN TERNAK BREBES</strong> &mdash;
        Dinas Peternakan dan Kesehatan Hewan Kabupaten Brebes
    </p>
</footer>

<!-- ===================== MAP SCRIPT ===================== -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map = L.map('map', { zoomControl: false }).setView([-6.9, 109.2], 10);

// Zoom control kanan bawah
L.control.zoom({ position: 'bottomright' }).addTo(map);

var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: 'Â© OpenStreetMap'
}).addTo(map);

var satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Â© Esri'
});

// Layer control posisi kanan atas
L.control.layers({ "Street": osm, "Satellite": satellite }, {}, { position: 'topright' }).addTo(map);

function f(x) { return new Intl.NumberFormat('id-ID').format(x || 0); }

function getColor(d) {
    return d > 500000 ? '#b91c1c' :
           d > 200000 ? '#f97316' :
           d > 50000  ? '#059669' :
                        '#10b981';
}

var currentJenis = "<?= $jenis ?? '' ?>";
var currentTahun = "<?= $tahun ?? '' ?>";

function getStyle(feat) {
    var val = currentJenis
        ? parseInt(feat.properties[currentJenis] || 0)
        : parseInt(feat.properties.total || 0);
    return { fillColor: getColor(val), weight: 1.5, color: '#fff', fillOpacity: 0.72 };
}

function popupHTML(p) {
    var rows = [
        ['Kuda', p.kuda], ['Sapi', p.sapi], ['Kerbau', p.kerbau],
        ['Kambing', p.kambing], ['Domba', p.domba],
        ['Ayam Petelur', p.ayam_petelur], ['Ayam Pedaging', p.ayam_pedaging],
        ['Ayam Kampung', p.ayam_kampung], ['Itik', p.itik], ['Puyuh', p.puyuh],
    ];
    var val = currentJenis ? parseInt(p[currentJenis] || 0) : parseInt(p.total || 0);
    var rowsHtml = rows.map(r =>
        `<div class="popup-row"><span class="lbl">${r[0]}</span><span class="val">${f(r[1])}</span></div>`
    ).join('');
    return `<div class="popup-card">
        <div class="popup-title">${p.nama}</div>
        <div class="popup-body">${rowsHtml}</div>
        <div class="popup-total">${currentJenis ? currentJenis.replace(/_/g,' ').toUpperCase() : 'TOTAL'}: ${f(val)}</div>
    </div>`;
}

var geo = <?= $geojson ?>;
var geolayer;
var highlightedLayer = null;

function buildLayer() {
    if (geolayer) geolayer.remove();
    geolayer = L.geoJSON(geo, {
        style: getStyle,
        onEachFeature: function(feat, layer) {
            var p = feat.properties;
            layer.on({
                mouseover: function(e) {
                    if (highlightedLayer && highlightedLayer !== e.target) {
                        geolayer.resetStyle(highlightedLayer);
                    }
                    highlightedLayer = e.target;
                    e.target.setStyle({ fillOpacity: 0.95, weight: 2.5, color: '#fff' });
                    e.target.bringToFront();
                },
                mouseout: function(e) {
                    geolayer.resetStyle(e.target);
                    highlightedLayer = null;
                },
                click: function(e) {
                    layer.bindPopup(popupHTML(p), { maxWidth: 280, className: 'custom-popup' }).openPopup();
                }
            });
            var center = layer.getBounds().getCenter();
            L.circleMarker(center, {
                radius: 4, fillColor: '#0a3d39', color: '#fff',
                weight: 1.5, fillOpacity: 1
            }).addTo(map);
        }
    }).addTo(map);
}

buildLayer();
map.fitBounds(geolayer.getBounds(), { padding: [20,20] });

// Legend
var legend = L.control({ position: 'bottomleft' });
legend.onAdd = function() {
    var div = L.DomUtil.create('div');
    div.innerHTML = `<div class="legend-card">
        <b style="font-size:11px;color:#1e293b;letter-spacing:0.5px;text-transform:uppercase;">Keterangan</b>
        <div class="legend-item"><span class="legend-dot" style="background:#10b981;"></span>Rendah</div>
        <div class="legend-item"><span class="legend-dot" style="background:#059669;"></span>Sedang</div>
        <div class="legend-item"><span class="legend-dot" style="background:#f97316;"></span>Tinggi</div>
        <div class="legend-item"><span class="legend-dot" style="background:#b91c1c;"></span>Sangat Tinggi</div>
    </div>`;
    return div;
};
legend.addTo(map);

// Fungsi apply filter dari header card
function applyMapFilter() {
    currentTahun = document.getElementById('mapTahunSelect').value;
    currentJenis = document.getElementById('mapJenisSelect').value;
    // Redirect dengan parameter
    var url = new URL(window.location.href);
    if (currentTahun) url.searchParams.set('tahun', currentTahun);
    else url.searchParams.delete('tahun');
    if (currentJenis) url.searchParams.set('jenis', currentJenis);
    else url.searchParams.delete('jenis');
    url.hash = '#peta';
    window.location.href = url.toString();
}

// Set nilai select sesuai URL params
(function(){
    var params = new URLSearchParams(window.location.search);
    var t = params.get('tahun'), j = params.get('jenis');
    if (t) document.getElementById('mapTahunSelect').value = t;
    if (j) document.getElementById('mapJenisSelect').value = j;
})();
</script>

<script>
// ======= NAVBAR SCROLL =======
window.addEventListener('scroll', function() {
    document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 60);
    // Active nav link
    var sections = ['hero','peta','jenis','data','kontak'];
    var links = document.querySelectorAll('.nav-links a');
    var scrollY = window.scrollY + 100;
    sections.forEach((id, i) => {
        var el = document.getElementById(id);
        if (el && scrollY >= el.offsetTop && scrollY < el.offsetTop + el.offsetHeight) {
            links.forEach(l => l.classList.remove('active'));
            if (links[i]) links[i].classList.add('active');
        }
    });
});

// ======= HAMBURGER =======
function toggleMenu() {
    var nl = document.getElementById('navLinks');
    nl.classList.toggle('open');
}
</script>

<!-- Toast suara -->
<div id="soundToast"></div>
<script>
var audioCache = {};
var currentPlaying = null;
var animalNames = {
    horse:'Kuda', cow:'Sapi', buffalo:'Kerbau',
    goat:'Kambing', sheep:'Domba', chicken:'Ayam',
    duck:'Itik', quail:'Puyuh'
};
var soundUrls = {
    horse:   'sounds/horse.wav',
    cow:     'sounds/cow.wav',
    buffalo: 'sounds/buffalo.wav',
    goat:    'sounds/goat.wav',
    sheep:   'sounds/sheep.wav',
    chicken: 'sounds/chicken.wav',
    duck:    'sounds/duck.wav',
    quail:   'sounds/quail.wav'
};
function showToast(msg) {
    var el = document.getElementById('soundToast');
    if (!el) return;
    el.textContent = msg;
    el.style.opacity = '1';
    el.style.transform = 'translateX(-50%) translateY(0)';
    clearTimeout(el._t);
    el._t = setTimeout(function() {
        el.style.opacity = '0';
        el.style.transform = 'translateX(-50%) translateY(20px)';
    }, 2000);
}
function playAnimalSound(card) {
    while (card && !card.dataset.sound) card = card.parentElement;
    if (!card) return;
    var type = card.dataset.sound;
    if (!soundUrls[type]) return;
    if (currentPlaying) currentPlaying.classList.remove('playing');
    currentPlaying = card;
    card.classList.add('playing');
    setTimeout(function() { card.classList.remove('playing'); }, 1500);
    if (window._curAudio) { window._curAudio.pause(); window._curAudio.currentTime = 0; }
    if (!audioCache[type]) audioCache[type] = new Audio(soundUrls[type]);
    var a = audioCache[type];
    a.currentTime = 0;
    window._curAudio = a;
    a.play().then(function() {
        showToast(animalNames[type]);
    }).catch(function() {
        audioCache[type] = new Audio(soundUrls[type]);
        audioCache[type].play().then(function() { showToast(animalNames[type]); });
    });
}
document.addEventListener('DOMContentLoaded', function() {
    var g = document.querySelector('.jenis-grid');
    if (!g) return;
    g.addEventListener('click', function(e) {
        var el = e.target;
        while (el && el !== g) {
            if (el.dataset && el.dataset.sound) { playAnimalSound(el); return; }
            el = el.parentElement;
        }
    });
});
</script>

<script>
// ======= SCROLL REVEAL =======
var observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(e) {
        if (e.isIntersecting) {
            e.target.classList.add('visible');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal').forEach(function(el) {
    observer.observe(el);
});
</script>
</body>
</html>







