<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<section class="section-padding">
    <div class="container">
        <div class="text-center section-title fade-up">
            <h2 class="fw-bold">Apa Kata Mereka?</h2>
            <p class="text-muted">Ribuan pelanggan telah membuktikan kenyamanan Daster Cantik.</p>
        </div>
        
        <div class="row g-4 mt-2">
            <?php if(empty($testimonials)): ?>
                <div class="col-12 text-center text-muted fade-up"><p>Belum ada testimoni.</p></div>
            <?php else: ?>
                <?php $delay = 0.1; foreach($testimonials as $t): ?>
                <div class="col-md-4 fade-up" style="transition-delay: <?= $delay ?>s;">
                    <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 16px;">
                        <div class="text-warning mb-3">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <?= $i <= $t['rating'] ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>' ?>
                            <?php endfor; ?>
                        </div>
                        <p class="fst-italic text-muted flex-grow-1">"<?= htmlspecialchars($t['content']) ?>"</p>
                        <div class="d-flex align-items-center mt-3">
                            <?php if(!empty($t['image'])): ?>
                                <img src="/uploads/testimonials/<?= $t['image'] ?>" class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-primary-custom text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;"><?= strtoupper(substr($t['name'], 0, 1)) ?></div>
                            <?php endif; ?>
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold"><?= htmlspecialchars($t['name']) ?></h6>
                                <?php if($t['role']): ?><small class="text-muted"><?= htmlspecialchars($t['role']) ?></small><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $delay += 0.2; endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
