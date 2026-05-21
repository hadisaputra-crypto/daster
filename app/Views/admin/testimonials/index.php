<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
        <h5 class="m-0 fw-bold">Daftar Testimoni</h5>
        <a href="/admin/testimonials/create" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Testimoni</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">Gambar</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th width="40%">Konten</th>
                        <th width="8%">Rating</th>
                        <th width="8%">Status</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($testimonials)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-3">Belum ada data testimoni.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach($testimonials as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if($t['image']): ?>
                                    <img src="/uploads/testimonials/<?= $t['image'] ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                <?php else: ?>
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;"><?= strtoupper(substr($t['name'], 0, 1)) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-medium"><?= htmlspecialchars($t['name']) ?></td>
                            <td><?= htmlspecialchars($t['role'] ?? '-') ?></td>
                            <td><small><?= htmlspecialchars(substr($t['content'], 0, 80)) ?>...</small></td>
                            <td class="text-warning"><?= str_repeat('<i class="fa-solid fa-star"></i>', $t['rating']) ?><?= $t['rating'] < 5 ? str_repeat('<i class="fa-regular fa-star"></i>', 5 - $t['rating']) : '' ?></td>
                            <td class="text-center"><?= $t['status'] ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                            <td class="text-center">
                                <a href="/admin/testimonials/edit/<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="/admin/testimonials/delete/<?= $t['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus testimoni ini?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
