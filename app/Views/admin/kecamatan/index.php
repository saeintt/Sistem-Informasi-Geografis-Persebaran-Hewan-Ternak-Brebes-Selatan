<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<!-- PAGE HEADER -->
<div class="page-header fade-in">
    <div class="page-title">
        <h4><i class="fa-solid fa-map-location-dot me-2" style="color:#14b8a6;"></i>Data Kecamatan</h4>
        <p>Kelola data wilayah kecamatan Kabupaten Brebes</p>
    </div>
    <button class="btn-modern" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fa-solid fa-plus"></i> Tambah Kecamatan
    </button>
</div>

<!-- ALERTS -->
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
                <span class="fw-bold" style="color:#1e293b;font-size:15px;">Daftar Kecamatan</span>
                <span style="margin-left:10px;background:#ecfdf5;color:#059669;
                             padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                    <?= count($kecamatan) ?> Data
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
                    <th style="width:70px;">No</th>
                    <th class="text-start">Nama Kecamatan</th>
                    <th style="width:180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($kecamatan)): ?>
                <?php $no = 1; foreach ($kecamatan as $k): ?>
                <tr>
                    <td><span class="badge-num"><?= $no++ ?></span></td>
                    <td class="text-start kec-name">
                        <i class="fa-solid fa-location-dot me-2" style="color:#10b981;font-size:11px;"></i>
                        <?= esc($k['nama_kecamatan']) ?>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn-edit-modern btn-edit"
                                    data-id="<?= $k['id'] ?>"
                                    data-nama="<?= esc($k['nama_kecamatan']) ?>">
                                <i class="fa-solid fa-pen"></i> Edit
                            </button>
                            <a href="<?= base_url('kecamatan/delete/' . $k['id']) ?>"
                               class="btn-delete-modern"
                               onclick="return confirm('Hapus kecamatan ini? Pastikan tidak ada data populasi terkait.')">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">
                        <div class="empty-state">
                            <i class="fa-solid fa-folder-open"></i>
                            <h6>Data Kecamatan Kosong</h6>
                            <p>Belum ada data kecamatan yang ditambahkan</p>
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
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('kecamatan/store') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-plus-circle me-2"></i>Tambah Kecamatan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label>Nama Kecamatan</label>
                    <input type="text" name="nama_kecamatan" class="form-control"
                           placeholder="Masukkan nama kecamatan..."
                           required
                           pattern="[A-Za-z\s]+"
                           title="Nama kecamatan hanya boleh huruf"
                           oninvalid="this.setCustomValidity('Nama kecamatan hanya boleh huruf')"
                           oninput="this.setCustomValidity('')">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" style="border-radius:11px;font-weight:600;font-size:13px;"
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
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEdit" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-pen me-2"></i>Edit Kecamatan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn" style="border-radius:11px;font-weight:600;font-size:13px;"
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
document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        document.getElementById('formEdit').action = "<?= base_url('kecamatan/update/') ?>" + id;
        document.getElementById('editBody').innerHTML = `
            <label>Nama Kecamatan</label>
            <input type="text" name="nama_kecamatan" class="form-control"
                   value="${this.dataset.nama}"
                   required
                   pattern="[A-Za-z\\s]+"
                   title="Nama kecamatan hanya boleh huruf"
                   oninvalid="this.setCustomValidity('Nama kecamatan hanya boleh huruf')"
                   oninput="this.setCustomValidity('')">
        `;
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    });
});
</script>

<?= $this->endSection() ?>
