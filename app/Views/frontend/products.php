<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<section class="section-padding bg-secondary-custom">
    <div class="container">
        <div class="text-center section-title fade-up">
            <h2 class="fw-bold">Koleksi Produk Kami</h2>
            <p class="text-muted">Pilih daster favoritmu dan rasakan kenyamanannya.</p>
        </div>

        <!-- Search Result Info -->
        <div id="searchInfo" class="text-center mb-4 fade-up" style="display:none;">
            <p class="mb-0 fs-5">Hasil pencarian: "<span id="searchQuery" class="fw-bold text-primary-custom"></span>"</p>
            <a href="/produk" class="text-muted small"><i class="fa-solid fa-xmark me-1"></i> Hapus filter</a>
        </div>

        <div class="row g-4">
            <!-- Sidebar Kategori -->
            <?php if(!empty($categories)): ?>
            <div class="col-lg-3 fade-up">
                <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="fa-solid fa-filter me-2 text-primary-custom"></i> Kategori</h6>
                        <div class="d-flex flex-column gap-2">
                            <button class="btn filter-btn-side active w-100 text-start" data-category="all">Semua Produk</button>
                            <?php foreach($categories as $cat): ?>
                                <button class="btn filter-btn-side w-100 text-start" data-category="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Produk Grid -->
            <div class="<?= !empty($categories) ? 'col-lg-9' : 'col-12' ?>">
                <div class="row g-4" id="productGrid">
                    <?php if(empty($products)): ?>
                        <div class="col-12 text-center text-muted fade-up"><p>Produk belum tersedia.</p></div>
                    <?php else: ?>
                        <?php $delay = 0.1; foreach($products as $product): ?>
                        <div class="col-sm-6 col-md-6 col-lg-4 fade-up product-item" data-category="<?= $product['category_id'] ?>" style="transition-delay: <?= $delay ?>s;">
                            <div class="card border-0 shadow-sm h-100 product-card overflow-hidden" style="border-radius: 16px;">
                                <div class="position-relative overflow-hidden" style="height: 250px;">
                                    <a href="/produk/<?= $product['id'] ?>">
                                        <?php $imgSrc = !empty($product['image']) && $product['image'] != 'default.png' && file_exists('uploads/products/'.$product['image']) ? base_url('uploads/products/'.$product['image']) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80'; ?>
                                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-100 h-100 object-fit-cover transition-transform">
                                    </a>
                                    <?php if($product['discount'] > 0): ?>
                                        <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">- <?= round(($product['discount'] / $product['price']) * 100) ?>%</span>
                                    <?php endif; ?>
                                    <?php if(isset($product['category_name'])): ?>
                                        <span class="badge bg-secondary position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill"><?= $product['category_name'] ?></span>
                                    <?php endif; ?>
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

                                    <?php if($product['stock'] > 0 || $product['sold'] > 0): ?>
                                    <div class="d-flex gap-3 mb-2 small text-muted">
                                        <?php if($product['stock'] > 0): ?><span><i class="fa-solid fa-box me-1"></i> Stok: <?= $product['stock'] ?></span><?php endif; ?>
                                        <?php if($product['sold'] > 0): ?><span><i class="fa-solid fa-fire me-1"></i> Terjual: <?= $product['sold'] ?></span><?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="mt-auto">
                                        <?php $waMsg = "Halo " . get_setting('shop_name', 'Daster Cantik') . ", saya mau pesan produk: " . htmlspecialchars($product['name']) . " dengan harga Rp " . number_format($product['price'] - $product['discount'], 0, ',', '.'); ?>
                                        <a href="https://wa.me/<?= get_setting('whatsapp', '6281234567890') ?>?text=<?= urlencode($waMsg) ?>" target="_blank" class="btn btn-outline-custom btn-sm w-100"><i class="fa-brands fa-whatsapp me-1"></i> Beli</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php $delay += 0.1; if($delay > 0.6) $delay = 0.1; endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn-side');
    const productGrid = document.getElementById('productGrid');
    const productGridContainer = productGrid?.closest('.col-lg-9') || productGrid?.parentElement;
    const searchInfo = document.getElementById('searchInfo');
    const searchQuery = document.getElementById('searchQuery');

    function filterProducts(query) {
        const cat = document.querySelector('.filter-btn-side.active')?.dataset.category || 'all';
        let visible = 0;

        document.querySelectorAll('.product-item').forEach(item => {
            const name = item.querySelector('h6')?.textContent?.toLowerCase() || '';
            const matchCat = cat === 'all' || item.dataset.category === cat;
            const matchSearch = !query || name.includes(query.toLowerCase());
            const show = matchCat && matchSearch;
            item.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (query && searchInfo && searchQuery) {
            searchInfo.style.display = '';
            searchQuery.textContent = query;
        } else if (searchInfo) {
            searchInfo.style.display = 'none';
        }

        let notFound = document.getElementById('searchNotFound');
        if (visible === 0) {
            if (!notFound) {
                notFound = document.createElement('div');
                notFound.className = 'col-12 text-center py-5 fade-up';
                notFound.id = 'searchNotFound';
                notFound.innerHTML = '<i class="fa-solid fa-search fs-1 text-muted mb-3 d-block"></i><p class="text-muted fs-5">Produk tidak ditemukan</p>';
                productGrid.appendChild(notFound);
            }
            notFound.style.display = '';
        } else if (notFound) {
            notFound.style.display = 'none';
        }
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterProducts(new URLSearchParams(window.location.search).get('q'));
        });
    });

    // Auto-filter from URL param ?q=
    const urlParams = new URLSearchParams(window.location.search);
    const queryParam = urlParams.get('q');
    if (queryParam) filterProducts(queryParam);
});
</script>

<style>
    .product-card:hover img { transform: scale(1.05); }
    .filter-btn-side { background: #f8f9fa; color: #555; border: none; border-radius: 10px; padding: 10px 16px; font-size: 0.9rem; transition: all 0.3s; }
    .filter-btn-side:hover { background: #fce4ec; color: var(--primary-color); }
    .filter-btn-side.active { background: var(--primary-color) !important; color: #fff !important; }
</style>

<?= $this->endSection() ?>
