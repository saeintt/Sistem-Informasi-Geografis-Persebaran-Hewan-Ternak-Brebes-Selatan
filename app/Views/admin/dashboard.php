<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<!-- WELCOME -->
<div class="welcome-box fade-in mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <div style="font-size:11px;color:rgba(255,255,255,0.55);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">
                Selamat Datang
            </div>
            <h5 style="color:#fff;font-weight:700;margin:0;font-size:17px;">
                <?= esc(session('user') ?? 'Admin') ?>
            </h5>
            <p style="color:rgba(255,255,255,0.60);font-size:12px;margin:4px 0 0;">
                Pantau & kelola data populasi ternak Kabupaten Brebes
            </p>
        </div>
        <div style="display:flex;gap:16px;flex-wrap:wrap;">
            <a href="<?= base_url('populasi') ?>" style="text-decoration:none;
               background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.20);
               color:#fff;padding:8px 16px;border-radius:9px;font-size:12px;font-weight:600;
               display:flex;align-items:center;gap:7px;transition:0.2s;"
               onmouseover="this.style.background='rgba(255,255,255,0.20)'"
               onmouseout="this.style.background='rgba(255,255,255,0.12)'">
                <i class="fa-solid fa-chart-bar"></i> Kelola Data
            </a>
            <a href="<?= base_url('/') ?>" target="_blank" style="text-decoration:none;
               background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.20);
               color:#fff;padding:8px 16px;border-radius:9px;font-size:12px;font-weight:600;
               display:flex;align-items:center;gap:7px;transition:0.2s;"
               onmouseover="this.style.background='rgba(255,255,255,0.20)'"
               onmouseout="this.style.background='rgba(255,255,255,0.12)'">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Website
            </a>
        </div>
    </div>
</div>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6 fade-in delay-1">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label">Total Ternak</div>
                    <div class="stat-value" data-target="<?= $total_ternak ?>">0</div>
                    <div class="stat-sub">Populasi keseluruhan</div>
                </div>
                <div class="stat-icon green">
                    <i class="fa-solid fa-cow"></i>
                </div>
            </div>
            <div style="height:3px;border-radius:3px;background:var(--primary);opacity:0.20;"></div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 fade-in delay-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label">Total Kecamatan</div>
                    <div class="stat-value" data-target="<?= $total_kecamatan ?>">0</div>
                    <div class="stat-sub">Wilayah terdaftar</div>
                </div>
                <div class="stat-icon blue">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
            </div>
            <div style="height:3px;border-radius:3px;background:var(--primary-mid);opacity:0.20;"></div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 fade-in delay-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label">Jenis Ternak</div>
                    <div class="stat-value" data-target="<?= $jenis_ternak ?>">0</div>
                    <div class="stat-sub">Kategori tersedia</div>
                </div>
                <div class="stat-icon amber">
                    <i class="fa-solid fa-paw"></i>
                </div>
            </div>
            <div style="height:3px;border-radius:3px;background:#1a6b63;opacity:0.20;"></div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 fade-in delay-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label">Jumlah Data</div>
                    <div class="stat-value" data-target="<?= $data_terakhir ?>">0</div>
                    <div class="stat-sub">Record tersimpan</div>
                </div>
                <div class="stat-icon purple">
                    <i class="fa-solid fa-database"></i>
                </div>
            </div>
            <div style="height:3px;border-radius:3px;background:#0d5249;opacity:0.20;"></div>
        </div>
    </div>

</div>

<!-- BOTTOM ROW -->
<div class="row g-3">

    <!-- Quick Nav -->
    <div class="col-lg-4 fade-in delay-2">
        <div class="card-premium h-100 p-4">
            <div style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">
                Aksi Cepat
            </div>
            <p style="color:var(--muted);font-size:12px;margin-bottom:18px;">Navigasi ke halaman pengelolaan</p>

            <div class="d-flex flex-column gap-2">

                <a href="<?= base_url('populasi') ?>" class="quick-link"
                   style="text-decoration:none;display:flex;align-items:center;gap:12px;
                          padding:13px 14px;border-radius:10px;border:1px solid #e8f0ef;
                          background:#fff;transition:0.2s;"
                   onmouseover="this.style.borderColor='var(--primary)';this.style.background='var(--primary-light)'"
                   onmouseout="this.style.borderColor='#e8f0ef';this.style.background='#fff'">
                    <div style="width:36px;height:36px;background:var(--primary);border-radius:9px;
                                display:flex;align-items:center;justify-content:center;
                                color:#fff;font-size:14px;flex-shrink:0;">
                        <i class="fa-solid fa-chart-bar"></i>
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:600;color:var(--text);font-size:13px;">Data Populasi</div>
                        <div style="font-size:11px;color:var(--muted);">Kelola data populasi ternak</div>
                    </div>
                    <i class="fa-solid fa-chevron-right" style="color:#cbd5e1;font-size:10px;"></i>
                </a>

                <a href="<?= base_url('kecamatan') ?>" class="quick-link"
                   style="text-decoration:none;display:flex;align-items:center;gap:12px;
                          padding:13px 14px;border-radius:10px;border:1px solid #e8f0ef;
                          background:#fff;transition:0.2s;"
                   onmouseover="this.style.borderColor='var(--primary)';this.style.background='var(--primary-light)'"
                   onmouseout="this.style.borderColor='#e8f0ef';this.style.background='#fff'">
                    <div style="width:36px;height:36px;background:var(--primary-mid);border-radius:9px;
                                display:flex;align-items:center;justify-content:center;
                                color:#fff;font-size:14px;flex-shrink:0;">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:600;color:var(--text);font-size:13px;">Data Kecamatan</div>
                        <div style="font-size:11px;color:var(--muted);">Kelola wilayah kecamatan</div>
                    </div>
                    <i class="fa-solid fa-chevron-right" style="color:#cbd5e1;font-size:10px;"></i>
                </a>

                <a href="<?= base_url('/') ?>" target="_blank" class="quick-link"
                   style="text-decoration:none;display:flex;align-items:center;gap:12px;
                          padding:13px 14px;border-radius:10px;border:1px solid #e8f0ef;
                          background:#fff;transition:0.2s;"
                   onmouseover="this.style.borderColor='var(--primary)';this.style.background='var(--primary-light)'"
                   onmouseout="this.style.borderColor='#e8f0ef';this.style.background='#fff'">
                    <div style="width:36px;height:36px;background:#1a6b63;border-radius:9px;
                                display:flex;align-items:center;justify-content:center;
                                color:#fff;font-size:14px;flex-shrink:0;">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:600;color:var(--text);font-size:13px;">Lihat Website</div>
                        <div style="font-size:11px;color:var(--muted);">Buka tampilan publik</div>
                    </div>
                    <i class="fa-solid fa-arrow-up-right-from-square" style="color:#cbd5e1;font-size:10px;"></i>
                </a>

            </div>
        </div>
    </div>

    <!-- Jenis Ternak -->
    <div class="col-lg-8 fade-in delay-3">
        <div class="card-premium h-100 p-4">
            <div style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">
                Jenis Ternak Terdaftar
            </div>
            <p style="color:var(--muted);font-size:12px;margin-bottom:18px;">10 kategori hewan ternak yang didata</p>

            <div class="row g-2">
                <?php
                $ternaks = [
                    ['icon'=>'fa-horse',         'name'=>'Kuda'],
                    ['icon'=>'fa-cow',            'name'=>'Sapi'],
                    ['icon'=>'fa-hippo',          'name'=>'Kerbau'],
                    ['icon'=>'fa-paw',            'name'=>'Kambing'],
                    ['icon'=>'fa-paw',            'name'=>'Domba'],
                    ['icon'=>'fa-egg',            'name'=>'Ayam Petelur'],
                    ['icon'=>'fa-drumstick-bite', 'name'=>'Ayam Pedaging'],
                    ['icon'=>'fa-feather',        'name'=>'Ayam Kampung'],
                    ['icon'=>'fa-dove',           'name'=>'Itik'],
                    ['icon'=>'fa-crow',           'name'=>'Puyuh'],
                ];
                foreach ($ternaks as $i => $t):
                    // Variasi opacity untuk warna tema
                    $opacity = 0.08 + ($i % 3) * 0.04;
                ?>
                <div class="col-6 col-sm-4" style="--i:<?= $i ?>;">
                    <div style="background:#fff;border:1px solid #e8f0ef;border-radius:10px;
                                padding:12px 8px;text-align:center;transition:0.2s;cursor:default;"
                         onmouseover="this.style.borderColor='var(--primary)';this.style.background='var(--primary-light)'"
                         onmouseout="this.style.borderColor='#e8f0ef';this.style.background='#fff'">
                        <i class="fa-solid <?= $t['icon'] ?>"
                           style="font-size:20px;color:var(--primary);display:block;margin-bottom:6px;opacity:0.85;"></i>
                        <div style="font-size:11px;font-weight:600;color:var(--text);line-height:1.3;">
                            <?= $t['name'] ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
