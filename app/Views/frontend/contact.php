<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 fade-up">
                <div class="section-title text-start">
                    <h2 class="fw-bold">Hubungi Kami</h2>
                    <p class="text-muted">Jangan ragu untuk menghubungi kami jika ada pertanyaan atau keperluan lainnya.</p>
                </div>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fa-brands fa-whatsapp fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="fw-bold mb-1">WhatsApp</h6>
                        <p class="text-muted mb-0"><?= get_setting('whatsapp_display', '0812-3456-7890') ?></p>
                        <a href="https://wa.me/<?= get_setting('whatsapp', '6281234567890') ?>" target="_blank" class="text-decoration-none small text-primary-custom">Klik untuk chat langsung</a>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-envelope fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="fw-bold mb-1">Email</h6>
                        <p class="text-muted mb-0"><?= get_setting('email', 'hello@dastercantik.com') ?></p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-location-dot fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="fw-bold mb-1">Alamat</h6>
                        <p class="text-muted mb-0"><?= get_setting('address', 'Jl. Mawar Merah No. 12, Jakarta') ?></p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-clock fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="fw-bold mb-1">Jam Operasional</h6>
                        <p class="text-muted mb-0"><?= get_setting('business_hours', 'Senin - Sabtu: 08.00 - 17.00 WIB') ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 fade-up" style="transition-delay: 0.2s;">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
                    <h5 class="fw-bold mb-4">Kirim Pesan</h5>
                    <form action="https://wa.me/<?= get_setting('whatsapp', '6281234567890') ?>" method="GET" target="_blank">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nama</label>
                            <input type="text" name="text" class="form-control" required placeholder="Nama Anda">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Pesan</label>
                            <textarea name="text" class="form-control" rows="4" required placeholder="Tulis pesan Anda..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-custom w-100">
                            <i class="fa-brands fa-whatsapp me-1"></i> Kirim via WhatsApp
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
