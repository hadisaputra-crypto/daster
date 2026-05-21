<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-1">Pengaturan Toko</h5>
                <p class="text-muted small mb-4">Kelola informasi toko yang ditampilkan di halaman depan.</p>

                <form action="/admin/settings/update" method="post">
                    <?= csrf_field() ?>

                    <div class="row g-4">
                        <!-- Informasi Toko -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="fa-solid fa-store me-2"></i> Informasi Toko</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Nama Toko</label>
                            <input type="text" name="shop_name" class="form-control" value="<?= old('shop_name', $settings['shop_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Meta Description (SEO)</label>
                            <input type="text" name="meta_description" class="form-control" value="<?= old('meta_description', $settings['meta_description'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">Deskripsi Toko</label>
                            <textarea name="shop_description" class="form-control" rows="3"><?= old('shop_description', $settings['shop_description'] ?? '') ?></textarea>
                        </div>

                        <!-- Kontak -->
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="fa-solid fa-address-card me-2"></i> Kontak</h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">Nomor WhatsApp</label>
                            <input type="text" name="whatsapp" class="form-control" value="<?= old('whatsapp', $settings['whatsapp'] ?? '') ?>" placeholder="6281234567890">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">WhatsApp (Tampilan)</label>
                            <input type="text" name="whatsapp_display" class="form-control" value="<?= old('whatsapp_display', $settings['whatsapp_display'] ?? '') ?>" placeholder="0812-3456-7890">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= old('email', $settings['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label text-muted small fw-bold">Alamat</label>
                            <input type="text" name="address" class="form-control" value="<?= old('address', $settings['address'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">Jam Operasional</label>
                            <input type="text" name="business_hours" class="form-control" value="<?= old('business_hours', $settings['business_hours'] ?? '') ?>">
                        </div>

                        <!-- Media Sosial -->
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="fa-solid fa-share-nodes me-2"></i> Media Sosial</h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold"><i class="fa-brands fa-facebook me-1"></i> Facebook</label>
                            <input type="url" name="facebook" class="form-control" value="<?= old('facebook', $settings['facebook'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold"><i class="fa-brands fa-instagram me-1"></i> Instagram</label>
                            <input type="url" name="instagram" class="form-control" value="<?= old('instagram', $settings['instagram'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold"><i class="fa-brands fa-tiktok me-1"></i> TikTok</label>
                            <input type="url" name="tiktok" class="form-control" value="<?= old('tiktok', $settings['tiktok'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Simpan Pengaturan</button>
                        <a href="/admin/dashboard" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
