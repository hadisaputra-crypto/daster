<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= get_setting('meta_description', 'Koleksi daster cantik, nyaman, dan stylish untuk sehari-hari dengan bahan premium.') ?>">
    <title><?= $title ?? (get_setting('shop_name', 'Daster Cantik') . ' | Baju Rumah Nyaman & Stylish') ?></title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS (Inline for specific red theme) -->
    <style>
        :root {
            --primary-color: #d63384;
            --primary-light: #ff6b9d;
            --primary-dark: #a01d6b;
            --secondary-bg: #f8f9fa;
            --bs-danger: #d63384;
            --bs-danger-rgb: 214, 51, 132;
        }
        
        body { font-family: 'Outfit', sans-serif; color: #333; overflow-x: hidden; scroll-behavior: smooth; }
        
        .text-primary-custom { color: var(--primary-color) !important; }
        .bg-primary-custom { background-color: var(--primary-color) !important; }
        .bg-secondary-custom { background-color: var(--secondary-bg) !important; }
        
        /* Bootstrap overrides */
        .text-danger { color: #d63384 !important; }
        .bg-danger { background-color: #d63384 !important; }
        .alert-danger { background-color: #fce4ec !important; color: #a01d6b !important; border-color: #f8b4d9 !important; }
        .btn-outline-danger { color: #d63384 !important; border-color: #d63384 !important; }
        .btn-outline-danger:hover { background-color: #d63384 !important; border-color: #d63384 !important; color: #fff !important; }

        /* Buttons */
        .btn-custom { background-color: var(--primary-color); color: white; padding: 10px 24px; border-radius: 30px; font-weight: 500; transition: all 0.3s ease; border: 2px solid transparent; }
        .btn-custom:hover { background-color: var(--primary-dark); color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(214,51,132,0.3); }
        .btn-outline-custom { background-color: transparent; color: var(--primary-color); border: 2px solid var(--primary-color); padding: 10px 24px; border-radius: 30px; font-weight: 500; transition: all 0.3s ease; }
        .btn-outline-custom:hover { background-color: var(--primary-color); color: white; }
        .btn-whatsapp { background-color: #25D366; color: white; border-radius: 30px; padding: 10px 24px; font-weight: 500; transition: all 0.3s ease; }
        .btn-whatsapp:hover { background-color: #1ebe5d; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3); }
        
        /* Navbar */
        .navbar-custom { background-color: var(--primary-color) !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 15px 0; transition: all 0.3s ease; }
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-brand i,
        .navbar-custom .navbar-brand span { color: #fff !important; }
        .navbar-custom .nav-link { font-weight: 500; color: rgba(255,255,255,0.9) !important; position: relative; margin: 0 10px; transition: color 0.3s; }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active { color: #fff !important; }
        .navbar-custom .nav-link::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 2px; background-color: #fff; transition: width 0.3s; }
        .navbar-custom .nav-link:hover::after,
        .navbar-custom .nav-link.active::after { width: 100%; }
        .navbar-custom .navbar-toggler { filter: invert(1); }
        
        /* Footer */
        .footer { background-color: #1a1a1a; color: #e0e0e0; padding: 60px 0 20px; }
        .footer h5 { color: #fff; font-weight: 600; margin-bottom: 20px; position: relative; padding-bottom: 10px; }
        .footer h5::after { content: ''; position: absolute; bottom: 0; left: 0; width: 30px; height: 2px; background-color: var(--primary-color); }
        .footer p { color: #ccc !important; }
        .footer .text-muted { color: #ccc !important; }
        .footer a { color: #f0f0f0; text-decoration: none; transition: color 0.3s; }
        .footer a:hover { color: var(--primary-light); text-decoration: underline; }
        .footer ul li { color: #ccc; }
        .footer ul li i { color: var(--primary-light) !important; }
        .social-link { display: inline-flex; width: 40px; height: 40px; border-radius: 50%; background-color: rgba(255,255,255,0.15); align-items: center; justify-content: center; color: #fff; transition: all 0.3s; margin-right: 10px; }
        .social-link:hover { background-color: var(--primary-color); transform: translateY(-3px); }
        
        /* Utility */
        .section-padding { padding: 80px 0; }
        .section-title { margin-bottom: 50px; position: relative; padding-bottom: 15px; }
        .section-title::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 60px; height: 3px; background-color: var(--primary-color); border-radius: 2px; }
        
        /* Floral Decorations */
        .slider-floral-bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .slider-floral-bg::before, .slider-floral-bg::after { content: '✿'; position: absolute; font-size: 200px; color: rgba(214,51,132,0.12); line-height: 1; }
        .slider-floral-bg::before { top: -30px; left: -30px; transform: rotate(-15deg); }
        .slider-floral-bg::after { bottom: -50px; right: -30px; font-size: 300px; transform: rotate(25deg); color: rgba(214,51,132,0.08); }
        .flower-corner { position: absolute; z-index: 1; pointer-events: none; opacity: 0.35; }
        .flower-tl { top: 20px; left: 20px; width: 120px; height: 120px; background: radial-gradient(circle at 30% 30%, #d63384 0%, transparent 70%); border-radius: 50%; }
        .flower-tl::after { content: '❀'; font-size: 80px; position: absolute; top: 10px; left: 10px; color: #d63384; opacity: 0.5; }
        .flower-br { bottom: 20px; right: 20px; width: 180px; height: 180px; background: radial-gradient(circle at 70% 70%, #d63384 0%, transparent 70%); border-radius: 50%; }
        .flower-br::after { content: '✿'; font-size: 120px; position: absolute; bottom: 10px; right: 10px; color: #d63384; opacity: 0.4; }
        /* additional floating flowers */
        .carousel-item .container { position: relative; }
        .carousel-item .container::before { content: '🌸'; position: absolute; top: -40px; right: 60px; font-size: 40px; opacity: 0.25; transform: rotate(10deg); }
        .carousel-item .container::after { content: '🌺'; position: absolute; bottom: -30px; left: 40px; font-size: 35px; opacity: 0.2; transform: rotate(-15deg); }
        
        /* Animations */
        .fade-up { opacity: 0; transform: translateY(30px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .fade-up.visible { opacity: 1; transform: translateY(0); }
        
        /* Floating WhatsApp */
        #floatingWa { position: fixed; bottom: 95px; right: 30px; width: 60px; height: 60px; border-radius: 50%; background-color: #25D366; color: #fff; font-size: 1.8rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 16px rgba(37,211,102,0.4); z-index: 999; text-decoration: none; transition: all 0.3s; animation: pulse-wa 2s infinite; }
        #floatingWa:hover { background-color: #1ebe5d; transform: scale(1.1); box-shadow: 0 8px 24px rgba(37,211,102,0.5); }
        @keyframes pulse-wa { 0% { box-shadow: 0 0 0 0 rgba(37,211,102,0.4); } 70% { box-shadow: 0 0 0 15px rgba(37,211,102,0); } 100% { box-shadow: 0 0 0 0 rgba(37,211,102,0); } }

        /* Search Overlay */
        #searchOverlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 9999; display: none; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
        #searchOverlay.show { display: flex; }
        #searchOverlay .search-box { background: #fff; border-radius: 20px; padding: 20px 30px; width: 90%; max-width: 600px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-30px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
        #searchOverlay .search-box input { border: none; border-bottom: 2px solid var(--primary-color); border-radius: 0; padding: 15px 0; font-size: 1.3rem; outline: none; width: 100%; }
        #searchOverlay .search-box input:focus { box-shadow: none; }
        #searchOverlay .search-box .close-btn { position: absolute; top: 15px; right: 20px; background: none; border: none; font-size: 1.5rem; color: #999; cursor: pointer; }
        #searchOverlay .search-box .close-btn:hover { color: #333; }
        #searchOverlay .search-hint { font-size: 0.85rem; color: #aaa; margin-top: 12px; }

        /* Back to top */
        #backToTop { position: fixed; bottom: 30px; right: 30px; width: 50px; height: 50px; border-radius: 50%; background-color: var(--primary-color); color: white; border: none; font-size: 1.2rem; display: none; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.2); cursor: pointer; z-index: 999; transition: all 0.3s; }
        #backToTop:hover { background-color: var(--primary-dark); transform: translateY(-3px); }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-custom" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 text-white" href="/">
                <i class="fa-solid fa-leaf"></i> <?= get_setting('shop_name', 'Daster Cantik') ?>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link <?= current_url() == base_url('/') ? 'active' : '' ?>" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link <?= url_is('produk') ? 'active' : '' ?>" href="/produk">Produk</a></li>
                    <li class="nav-item"><a class="nav-link <?= url_is('testimoni') ? 'active' : '' ?>" href="/testimoni">Testimoni</a></li>
                    <li class="nav-item"><a class="nav-link <?= url_is('cara-pembelian') ? 'active' : '' ?>" href="/cara-pembelian">Cara Beli</a></li>
                    <li class="nav-item"><a class="nav-link <?= url_is('reseller') ? 'active' : '' ?>" href="/reseller">Reseller</a></li>
                    <li class="nav-item"><a class="nav-link <?= url_is('kontak') ? 'active' : '' ?>" href="/kontak">Kontak</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <button id="searchBtn" class="btn btn-outline-light btn-sm rounded-pill px-3" title="Cari produk"><i class="fa-solid fa-search"></i></button>
                    <a href="/admin/login" class="btn btn-outline-light btn-sm rounded-pill px-3"><i class="fa-solid fa-lock me-1"></i> Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main style="padding-top: 70px;">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer id="kontak" class="footer">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <a href="/" class="text-white text-decoration-none d-inline-block mb-3 fs-3 fw-bold">
                        <i class="fa-solid fa-leaf text-primary-custom"></i> <?= get_setting('shop_name', 'Daster Cantik') ?>
                    </a>
                    <p class="text-muted pe-4"><?= get_setting('shop_description', 'Penyedia daster premium dengan desain modern yang mengutamakan kenyamanan dan gaya untuk keseharian Anda di rumah.') ?></p>
                    <div class="mt-4">
                        <a href="<?= get_setting('facebook', '#') ?>" class="social-link"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="<?= get_setting('instagram', '#') ?>" class="social-link"><i class="fa-brands fa-instagram"></i></a>
                        <a href="<?= get_setting('tiktok', '#') ?>" class="social-link"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h5>Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/">Beranda</a></li>
                        <li class="mb-2"><a href="/produk">Produk</a></li>
                        <li class="mb-2"><a href="/testimoni">Testimoni</a></li>
                        <li class="mb-2"><a href="/cara-pembelian">Cara Beli</a></li>
                        <li class="mb-2"><a href="/reseller">Reseller</a></li>
                        <li class="mb-2"><a href="/kontak">Kontak</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5>Hubungi Kami</h5>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-3"><i class="fa-solid fa-location-dot me-2 text-primary-custom"></i> <?= get_setting('address', 'Jl. Mawar Merah No. 12, Jakarta') ?></li>
                        <li class="mb-3"><i class="fa-brands fa-whatsapp me-2 text-primary-custom"></i> <?= get_setting('whatsapp_display', '0812-3456-7890') ?></li>
                        <li class="mb-3"><i class="fa-solid fa-envelope me-2 text-primary-custom"></i> <?= get_setting('email', 'hello@dastercantik.com') ?></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5>Pemesanan</h5>
                    <p class="text-muted">Siap untuk tampil cantik dan nyaman di rumah?</p>
                    <a href="https://wa.me/<?= get_setting('whatsapp', '6281234567890') ?>" target="_blank" class="btn btn-whatsapp mt-2">
                        <i class="fa-brands fa-whatsapp me-1"></i> Hubungi WhatsApp
                    </a>
                </div>
            </div>
            
            <div class="border-top border-secondary pt-3 mt-4 text-center text-muted small">
                <p class="mb-0">&copy; <span id="year"></span> <?= get_setting('shop_name', 'Daster Cantik') ?>. All rights reserved.</p>
                <p class="mb-0 mt-1"><i class="fa-solid fa-eye me-1"></i> Pengunjung: <?= $visitor_count ?? 0 ?></p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/<?= get_setting('whatsapp', '6281234567890') ?>" target="_blank" id="floatingWa" title="Chat Admin">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <!-- Search Overlay -->
    <div id="searchOverlay">
        <div class="search-box position-relative text-center">
            <button class="close-btn" id="searchClose"><i class="fa-solid fa-xmark"></i></button>
            <div class="py-3">
                <i class="fa-solid fa-search text-primary-custom fs-3 mb-3"></i>
                <input type="text" id="searchOverlayInput" placeholder="Cari produk..." autocomplete="off">
                <p class="search-hint">Tekan Enter untuk mencari &bull; ESC untuk tutup</p>
            </div>
        </div>
    </div>

    <!-- Back to Top -->
    <button id="backToTop" title="Kembali ke atas"><i class="fa-solid fa-arrow-up"></i></button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set Year
            document.getElementById('year').textContent = new Date().getFullYear();
            
            // Back to top button
            const backToTopBtn = document.getElementById('backToTop');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    backToTopBtn.style.display = 'flex';
                } else {
                    backToTopBtn.style.display = 'none';
                }
            });
            
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // Intersection Observer for animations
            const observerOptions = { root: null, rootMargin: '0px', threshold: 0.1 };
            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
            
            // Format Rupiah function
            const priceElements = document.querySelectorAll('.format-rupiah');
            priceElements.forEach(el => {
                const value = parseInt(el.textContent.replace(/[^0-9]/g, ''));
                if(!isNaN(value)) {
                    el.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                }
            });

            // Search Overlay
            const searchBtn = document.getElementById('searchBtn');
            const searchOverlay = document.getElementById('searchOverlay');
            const searchOverlayInput = document.getElementById('searchOverlayInput');
            const searchClose = document.getElementById('searchClose');

            function openSearch() {
                searchOverlay.classList.add('show');
                setTimeout(() => searchOverlayInput?.focus(), 100);
            }

            function closeSearch() {
                searchOverlay.classList.remove('show');
                searchOverlayInput.value = '';
            }

            searchBtn?.addEventListener('click', openSearch);
            searchClose?.addEventListener('click', closeSearch);

            searchOverlay?.addEventListener('click', function(e) {
                if (e.target === this) closeSearch();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeSearch();
                if (e.key === '/' && !['INPUT', 'TEXTAREA'].includes(e.target.tagName)) {
                    e.preventDefault();
                    openSearch();
                }
            });

            searchOverlayInput?.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    const q = this.value.trim();
                    if (q) window.location.href = '/produk?q=' + encodeURIComponent(q);
                }
            });
        });
    </script>
</body>
</html>
