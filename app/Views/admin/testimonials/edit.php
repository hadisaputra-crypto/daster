<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h5 class="m-0 fw-bold">Edit Testimoni</h5>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0"><?php foreach(session()->getFlashdata('errors') as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>
                <form action="/admin/testimonials/update/<?= $testimonial['id'] ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="<?= old('name', $testimonial['name']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Role/Pekerjaan</label>
                                <input type="text" name="role" class="form-control" value="<?= old('role', $testimonial['role']) ?>">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Konten Testimoni <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="3" required><?= old('content', $testimonial['content']) ?></textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Rating <span class="text-danger">*</span></label>
                            <select name="rating" class="form-select">
                                <?php for($i=5; $i>=1; $i--): ?>
                                <option value="<?= $i ?>" <?= old('rating', $testimonial['rating']) == $i ? 'selected' : '' ?>><?= $i ?> Bintang</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select">
                                <option value="1" <?= old('status', $testimonial['status']) == '1' ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= old('status', $testimonial['status']) == '0' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Ganti Foto</label>
                            <?php if($testimonial['image']): ?>
                                <div class="mb-1"><img src="/uploads/testimonials/<?= $testimonial['image'] ?>" style="max-height: 50px; border-radius: 50%;"></div>
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="/admin/testimonials" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
