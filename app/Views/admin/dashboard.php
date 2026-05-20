<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h3 class="fw-bold mb-0">Overview Dashboard</h3>
            <p class="text-muted">Pantau data statistik diagnosa sistem pakar Anda.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                <i class="bi bi-calendar-event me-2"></i><?= date('d F Y') ?>
            </span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm h-100 p-2">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3">
                            <i class="bi bi-shield-plus fs-3"></i>
                        </div>
                        <h6 class="text-muted fw-bold text-uppercase mb-0 small">Total Penyakit</h6>
                    </div>
                    <h2 class="fw-bold mb-0"><?= number_format($count_penyakit); ?></h2>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm h-100 p-2">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-info bg-opacity-10 text-info p-3 rounded-3 me-3">
                            <i class="bi bi-activity fs-3"></i>
                        </div>
                        <h6 class="text-muted fw-bold text-uppercase mb-0 small">Total Gejala</h6>
                    </div>
                    <h2 class="fw-bold mb-0"><?= number_format($count_gejala); ?></h2>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm h-100 p-2">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3 me-3">
                            <i class="bi bi-diagram-3 fs-3"></i>
                        </div>
                        <h6 class="text-muted fw-bold text-uppercase mb-0 small">Rule Base</h6>
                    </div>
                    <h2 class="fw-bold mb-0"><?= number_format($count_rulebase); ?></h2>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm h-100 p-2">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-3 me-3">
                            <i class="bi bi-people fs-3"></i>
                        </div>
                        <h6 class="text-muted fw-bold text-uppercase mb-0 small">Total Pasien</h6>
                    </div>
                    <h2 class="fw-bold mb-0"><?= number_format($count_user); ?></h2>
                </div>
            </div>
        </div>
    </div>
<div class="row mt-4">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm p-4 h-100 bg-white">
            <div class="row align-items-center">
                <div class="col-sm-8">
                    <h4 class="fw-bold text-dark">Selamat Datang, <?= session()->get('username'); ?>!</h4>
                    <p class="text-muted mb-4">Sistem SIPAGI saat ini berjalan optimal. Anda memiliki beberapa tugas yang bisa diselesaikan hari ini.</p>
                    <div class="d-flex gap-2">
                        <a href="<?= base_url('/AdminHasil/hasil') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">Lihat Laporan</a>
                        <a href="<?= base_url('/AdminRulebase/rulebase') ?>" class="btn btn-outline-primary rounded-pill px-4">Update Aturan</a>
                    </div>
                </div>
                <div class="col-sm-4 d-none d-sm-block text-center">
                    <i class="bi bi-shield-check text-primary opacity-25" style="font-size: 6rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Status Sistem</h6>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent border-light">
                        <small class="text-muted">Basis Pengetahuan</small>
                        <span class="badge bg-success rounded-pill">Aktif</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent border-light">
                        <small class="text-muted">Inference Engine</small>
                        <span class="text-dark fw-bold small">Forward Chaining</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent border-0">
                        <small class="text-muted">Database Server</small>
                        <span class="text-success small fw-bold"><i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> Connected</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
</div>
<?= $this->endSection(); ?>