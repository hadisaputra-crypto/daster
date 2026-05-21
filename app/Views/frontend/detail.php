<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<div class="container py-5 mt-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Beranda</a></li>
            <li class="breadcrumb-item"><a href="/produk" class="text-decoration-none text-muted">Produk</a></li>
            <li class="breadcrumb-item active text-dark fw-medium"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-5 mb-5">
        <!-- Product Gallery -->
        <div class="col-md-6 fade-up">
            <?php 
                $allImages = [['image' => $product['image'], 'sort' => 0]];
                foreach ($extra_images as $ei) {
                    $allImages[] = $ei;
                }
            ?>
            <div id="productGallery" class="carousel slide" data-bs-ride="false">
                <div class="carousel-inner rounded-4 shadow-sm">
                    <?php $first = true; foreach($allImages as $img): ?>
                    <?php
                        $imgPath = !empty($img['image']) && file_exists('uploads/products/'.$img['image'])
                                   ? base_url('uploads/products/'.$img['image'])
                                   : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80';
                    ?>
                    <div class="carousel-item <?= $first ? 'active' : '' ?>">
                        <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="d-block w-100" style="max-height: 500px; object-fit: cover;">
                    </div>
                    <?php $first = false; endforeach; ?>
                </div>
                <?php if(count($allImages) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#productGallery" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productGallery" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                </button>
                <?php endif; ?>
            </div>
            <!-- Thumbnails -->
            <?php if(count($allImages) > 1): ?>
            <div class="d-flex gap-2 mt-3">
                <?php $first = true; foreach($allImages as $img): ?>
                <?php
                    $thumbPath = !empty($img['image']) && file_exists('uploads/products/'.$img['image'])
                                 ? base_url('uploads/products/'.$img['image'])
                                 : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=200&q=60';
                ?>
                <img src="<?= $thumbPath ?>" class="rounded border <?= $first ? 'border-danger' : '' ?>" style="width: 70px; height: 70px; object-fit: cover; cursor: pointer;" data-bs-target="#productGallery" data-bs-slide-to="<?= $loop ?? 0 ?>" onclick="document.querySelectorAll('#productGallery .carousel-item').forEach((el,i)=>{if(i==<?= $loop ?? 0 ?>)el.classList.add('active');else el.classList.remove('active')})">
                <?php $first = false; $loop = ($loop ?? 0) + 1; endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Product Info -->
        <div class="col-md-6 fade-up" style="transition-delay: 0.2s;">
            <div class="mb-2">
                <span class="badge bg-secondary mb-2"><?= $product['category_name'] ?? 'Uncategorized' ?></span>
                <?php if($product['stock'] > 0): ?>
                    <span class="badge bg-success ms-1"><i class="fa-solid fa-check me-1"></i> Stok: <?= $product['stock'] ?></span>
                <?php else: ?>
                    <span class="badge bg-danger ms-1">Stok Habis</span>
                <?php endif; ?>
                <?php if($product['sold'] > 0): ?>
                    <span class="badge bg-warning text-dark ms-1"><i class="fa-solid fa-fire me-1"></i> Terjual <?= $product['sold'] ?></span>
                <?php endif; ?>
            </div>
            
            <h1 class="fw-bold mb-3 text-dark"><?= htmlspecialchars($product['name']) ?></h1>
            
            <div class="d-flex align-items-center gap-3 mb-4">
                <?php if($product['discount'] > 0): ?>
                    <h2 class="text-primary-custom fw-bold mb-0">Rp <?= number_format($product['price'] - $product['discount'], 0, ',', '.') ?></h2>
                    <span class="text-muted text-decoration-line-through fs-5">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                    <span class="badge bg-danger">- <?= round(($product['discount'] / $product['price']) * 100) ?>%</span>
                <?php else: ?>
                    <h2 class="text-primary-custom fw-bold mb-0">Rp <?= number_format($product['price'], 0, ',', '.') ?></h2>
                <?php endif; ?>
            </div>
            
            <div class="mb-4">
                <h5 class="fw-bold mb-3">Deskripsi Produk</h5>
                <p class="text-muted" style="line-height: 1.8;">
                    <?= nl2br(htmlspecialchars($product['description'] ?? 'Belum ada deskripsi.')) ?>
                </p>
            </div>
            
            <hr class="text-muted mb-4">
            
            <div class="d-grid gap-3">
                <?php 
                    $waMsg = "Halo " . get_setting('shop_name', 'Daster Cantik') . ", saya mau pesan produk:\nNama: " . htmlspecialchars($product['name']) . "\nHarga: Rp " . number_format($product['price'] - $product['discount'], 0, ',', '.');
                ?>
                <a href="https://wa.me/<?= get_setting('whatsapp', '6281234567890') ?>?text=<?= urlencode($waMsg) ?>" target="_blank" class="btn btn-whatsapp btn-lg d-flex align-items-center justify-content-center">
                    <i class="fa-brands fa-whatsapp fs-4 me-2"></i> Beli via WhatsApp
                </a>
                <a href="/produk" class="btn btn-light btn-lg border">
                    <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Katalog
                </a>
            </div>
            
            <div class="mt-4 p-4 bg-light rounded-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fa-solid fa-truck-fast text-primary-custom me-3 fs-4"></i>
                    <div>
                        <span class="fw-bold d-block">Pengiriman Cepat</span>
                        <small class="text-muted">Dikirim di hari yang sama untuk pesanan sebelum jam 15.00</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="row justify-content-center mt-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fa-solid fa-comments me-2 text-primary-custom"></i> Komentar</h5>

                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success py-2"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <?php if(session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger py-2">
                            <ul class="mb-0"><?php foreach(session()->getFlashdata('errors') as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
                        </div>
                    <?php endif; ?>

                    <!-- Comment Form -->
                    <form action="/produk/<?= $product['id'] ?>/komentar" method="post" class="mb-4">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Nama Anda" value="<?= old('name') ?>" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="content" class="form-control" rows="3" placeholder="Tulis komentar..." required><?= old('content') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-custom"><i class="fa-solid fa-paper-plane me-1"></i> Kirim</button>
                    </form>

                    <hr>

                    <!-- Daftar Komentar -->
                    <?php if(empty($comments)): ?>
                        <p class="text-muted text-center my-4">Belum ada komentar. Jadilah yang pertama!</p>
                    <?php else: ?>
                        <?php foreach($comments as $c): ?>
                        <div class="d-flex mb-3 pb-3 border-bottom">
                            <div class="bg-primary-custom text-white rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 40px; height: 40px;"><?= strtoupper(substr($c['name'], 0, 1)) ?></div>
                            <div class="ms-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold small"><?= htmlspecialchars($c['name']) ?></span>
                                    <span class="text-muted" style="font-size: 11px;"><?= date('d M Y H:i', strtotime($c['created_at'])) ?></span>
                                </div>
                                <p class="mb-0 text-muted small"><?= htmlspecialchars($c['content']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Produk Populer & Diskon -->
<?php if(!empty($bestProducts) || !empty($discountProducts)): ?>
<div class="bg-secondary-custom py-5 mt-5">
    <div class="container">
        <?php if(!empty($bestProducts)): ?>
        <div class="mb-5">
            <div class="text-center section-title fade-up">
                <h3 class="fw-bold"><i class="fa-solid fa-crown text-warning me-2"></i> Produk Populer</h3>
                <p class="text-muted">Produk favorit yang banyak dibeli pelanggan.</p>
            </div>
            <div class="row g-4 mt-2">
                <?php $delay = 0.1; foreach($bestProducts as $bp): ?>
                <div class="col-6 col-md-3 fade-up" style="transition-delay: <?= $delay ?>s;">
                    <div class="card border-0 shadow-sm h-100 product-card overflow-hidden" style="border-radius: 16px;">
                        <div class="position-relative overflow-hidden" style="height: 200px;">
                            <a href="/produk/<?= $bp['id'] ?>">
                                <img src="<?= !empty($bp['image']) && file_exists('uploads/products/'.$bp['image']) ? base_url('uploads/products/'.$bp['image']) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80' ?>" alt="<?= htmlspecialchars($bp['name']) ?>" class="w-100 h-100 object-fit-cover transition-transform">
                            </a>
                            <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2 px-2 py-1 rounded-pill small"><i class="fa-solid fa-crown me-1"></i> Best Seller</span>
                        </div>
                        <div class="card-body p-3">
                            <a href="/produk/<?= $bp['id'] ?>" class="text-decoration-none text-dark"><h6 class="fw-bold mb-1 small"><?= htmlspecialchars($bp['name']) ?></h6></a>
                            <div class="d-flex align-items-center gap-1 mb-2">
                                <?php if($bp['discount'] > 0): ?>
                                    <span class="text-primary-custom fw-bold small">Rp <?= number_format($bp['price'] - $bp['discount'], 0, ',', '.') ?></span>
                                <?php else: ?>
                                    <span class="text-primary-custom fw-bold small">Rp <?= number_format($bp['price'], 0, ',', '.') ?></span>
                                <?php endif; ?>
                            </div>
                            <a href="/produk/<?= $bp['id'] ?>" class="btn btn-outline-custom btn-sm w-100">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <?php $delay += 0.1; endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!empty($discountProducts)): ?>
        <div>
            <div class="text-center section-title fade-up">
                <h3 class="fw-bold"><i class="fa-solid fa-tag text-danger me-2"></i> Diskon Spesial</h3>
                <p class="text-muted">Jangan lewatkan harga spesial hari ini.</p>
            </div>
            <div class="row g-4 mt-2">
                <?php $delay = 0.1; foreach($discountProducts as $dp): ?>
                <div class="col-6 col-md-3 fade-up" style="transition-delay: <?= $delay ?>s;">
                    <div class="card border-0 shadow-sm h-100 product-card overflow-hidden" style="border-radius: 16px;">
                        <div class="position-relative overflow-hidden" style="height: 200px;">
                            <a href="/produk/<?= $dp['id'] ?>">
                                <img src="<?= !empty($dp['image']) && file_exists('uploads/products/'.$dp['image']) ? base_url('uploads/products/'.$dp['image']) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80' ?>" alt="<?= htmlspecialchars($dp['name']) ?>" class="w-100 h-100 object-fit-cover transition-transform">
                            </a>
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2 px-2 py-1 rounded-pill small">- <?= round(($dp['discount'] / $dp['price']) * 100) ?>%</span>
                        </div>
                        <div class="card-body p-3">
                            <a href="/produk/<?= $dp['id'] ?>" class="text-decoration-none text-dark"><h6 class="fw-bold mb-1 small"><?= htmlspecialchars($dp['name']) ?></h6></a>
                            <div class="d-flex align-items-center gap-1 mb-2">
                                <span class="text-primary-custom fw-bold small">Rp <?= number_format($dp['price'] - $dp['discount'], 0, ',', '.') ?></span>
                                <span class="text-muted text-decoration-line-through small">Rp <?= number_format($dp['price'], 0, ',', '.') ?></span>
                            </div>
                            <a href="/produk/<?= $dp['id'] ?>" class="btn btn-outline-custom btn-sm w-100">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <?php $delay += 0.1; endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
