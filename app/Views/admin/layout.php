<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel' ?> - <?= get_setting('shop_name', 'Daster Cantik') ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background-color: #212529; } /* Dark sidebar */
        .sidebar .nav-link { color: #adb5bd; padding: 12px 20px; border-radius: 5px; margin-bottom: 5px; transition: all 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background-color: #d63384; } /* Pink accent */
        .topbar { background-color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,.05); border-bottom: 1px solid #eee; }
        .btn-primary { background-color: #d63384; border-color: #d63384; }
        .btn-primary:hover { background-color: #b82d72; border-color: #a01d6b; }
        .btn-outline-primary { color: #d63384; border-color: #d63384; }
        .btn-outline-primary:hover { background-color: #d63384; color: #fff; border-color: #d63384; }
        .text-primary-custom { color: #d63384 !important; }
        .bg-primary-custom { background-color: #d63384 !important; }
        .card { border-radius: 10px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="bg-light">
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3" style="width: 260px;">
            <div class="text-center mb-4 mt-2">
                <h4 class="text-white"><i class="fa-solid fa-leaf" style="color: #d63384;"></i> <?= get_setting('shop_name', 'Daster Cantik') ?></h4>
                <small class="text-muted">Admin Panel</small>
            </div>
            <hr class="text-secondary">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('admin') || url_is('admin/dashboard')) ? 'active' : '' ?>" href="/admin/dashboard">
                        <i class="fa-solid fa-gauge me-2 w-20"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('admin/categories*') ? 'active' : '' ?>" href="/admin/categories">
                        <i class="fa-solid fa-tags me-2 w-20"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('admin/products*') ? 'active' : '' ?>" href="/admin/products">
                        <i class="fa-solid fa-box-open me-2 w-20"></i> Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('admin/sliders*') ? 'active' : '' ?>" href="/admin/sliders">
                        <i class="fa-solid fa-images me-2 w-20"></i> Slider
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('admin/testimonials*') ? 'active' : '' ?>" href="/admin/testimonials">
                        <i class="fa-solid fa-star me-2 w-20"></i> Testimoni
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('admin/settings*') ? 'active' : '' ?>" href="/admin/settings">
                        <i class="fa-solid fa-gear me-2 w-20"></i> Pengaturan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('admin/profile') ? 'active' : '' ?>" href="/admin/profile">
                        <i class="fa-solid fa-user me-2 w-20"></i> Profil
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-warning" href="/admin/logout" onclick="return confirm('Yakin ingin logout?')">
                        <i class="fa-solid fa-right-from-bracket me-2 w-20"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1" style="width: calc(100% - 260px); height: 100vh; overflow-y: auto;">
            <!-- Topbar -->
            <div class="topbar px-4 py-3 d-flex justify-content-between align-items-center sticky-top">
                <h5 class="m-0 text-dark fw-bold"><?= $title ?? 'Dashboard' ?></h5>
                <div class="d-flex align-items-center">
                    <span class="me-2 text-muted small"><?= session()->get('email') ?></span>
                    <i class="fa-solid fa-circle-user fs-3 text-secondary"></i>
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-4">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
                        <i class="fa-solid fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
            
            <!-- Footer -->
            <footer class="mt-auto py-3 bg-white text-center text-muted small border-top">
                &copy; <?= date('Y') ?> <?= get_setting('shop_name', 'Daster Cantik') ?>. All rights reserved.
            </footer>
        </div>
    </div>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
