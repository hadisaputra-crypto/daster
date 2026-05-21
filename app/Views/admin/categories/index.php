<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
        <h5 class="m-0 fw-bold">Daftar Kategori</h5>
        <a href="/admin/categories/create" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Kategori</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($categories)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data kategori.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach($categories as $category): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-medium"><?= htmlspecialchars($category['name']) ?></td>
                            <td class="text-center">
                                <a href="/admin/categories/edit/<?= $category['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="/admin/categories/delete/<?= $category['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')"><i class="fa-solid fa-trash"></i></a>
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
