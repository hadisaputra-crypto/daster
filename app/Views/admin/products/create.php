<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom-0">
        <h5 class="m-0 fw-bold">Tambah Produk Baru</h5>
    </div>
    <div class="card-body">
        <?php if(session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php foreach(session()->getFlashdata('errors') as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form action="/admin/products/store" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Nama Produk</label>
                        <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4"><?= old('description') ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="<?= old('price') ?>" required min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Diskon (Rp)</label>
                        <input type="number" name="discount" class="form-control" value="<?= old('discount', 0) ?>" min="0">
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold text-muted small">Stok</label>
                            <input type="number" name="stock" class="form-control" value="<?= old('stock', 0) ?>" min="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold text-muted small">Terjual</label>
                            <input type="number" name="sold" class="form-control" value="<?= old('sold', 0) ?>" min="0">
                        </div>
                    </div>
                </div>
            </div>

            <hr class="text-muted">
            <h6 class="fw-bold mb-3">Gambar Produk</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted small">Gambar Utama <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted small">Gambar 2 (opsional)</label>
                    <input type="file" name="image2" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted small">Gambar 3 (opsional)</label>
                    <input type="file" name="image3" class="form-control" accept="image/*">
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between">
                <a href="/admin/products" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
