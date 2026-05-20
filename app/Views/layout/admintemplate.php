<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> | SIPAGI Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .sidebar { min-width: 260px; max-width: 260px; min-height: 100vh; background: #ffffff; border-right: 1px solid #e9ecef; transition: all 0.3s; }
        .sidebar .nav-link { color: #6c757d; font-weight: 500; padding: 0.8rem 1.5rem; border-radius: 8px; margin: 0.2rem 1rem; transition: 0.2s; }
        .sidebar .nav-link:hover { background: #f0f7ff; color: #0d6efd; }
        .sidebar .nav-link.active { background: #0d6efd; color: #fff; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2); }
        .sidebar .nav-link i { margin-right: 10px; font-size: 1.1rem; }
        .content-area { flex-grow: 1; overflow-x: hidden; }
        .top-navbar { background: #ffffff; border-bottom: 1px solid #e9ecef; padding: 0.75rem 1.5rem; }
        .card { border: none; border-radius: 12px; transition: transform 0.2s; }
        .card-stats { border-left: 4px solid #0d6efd; }
    </style>
</head>
<body>

<div class="d-flex">
    <aside class="sidebar d-none d-lg-block">
        <div class="p-4 text-center">
            <a href="<?= base_url('/admin/dashboard') ?>" class="text-decoration-none">
                <img src="<?= base_url('/assets/images/logo_eis.png') ?>" alt="SIPAGI" height="45">
                <h5 class="mt-2 fw-bold text-dark mb-0">SIPAGI Admin</h5>
            </a>
        </div>
        
        <nav class="nav flex-column mt-3">
    <a class="nav-link <?= (url_is('admin/dashboard*')) ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <hr class="mx-4 my-2 opacity-25">
    <a class="nav-link" href="<?= base_url('AdminPenyakit/penyakit') ?>">
        <i class="bi bi-shield-plus"></i> Data Penyakit
    </a>
    <a class="nav-link" href="<?= base_url('AdminGejala/gejala') ?>">
        <i class="bi bi-activity"></i> Data Gejala
    </a>
    <a class="nav-link" href="<?= base_url('AdminRulebase/rulebase') ?>">
        <i class="bi bi-diagram-3"></i> Rule Base
    </a>
    <a class="nav-link" href="<?= base_url('AdminHasil/hasil') ?>">
        <i class="bi bi-file-earmark-medical"></i> Hasil Diagnosis
    </a>
</nav>

        <div class="p-4 mt-auto">
            <div class="bg-light p-3 rounded-3 text-center">
                <small class="text-muted d-block mb-2">Login sebagai:</small>
                <p class="fw-bold mb-0"><?= session()->get('username'); ?></p>
            </div>
        </div>
    </aside>

    <main class="content-area">
        <header class="top-navbar d-flex justify-content-between align-items-center sticky-top">
            <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="bi bi-list"></i>
            </button>
            <div class="ms-auto d-flex align-items-center">
                <a href="<?= base_url('/') ?>" class="btn btn-link text-decoration-none text-muted me-3" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Web
                </a>
                <a href="<?= base_url('/login/logout') ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-power me-1"></i> Logout
                </a>
            </div>
        </header>

        <div class="p-4">
            <?= $this->renderSection('content'); ?>
        </div>
        
        <footer class="p-4 text-center text-muted border-top bg-white mt-5">
            <small>&copy; 2026 Sipagi System - Kurniawan H</small>
        </footer>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>