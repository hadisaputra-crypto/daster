<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<!-- Hero / Slider Section -->
<section id="beranda" class="position-relative overflow-hidden">
    <!-- Decorative flowers -->
    <div class="slider-floral-bg"></div>

    <?php if(!empty($sliders)): ?>
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php $idx = 0; foreach($sliders as $slider): ?>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>"></button>
            <?php $idx++; endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php $idx = 0; foreach($sliders as $slider): ?>
            <?php
                $slideImg = !empty($slider['image']) && file_exists('uploads/sliders/'.$slider['image'])
                            ? base_url('uploads/sliders/'.$slider['image'])
                            : (!empty($slider['product_image']) && file_exists('uploads/products/'.$slider['product_image'])
                                ? base_url('uploads/products/'.$slider['product_image'])
                                : 'https://images.unsplash.com/photo-1515347619362-75feec4dc32b?auto=format&fit=crop&w=1600&q=80');
            ?>
            <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                <div class="d-flex align-items-center" style="min-height: 85vh; background: linear-gradient(135deg, #fdf2f2 0%, #fff5f5 30%, #fff 70%);">
                    <div class="flower-corner flower-tl"></div>
                    <div class="flower-corner flower-br"></div>
                    <div class="container position-relative" style="z-index: 2;">
                        <div class="row align-items-center g-5">
                            <div class="col-lg-6 fade-up">
                                <h1 class="display-4 fw-bold mb-3 text-dark"><?= htmlspecialchars($slider['caption'] ?? 'Daster Nyaman & Stylish') ?></h1>
                                <p class="lead text-muted mb-4"><?= htmlspecialchars($slider['subtitle'] ?? 'Tampil cantik paripurna meskipun hanya di rumah.') ?></p>
                                <div class="d-flex flex-wrap gap-3">
                                    <?php if(!empty($slider['product_id'])): ?>
                                    <a href="/produk/<?= $slider['product_id'] ?>" class="btn btn-custom btn-lg shadow">Lihat Produk <i class="fa-solid fa-arrow-right ms-2"></i></a>
                                    <?php endif; ?>
                                    <a href="/produk" class="btn btn-outline-custom btn-lg shadow">Belanja Sekarang</a>
                                </div>
                            </div>
                            <div class="col-lg-6 fade-up" style="transition-delay: 0.2s;">
                                <div class="position-relative">
                                    <img src="<?= $slideImg ?>" alt="<?= htmlspecialchars($slider['caption'] ?? 'Slider') ?>" class="img-fluid rounded-4 shadow-lg" style="max-height: 500px; width: 100%; object-fit: cover; border: 10px solid rgba(214,51,132,0.3);">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php $idx++; endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="rounded-circle d-flex align-items-center justify-content-center" aria-hidden="true" style="width: 50px; height: 50px; background-color: rgba(255,255,255,0.5);"><i class="fa-solid fa-chevron-left text-dark"></i></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="rounded-circle d-flex align-items-center justify-content-center" aria-hidden="true" style="width: 50px; height: 50px; background-color: rgba(255,255,255,0.5);"><i class="fa-solid fa-chevron-right text-dark"></i></span>
        </button>
    </div>
    <?php else: ?>
    <div class="position-relative d-flex align-items-center" style="min-height: 80vh; overflow: hidden; background: linear-gradient(135deg, #fdf2f2 0%, #fff5f5 30%, #fff 70%);">
        <div class="flower-corner flower-tl"></div>
        <div class="flower-corner flower-br"></div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 fade-up">
                    <h1 class="display-4 fw-bold mb-3 text-dark">Daster Nyaman & Stylish untuk Sehari-hari</h1>
                    <p class="lead text-muted mb-4">Tampil cantik paripurna meskipun hanya di rumah. Terbuat dari bahan premium yang adem, menyerap keringat, dengan desain kekinian yang memukau.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="/produk" class="btn btn-custom btn-lg shadow">Belanja Sekarang <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <div class="col-lg-6 fade-up" style="transition-delay: 0.2s;">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1515347619362-75feec4dc32b?auto=format&fit=crop&w=800&q=80" alt="Daster Nyaman" class="img-fluid rounded-4 shadow-lg" style="border: 10px solid rgba(214,51,132,0.3);">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>

<!-- Produk Terlaris -->
<?php if(!empty($bestProducts)): ?>
<section class="section-padding">
    <div class="container">
        <div class="text-center section-title fade-up">
            <h2 class="fw-bold"><i class="fa-solid fa-fire text-danger me-2"></i> Produk Terlaris</h2>
            <p class="text-muted">Produk favorit yang paling banyak dibeli pelanggan.</p>
        </div>
        <div class="row g-4 mt-2">
            <?php $delay = 0.1; foreach($bestProducts as $product): ?>
            <div class="col-sm-6 col-lg-3 fade-up" style="transition-delay: <?= $delay ?>s;">
                <div class="card border-0 shadow-sm h-100 product-card overflow-hidden" style="border-radius: 16px;">
                    <div class="position-relative overflow-hidden" style="height: 250px;">
                        <a href="/produk/<?= $product['id'] ?>">
                            <?php $imgSrc = !empty($product['image']) && file_exists('uploads/products/'.$product['image']) ? base_url('uploads/products/'.$product['image']) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80'; ?>
                            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-100 h-100 object-fit-cover transition-transform">
                        </a>
                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill"><i class="fa-solid fa-crown me-1"></i> Best Seller</span>
                    </div>
                    <div class="card-body p-3 d-flex flex-column">
                        <a href="/produk/<?= $product['id'] ?>" class="text-decoration-none text-dark">
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($product['name']) ?></h6>
                        </a>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <?php if($product['discount'] > 0): ?>
                                <span class="text-primary-custom fw-bold">Rp <?= number_format($product['price'] - $product['discount'], 0, ',', '.') ?></span>
                                <span class="text-muted text-decoration-line-through small">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                            <?php else: ?>
                                <span class="text-primary-custom fw-bold">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-auto">
                            <a href="https://wa.me/<?= get_setting('whatsapp', '6281234567890') ?>?text=Halo%20<?= urlencode(get_setting('shop_name', 'Daster Cantik')) ?>,%20saya%20mau%20pesan:%20<?= urlencode($product['name']) ?>" target="_blank" class="btn btn-outline-custom btn-sm w-100"><i class="fa-brands fa-whatsapp"></i> Beli</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php $delay += 0.1; endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Produk Diskon -->
<?php if(!empty($discountProducts)): ?>
<section class="section-padding bg-secondary-custom">
    <div class="container">
        <div class="text-center section-title fade-up">
            <h2 class="fw-bold"><i class="fa-solid fa-tag text-danger me-2"></i> Produk Diskon</h2>
            <p class="text-muted">Jangan lewatkan penawaran spesial dengan harga terbaik.</p>
        </div>
        <div class="row g-4 mt-2">
            <?php $delay = 0.1; foreach($discountProducts as $product): ?>
            <div class="col-sm-6 col-lg-3 fade-up" style="transition-delay: <?= $delay ?>s;">
                <div class="card border-0 shadow-sm h-100 product-card overflow-hidden" style="border-radius: 16px;">
                    <div class="position-relative overflow-hidden" style="height: 250px;">
                        <a href="/produk/<?= $product['id'] ?>">
                            <?php $imgSrc = !empty($product['image']) && file_exists('uploads/products/'.$product['image']) ? base_url('uploads/products/'.$product['image']) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80'; ?>
                            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-100 h-100 object-fit-cover transition-transform">
                        </a>
                        <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">- <?= round(($product['discount'] / $product['price']) * 100) ?>%</span>
                    </div>
                    <div class="card-body p-3 d-flex flex-column">
                        <a href="/produk/<?= $product['id'] ?>" class="text-decoration-none text-dark">
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($product['name']) ?></h6>
                        </a>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="text-primary-custom fw-bold">Rp <?= number_format($product['price'] - $product['discount'], 0, ',', '.') ?></span>
                            <span class="text-muted text-decoration-line-through small">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                        </div>
                        <div class="mt-auto">
                            <a href="https://wa.me/<?= get_setting('whatsapp', '6281234567890') ?>?text=Halo%20<?= urlencode(get_setting('shop_name', 'Daster Cantik')) ?>,%20saya%20mau%20pesan:%20<?= urlencode($product['name']) ?>" target="_blank" class="btn btn-outline-custom btn-sm w-100"><i class="fa-brands fa-whatsapp"></i> Beli</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php $delay += 0.1; endforeach; ?>
        </div>
        <div class="text-center mt-4 fade-up">
            <a href="/produk" class="btn btn-custom shadow">Lihat Semua Produk <i class="fa-solid fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Keunggulan Section -->
<section id="keunggulan" class="section-padding">
    <div class="container">
        <div class="text-center section-title fade-up">
            <h2 class="fw-bold">Kenapa Memilih Kami?</h2>
            <p class="text-muted">Kualitas terbaik untuk kenyamanan bersantai Anda di rumah.</p>
        </div>
        <div class="row g-4 mt-2">
            <div class="col-md-6 col-lg-3 fade-up" style="transition-delay: 0.1s;">
                <div class="card h-100 border-0 shadow-sm text-center p-4 transition-hover" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;"><i class="fa-solid fa-wind fs-3"></i></div>
                    <h5 class="fw-bold">Bahan Adem</h5>
                    <p class="text-muted small mb-0">Terbuat dari katun rayon premium yang super lembut, memberikan sirkulasi udara maksimal.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 fade-up" style="transition-delay: 0.2s;">
                <div class="card h-100 border-0 shadow-sm text-center p-4 transition-hover" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;"><i class="fa-solid fa-wand-magic-sparkles fs-3"></i></div>
                    <h5 class="fw-bold">Desain Stylish</h5>
                    <p class="text-muted small mb-0">Potongan elegan dan motif modern membuat Anda tetap tampil cantik meskipun di rumah saja.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 fade-up" style="transition-delay: 0.3s;">
                <div class="card h-100 border-0 shadow-sm text-center p-4 transition-hover" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;"><i class="fa-solid fa-tag fs-3"></i></div>
                    <h5 class="fw-bold">Harga Terjangkau</h5>
                    <p class="text-muted small mb-0">Dapatkan kualitas setara butik ternama dengan harga yang sangat ramah di kantong Anda.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 fade-up" style="transition-delay: 0.4s;">
                <div class="card h-100 border-0 shadow-sm text-center p-4 transition-hover" style="border-radius: 16px;">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;"><i class="fa-solid fa-droplet fs-3"></i></div>
                    <h5 class="fw-bold">Warna Awet</h5>
                    <p class="text-muted small mb-0">Pewarnaan berkualitas tinggi yang membuat warna daster tetap cerah walau sering dicuci.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .transition-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .transition-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
    .product-card:hover img { transform: scale(1.05); }
</style>

<?= $this->endSection() ?>
