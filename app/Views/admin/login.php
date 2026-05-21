<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - <?= $shop_name ?? 'Daster Cantik' ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #fce4ec; /* Soft Pink Background */
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
        }
        .card { 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(214,51,132,0.15); 
        }
        .btn-primary { 
            background-color: #d63384; 
            border-color: #d63384; 
            padding: 10px;
            font-weight: 600;
        }
        .btn-primary:hover { 
            background-color: #b82d72; 
            border-color: #a01d6b; 
        }
        .logo-icon {
            color: #d63384;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card p-4">
                    <div class="text-center mb-4">
                        <h3 class="mb-0"><i class="fa-solid fa-leaf logo-icon"></i> <?= $shop_name ?? 'Daster Cantik' ?></h3>
                        <p class="text-muted">Admin Panel Login</p>
                    </div>
                    
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger py-2 text-center"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>
                    
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success py-2 text-center"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>
                    
                    <form action="/admin/loginProcess" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" required value="<?= old('email') ?>" placeholder="admin@dastercantik.com">
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="••••••••">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Masuk Dashboard</button>
                    </form>
                    <div class="text-center mt-4">
                        <a href="/" class="text-decoration-none text-muted small">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Website
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
