<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-6">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-1">Edit Profil</h5>
                <p class="text-muted small mb-4">Perbarui informasi akun admin Anda.</p>

                <form action="/admin/profile/update" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>"
                               value="<?= old('email', $user['email']) ?>" required>
                        <?php if (session('errors.email')): ?>
                            <div class="invalid-feedback"><?= session('errors.email') ?></div>
                        <?php endif; ?>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold text-muted mb-3">Ganti Password</h6>
                    <p class="text-muted small mb-3">Kosongkan jika tidak ingin mengganti password.</p>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Password Baru</label>
                        <input type="password" name="password" class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>"
                               placeholder="Minimal 8 karakter">
                        <?php if (session('errors.password')): ?>
                            <div class="invalid-feedback"><?= session('errors.password') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Konfirmasi Password Baru</label>
                        <input type="password" name="pass_confirm" class="form-control <?= session('errors.pass_confirm') ? 'is-invalid' : '' ?>"
                               placeholder="Ketik ulang password baru">
                        <?php if (session('errors.pass_confirm')): ?>
                            <div class="invalid-feedback"><?= session('errors.pass_confirm') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Simpan</button>
                        <a href="/admin/dashboard" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
