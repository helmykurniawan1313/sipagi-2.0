<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .navbar { background: white; border-bottom: 1px solid #e2e8f0; }
        .hero-gradient { background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); color: white; border-radius: 24px; }
        .card { border: none; border-radius: 16px; transition: transform 0.2s; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .card:hover { transform: translateY(-5px); }
        .btn-primary { border-radius: 12px; padding: 12px 24px; font-weight: 600; background: #2563eb; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg py-3 sticky-top bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="<?= base_url(); ?>">
            <i class="bi bi-capsule-pill me-2"></i>SIPAGI
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                
               <li class="nav-item">
    <a class="nav-link" href="<?= ($page ?? '') == 'home' ? '#home' : base_url('#home') ?>">Home</a>
</li>
<li class="nav-item">
    <a class="nav-link" href="<?= ($page ?? '') == 'home' ? '#tentang' : base_url('#tentang') ?>">Tentang</a>
</li>
<li class="nav-item ms-lg-3">
    <?php if(($page ?? '') == 'home'): ?>
        <a class="btn btn-primary px-4 shadow-sm rounded-pill" href="<?= base_url('konsultasi') ?>">Mulai Diagnosa</a>
    <?php else: ?>
        <a class="btn btn-outline-secondary px-4 rounded-pill" href="<?= base_url('/') ?>">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    <?php endif; ?>
</li>
                <li class="nav-item ms-lg-3">
    <a class="btn btn-outline-primary px-4 rounded-pill" href="<?= base_url('login'); ?>">Admin Login</a>
</li>
                
            </ul>
        </div>
    </div>
</nav>

<main>
    <?= $this->renderSection('content') ?>
</main>

<footer class="py-5 text-center text-muted border-top mt-5">
    <div class="container">
        <p>&copy; 2026 SIPAGI - Expert System Penyakit Gigi.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>