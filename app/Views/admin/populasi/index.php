<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<!-- PAGE HEADER -->
<div class="page-header fade-in">
    <div class="page-title">
        <h4><i class="fa-solid fa-chart-bar me-2" style="color:#14b8a6;"></i>Data Populasi Ternak</h4>
        <p>Kelola data populasi hewan ternak Kabupaten Brebes</p>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <form method="get" class="m-0">
            <select name="tahun" onchange="this.form.submit()" class="filter-select">
                <option value="" <?= ($tahun === null || $tahun === '') ? 'selected' : '' ?>>Semua Tahun</option>
                <option value="2024" <?= ($tahun == 2024) ? 'selected' : '' ?>>2024</option>
                <option value="2025" <?= ($tahun == 2025) ? 'selected' : '' ?>>2025</option>
            </select>
        </form>

        <button type="button" class="btn-modern" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa-solid fa-plus"></i> Tambah Data
        </button>
    </div>
</div>

<!-- ALERT -->
<?php if (session()->getFlashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show fade-in mb-3" role="alert">
    <i class="fa-solid fa-circle-xmark me-2"></i><?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show fade-in mb-3" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i><?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- TABLE CARD -->
<div class="card-premium fade-in delay-1" style="overflow:hidden;">
    <div style="padding:20px 22px 0;border-bottom:1px solid #f1f5f9;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <span class="fw-bold" style="color:#1e293b;font-size:15px;">
                    <?= !empty($tahun) ? "Data Tahun $tahun" : 'Semua Data (Gabungan)' ?>
                </span>
                <span style="margin-left:10px;background:#ecfdf5;color:#059669;
                             padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                    <?= count($populasi) ?> Kecamatan
                </span>
            </div>
            <span style="font-size:12px;color:#94a3b8;">
                <i class="fa-regular fa-clock me-1"></i>Terakhir diperbarui: <?= date('d M Y') ?>
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th class="text-start">Kecamatan</th>
                    <th>Kuda</th>
                    <th>Sapi</th>
                    <th>Kerbau</th>
                    <th>Kambing</th>
                    <th>Domba</th>
                    <th>Petelur</th>
                    <th>Pedaging</th>
                    <th>Kampung</th>
                    <th>Itik</th>
                    <th>Puyuh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($populasi)): ?>
                <?php $no = 1; foreach ($populasi as $row): ?>
                <tr>
                    <td><span class="badge-num"><?= $no++ ?></span></td>
                    <td class="text-start kec-name">
                        <i class="fa-solid fa-location-dot me-2" style="color:#10b981;font-size:11px;"></i>
                        <?= esc($row['nama_kecamatan']) ?>
                    </td>
                    <td><?= number_format($row['kuda']) ?></td>
                    <td><?= number_format($row['sapi']) ?></td>
                    <td><?= number_format($row['kerbau']) ?></td>
                    <td><?= number_format($row['kambing']) ?></td>
                    <td><?= number_format($row['domba']) ?></td>
                    <td><?= number_format($row['ayam_petelur']) ?></td>
                    <td><?= number_format($row['ayam_pedaging']) ?></td>
                    <td><?= number_format($row['ayam_kampung']) ?></td>
                    <td><?= number_format($row['itik']) ?></td>
                    <td><?= number_format($row['puyuh']) ?></td>
                    <td>
                        <?php if (!empty($row['id'])): ?>
                        <div class="d-flex gap-1 justify-content-center">
                            <button type="button" class="btn-edit-modern btn-edit"
                                data-id="<?= $row['id'] ?>"
                                data-kecamatan="<?= $row['kecamatan_id'] ?>"
                                data-tahun="<?= $row['tahun'] ?>"
                                data-kuda="<?= $row['kuda'] ?>"
                                data-sapi="<?= $row['sapi'] ?>"
                                data-kerbau="<?= $row['kerbau'] ?>"
                                data-kambing="<?= $row['kambing'] ?>"
                                data-domba="<?= $row['domba'] ?>"
                                data-petelur="<?= $row['ayam_petelur'] ?>"
                                data-pedaging="<?= $row['ayam_pedaging'] ?>"
                                data-kampung="<?= $row['ayam_kampung'] ?>"
                                data-itik="<?= $row['itik'] ?>"
                                data-puyuh="<?= $row['puyuh'] ?>">
                                <i class="fa-solid fa-pen"></i> Edit
                            </button>
                            <a href="<?= base_url('populasi/delete/' . $row['id']) ?>"
                               class="btn-delete-modern"
                               onclick="return confirm('Hapus data populasi ini?')">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </a>
                        </div>
                        <?php else: ?>
                        <span style="background:#f1f5f9;color:#64748b;padding:6px 12px;
                                     border-radius:8px;font-size:11px;font-weight:600;">
                            Gabungan
                        </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="13">
                        <div class="empty-state">
                            <i class="fa-solid fa-folder-open"></i>
                            <h6>Data Populasi Kosong</h6>
                            <p>Belum ada data populasi ternak yang tersimpan</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ========== MODAL TAMBAH ========== -->
<div class="modal fade modal-premium" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width:680px;">
        <form action="<?= base_url('populasi/store') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-plus-circle me-2"></i>Tambah Data Populasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Kecamatan & Tahun -->
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label>Kecamatan</label>
                            <select name="kecamatan_id" class="form-select" required>
                                <option value="">-- Pilih Kecamatan --</option>
                                <?php foreach ($kecamatan as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= esc($k['nama_kecamatan']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label>Tahun</label>
                            <select name="tahun" class="form-select" required>
                                <option value="">-- Pilih Tahun --</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                            </select>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div style="font-size:11px;font-weight:700;color:var(--primary);text-transform:uppercase;
                                letter-spacing:0.8px;margin-bottom:14px;padding-bottom:8px;
                                border-bottom:1px solid #f1f5f9;">
                        Jumlah Populasi per Jenis
                    </div>

                    <!-- 5 kolom x 2 baris = 10 field -->
                    <div class="row g-2">
                        <?php
                        $fields = [
                            'kuda'          => ['Kuda',         'fa-horse'],
                            'sapi'          => ['Sapi',         'fa-cow'],
                            'kerbau'        => ['Kerbau',       'fa-hippo'],
                            'kambing'       => ['Kambing',      'fa-paw'],
                            'domba'         => ['Domba',        'fa-paw'],
                            'ayam_petelur'  => ['Petelur',      'fa-egg'],
                            'ayam_pedaging' => ['Pedaging',     'fa-drumstick-bite'],
                            'ayam_kampung'  => ['Kampung',      'fa-feather'],
                            'itik'          => ['Itik',         'fa-dove'],
                            'puyuh'         => ['Puyuh',        'fa-crow'],
                        ];
                        foreach ($fields as $name => [$label, $icon]): ?>
                        <div class="col-6 col-sm-4" style="min-width:0;">
                            <label style="font-size:11px;font-weight:600;color:var(--muted);
                                          text-transform:uppercase;letter-spacing:0.4px;margin-bottom:4px;display:block;">
                                <i class="fa-solid <?= $icon ?> me-1" style="color:var(--primary);opacity:0.7;"></i><?= $label ?>
                            </label>
                            <input type="number" name="<?= $name ?>" class="form-control form-control-sm"
                                   placeholder="0" min="0" step="1" value="0" required
                                   style="border-radius:8px;font-size:13px;">
                        </div>
                        <?php endforeach; ?>
                    </div>

                </div>
                <div class="modal-footer" style="gap:8px;">
                    <button type="button" class="btn btn-sm"
                            style="border-radius:9px;font-weight:600;font-size:13px;padding:8px 18px;"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ========== MODAL EDIT ========== -->
<div class="modal fade modal-premium" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width:680px;">
        <form id="formEdit" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-pen me-2"></i>Edit Data Populasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editBody"></div>
                <div class="modal-footer" style="gap:8px;">
                    <button type="button" class="btn btn-sm"
                            style="border-radius:9px;font-weight:600;font-size:13px;padding:8px 18px;"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-update">
                        <i class="fa-solid fa-rotate"></i> Update Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            if (!id) return;

            document.getElementById('formEdit').action = "<?= base_url('populasi/update/') ?>" + id;

            const fieldDefs = [
                ['kuda',         'Kuda',         'fa-horse',          'kuda'],
                ['sapi',         'Sapi',         'fa-cow',            'sapi'],
                ['kerbau',       'Kerbau',       'fa-hippo',          'kerbau'],
                ['kambing',      'Kambing',      'fa-paw',            'kambing'],
                ['domba',        'Domba',        'fa-paw',            'domba'],
                ['ayam_petelur', 'Ayam Petelur', 'fa-egg',            'petelur'],
                ['ayam_pedaging','Ayam Pedaging','fa-drumstick-bite', 'pedaging'],
                ['ayam_kampung', 'Ayam Kampung', 'fa-feather',        'kampung'],
                ['itik',         'Itik',         'fa-dove',           'itik'],
                ['puyuh',        'Puyuh',        'fa-crow',           'puyuh'],
            ];

            const fieldsHtml = fieldDefs.map(([name, label, icon, dataKey]) => `
                <div class="col-6 col-sm-4" style="min-width:0;">
                    <label style="font-size:11px;font-weight:600;color:var(--muted);
                                  text-transform:uppercase;letter-spacing:0.4px;margin-bottom:4px;display:block;">
                        <i class="fa-solid ${icon} me-1" style="color:var(--primary);opacity:0.7;"></i>${label}
                    </label>
                    <input type="number" name="${name}" class="form-control form-control-sm"
                           value="${this.dataset[dataKey] || 0}" min="0" step="1" required
                           style="border-radius:8px;font-size:13px;">
                </div>
            `).join('');

            document.getElementById('editBody').innerHTML = `
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <label>Tahun</label>
                        <input type="number" name="tahun" class="form-control"
                               value="${this.dataset.tahun}" min="2000" max="2099" required>
                    </div>
                </div>
                <div style="font-size:11px;font-weight:700;color:var(--primary);text-transform:uppercase;
                            letter-spacing:0.8px;margin-bottom:14px;padding-bottom:8px;
                            border-bottom:1px solid #f1f5f9;">
                    Jumlah Populasi per Jenis
                </div>
                <div class="row g-2">${fieldsHtml}</div>
            `;

            new bootstrap.Modal(document.getElementById('modalEdit')).show();
        });
    });
});
</script>

<?= $this->endSection() ?>
