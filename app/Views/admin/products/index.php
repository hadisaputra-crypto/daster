<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
        <h5 class="m-0 fw-bold">Daftar Produk</h5>
        <div class="d-flex gap-2 align-items-center">
            <input type="text" id="searchProduct" class="form-control form-control-sm" placeholder="Cari produk..." style="width: 220px;" autocomplete="off">
            <a href="/admin/products/create" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Produk</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">Gambar</th>
                        <th>Produk</th>
                        <th width="12%">Harga</th>
                        <th width="8%">Diskon</th>
                        <th width="8%">Stok</th>
                        <th width="8%">Terjual</th>
                        <th width="10%">Kategori</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="productTableBody">
                    <?php if(empty($products)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data produk.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach($products as $product): ?>
                        <tr class="product-row">
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if($product['image']): ?>
                                    <img src="/uploads/products/<?= $product['image'] ?>" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light text-muted border" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">No</div>
                                <?php endif; ?>
                            </td>
                            <td><div class="fw-bold"><?= htmlspecialchars($product['name']) ?></div></td>
                            <td class="text-primary-custom fw-bold">Rp <?= number_format($product['price'], 0, ',', '.') ?></td>
                            <td><?= $product['discount'] > 0 ? 'Rp '.number_format($product['discount'], 0, ',', '.') : '-' ?></td>
                            <td class="text-center"><?= $product['stock'] ?></td>
                            <td class="text-center"><?= $product['sold'] ?></td>
                            <td><span class="badge bg-secondary"><?= $product['category_name'] ?? '-' ?></span></td>
                            <td class="text-center">
                                <a href="/admin/products/edit/<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="/admin/products/delete/<?= $product['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus produk ini?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <p id="noResult" class="text-center text-muted py-4 d-none"><i class="fa-solid fa-search me-2"></i>Produk tidak ditemukan</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchProduct');
    const rows = document.querySelectorAll('.product-row');
    const noResult = document.getElementById('noResult');

    searchInput?.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        let visible = 0;

        rows.forEach(row => {
            const name = row.querySelector('td:nth-child(3)')?.textContent?.toLowerCase() || '';
            const match = !q || name.includes(q);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        noResult?.classList.toggle('d-none', visible > 0 || !q);
    });
});
</script>

<?= $this->endSection() ?>
