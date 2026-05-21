<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row g-4 mb-4">
    <!-- Total Products -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fs-6">Total Produk</p>
                        <h3 class="mb-0 fw-bold text-dark"><?= $total_products ?></h3>
                    </div>
                    <div class="bg-primary-custom text-white rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-box-open fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Categories -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fs-6">Kategori</p>
                        <h3 class="mb-0 fw-bold text-dark"><?= $total_categories ?></h3>
                    </div>
                    <div class="bg-primary-custom text-white rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; opacity: 0.9;">
                        <i class="fa-solid fa-tags fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Orders (Dummy) -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fs-6">Total Pesanan</p>
                        <h3 class="mb-0 fw-bold text-dark"><?= $total_orders ?></h3>
                    </div>
                    <div class="bg-warning text-white rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-cart-shopping fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Revenue (Dummy) -->
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fs-6">Pendapatan Bulan Ini</p>
                        <h4 class="mb-0 fw-bold text-success">Rp <?= number_format($monthly_revenue, 0, ',', '.') ?></h4>
                    </div>
                    <div class="bg-success text-white rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-money-bill-wave fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3">Selamat Datang di Panel Admin</h5>
                <p class="card-text text-muted">
                    Melalui panel admin ini Anda dapat mengelola katalog produk Daster Cantik.
                    Pilih menu di sidebar sebelah kiri untuk mulai menambahkan kategori dan produk.
                </p>
                <div class="mt-4">
                    <a href="/admin/products/create" class="btn btn-primary me-2"><i class="fa-solid fa-plus me-1"></i> Tambah Produk Baru</a>
                    <a href="/admin/categories" class="btn btn-outline-primary"><i class="fa-solid fa-list me-1"></i> Kelola Kategori</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
