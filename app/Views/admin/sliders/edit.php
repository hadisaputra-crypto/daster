<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h5 class="m-0 fw-bold">Edit Slider</h5>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="/admin/sliders/update/<?= $slider['id'] ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Produk Terkait <span class="text-muted fw-normal">(opsional)</span></label>
                        <select name="product_id" class="form-select">
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach($products as $product): ?>
                                <option value="<?= $product['id'] ?>" <?= old('product_id', $slider['product_id']) == $product['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($product['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Gambar Slider <span class="text-muted fw-normal">(opsional, max 2MB)</span></label>
                        <?php if(!empty($slider['image'])): ?>
                            <div class="mb-2">
                                <img src="<?= base_url('uploads/sliders/'.$slider['image']) ?>" style="max-height: 100px; border-radius: 6px;">
                                <p class="text-muted small mt-1">Gambar saat ini. Upload gambar baru untuk mengganti.</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Caption <span class="text-danger">*</span></label>
                        <input type="text" name="caption" class="form-control" value="<?= old('caption', $slider['caption']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Subtitle</label>
                        <textarea name="subtitle" class="form-control" rows="2"><?= old('subtitle', $slider['subtitle']) ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Urutan</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= old('sort_order', $slider['sort_order']) ?>" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select">
                                <option value="1" <?= old('status', $slider['status']) == '1' ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= old('status', $slider['status']) == '0' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/admin/sliders" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Slider</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
