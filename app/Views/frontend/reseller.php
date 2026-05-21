<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<section class="section-padding">
    <div class="container">
        <div class="text-center section-title fade-up">
            <h2 class="fw-bold">Program Reseller</h2>
            <p class="text-muted">Jadilah bagian dari keluarga besar Daster Cantik dan dapatkan keuntungan menarik.</p>
        </div>
        
        <div class="row g-4 mt-2">
            <div class="col-lg-4 fade-up" style="transition-delay: 0.1s;">
                <div class="card border-0 shadow-sm p-4 h-100 text-center" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-percent fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Harga Reseller</h5>
                    <p class="text-muted small">Dapatkan harga khusus reseller dengan diskon hingga 20% dari harga retail untuk setiap pembelian.</p>
                </div>
            </div>
            
            <div class="col-lg-4 fade-up" style="transition-delay: 0.2s;">
                <div class="card border-0 shadow-sm p-4 h-100 text-center" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-box-open fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Tanpa Stok Minimal</h5>
                    <p class="text-muted small">Tidak ada kewajiban stok minimal. Beli sesuai kebutuhan Anda, sistem dropship tersedia.</p>
                </div>
            </div>
            
            <div class="col-lg-4 fade-up" style="transition-delay: 0.3s;">
                <div class="card border-0 shadow-sm p-4 h-100 text-center" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-truck-fast fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Kirim Langsung</h5>
                    <p class="text-muted small">Kami kirim barang langsung ke pelanggan Anda dengan kemasan eksklusif dan gratis ongkir.</p>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center mt-5">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-5 text-center fade-up" style="border-radius: 16px; background: linear-gradient(135deg, #d63384 0%, #b82d72 100%);">
                    <h3 class="fw-bold text-white mb-3">Tertarik Jadi Reseller?</h3>
                    <p class="text-white opacity-75 mb-4">Hubungi kami sekarang untuk informasi lebih lanjut tentang program reseller.</p>
                    <a href="https://wa.me/<?= get_setting('whatsapp', '6281234567890') ?>?text=Halo%20<?= urlencode(get_setting('shop_name', 'Daster Cantik')) ?>,%20saya%20tertarik%20menjadi%20reseller.%20Mohon%20informasinya." target="_blank" class="btn btn-light btn-lg fw-bold shadow">
                        <i class="fa-brands fa-whatsapp me-2"></i> Daftar Reseller
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
