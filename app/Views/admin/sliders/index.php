<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
        <h5 class="m-0 fw-bold">Daftar Slider</h5>
        <a href="/admin/sliders/create" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Slider</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Gambar</th>
                        <th>Caption</th>
                        <th>Produk</th>
                        <th width="10%">Urutan</th>
                        <th width="8%">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($sliders)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data slider.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach($sliders as $slider): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?php 
                                    $imgSrc = !empty($slider['image']) && file_exists('uploads/sliders/'.$slider['image'])
                                              ? base_url('uploads/sliders/'.$slider['image'])
                                              : (!empty($slider['product_image']) && file_exists('uploads/products/'.$slider['product_image'])
                                                  ? base_url('uploads/products/'.$slider['product_image'])
                                                  : 'https://via.placeholder.com/80x60?text=No+Image');
                                ?>
                                <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($slider['caption']) ?>" style="width: 80px; height: 60px; object-fit: cover; border-radius: 6px;">
                            </td>
                            <td class="fw-medium"><?= htmlspecialchars($slider['caption']) ?></td>
                            <td><?= htmlspecialchars($slider['product_name'] ?? '-') ?></td>
                            <td class="text-center"><?= $slider['sort_order'] ?></td>
                            <td class="text-center">
                                <?php if($slider['status']): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="/admin/sliders/edit/<?= $slider['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="/admin/sliders/delete/<?= $slider['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus slider ini?')"><i class="fa-solid fa-trash"></i></a>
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
