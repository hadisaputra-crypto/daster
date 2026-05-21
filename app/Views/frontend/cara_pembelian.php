<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<section class="section-padding">
    <div class="container">
        <div class="text-center section-title fade-up">
            <h2 class="fw-bold">Cara Pembelian</h2>
            <p class="text-muted">Mudah dan praktis, berikut langkah-langkah memesan produk kami.</p>
        </div>

        <div class="row g-4 mt-3 justify-content-center">
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100 text-center p-4" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <span class="fw-bold text-primary-custom fs-3">1</span>
                    </div>
                    <h5 class="fw-bold">Pilih Produk</h5>
                    <p class="text-muted small mb-0">Cari dan pilih produk daster favorit Anda dari katalog kami.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100 text-center p-4" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <span class="fw-bold text-primary-custom fs-3">2</span>
                    </div>
                    <h5 class="fw-bold">Klik Beli</h5>
                    <p class="text-muted small mb-0">Klik tombol "Beli" atau "Beli via WhatsApp" pada produk yang dipilih.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100 text-center p-4" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <span class="fw-bold text-primary-custom fs-3">3</span>
                    </div>
                    <h5 class="fw-bold">Konfirmasi</h5>
                    <p class="text-muted small mb-0">Anda akan diarahkan ke WhatsApp untuk konfirmasi pesanan.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay: 0.4s;">
                <div class="card border-0 shadow-sm h-100 text-center p-4" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <span class="fw-bold text-primary-custom fs-3">4</span>
                    </div>
                    <h5 class="fw-bold">Pembayaran</h5>
                    <p class="text-muted small mb-0">Lakukan pembayaran sesuai informasi yang diberikan oleh admin.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay: 0.5s;">
                <div class="card border-0 shadow-sm h-100 text-center p-4" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <span class="fw-bold text-primary-custom fs-3">5</span>
                    </div>
                    <h5 class="fw-bold">Dikirim</h5>
                    <p class="text-muted small mb-0">Pesanan akan diproses dan dikirim ke alamat Anda.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 fade-up">
            <a href="/produk" class="btn btn-custom btn-lg shadow"><i class="fa-solid fa-bag-shopping me-2"></i> Mulai Belanja</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
