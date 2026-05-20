<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h3 class="fw-bold mb-0">Riwayat Diagnosa Pasien</h3>
            <p class="text-muted small mb-0">Kelola dan tinjau hasil konsultasi yang telah dilakukan pengguna.</p>
        </div>
    </div>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('pesan'); ?>
        </div>
    <?php endif; ?>

    <div class="accordion border-0 shadow-sm rounded-4 overflow-hidden" id="accordionHasil">
        <?php if (empty($hasil_pasien)) : ?>
            <div class="bg-white p-5 text-center">
                <i class="bi bi-folder2-open display-1 text-muted opacity-25"></i>
                <p class="mt-3 text-muted">Belum ada riwayat konsultasi tersimpan.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($hasil_pasien as $index => $hp) : ?>
            <div class="accordion-item border-0 border-bottom">
                <div class="accordion-header bg-white">
                    <div class="d-flex align-items-center p-3 w-100">
                        <div class="me-auto d-flex align-items-center">
                            <div class="bg-light p-2 rounded-3 me-3 text-center" style="min-width: 60px;">
                                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.6rem;">ID</small>
                                <span class="fw-bold">#<?= $hp['kd_pasien'] ?></span>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?= $hp['nama_pasien'] ?></h6>
                                <small class="text-muted"><i class="bi bi-telephone me-1"></i><?= $hp['telp'] ?: 'No Phone' ?></small>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $hp['kd_pasien'] ?>">
                                <i class="bi bi-eye me-1"></i> Detail
                            </button>
                            <a href="<?= base_url('Konsultasi/tampil_hasil/' . $hp['kd_pasien']) ?>" target="_blank" class="btn btn-sm btn-light rounded-pill border">
                                <i class="bi bi-printer"></i>
                            </a>
                            <a href="<?= base_url('AdminHasil/delete/' . $hp['kd_pasien']) ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus seluruh data konsultasi pasien ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div id="collapse<?= $hp['kd_pasien'] ?>" class="accordion-collapse collapse" data-bs-parent="#accordionHasil">
                    <div class="accordion-body bg-light bg-opacity-50 p-4">
                        <h6 class="fw-bold small text-uppercase text-primary mb-3">Analisis Kerusakan/Penyakit:</h6>
                        
                        <div class="row g-3">
                            <?php 
                                // Filter specific results for this patient
                                $patient_results = array_filter($all_results, function($r) use ($hp) {
                                    return $r['kd_pasien'] == $hp['kd_pasien'];
                                });
                            ?>
                            <?php foreach ($patient_results as $res) : ?>
                                <div class="col-md-6">
                                    <div class="bg-white p-3 rounded-3 shadow-sm border-start border-primary border-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold text-dark small text-uppercase"><?= $res['nama_penyakit'] ?></span>
                                            <span class="badge bg-primary rounded-pill"><?= round($res['nilai_akurasi'] * 100, 2) ?>%</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
     
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
                               </div> <div class="mt-4 d-flex justify-content-center">
        <?= $pager->links('hasil', 'bootstrap_pagination') ?>
    </div>
</div>

<style>
    /* Styling to make CI4 pagination look like Bootstrap 5 */
    .pagination {
        display: flex;
        padding-left: 0;
        list-style: none;
        gap: 5px;
    }
    .pagination li a {
        padding: 8px 16px;
        text-decoration: none;
        color: #0d6efd;
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 50px; /* Modern rounded style */
        transition: 0.2s;
    }
    .pagination li.active a {
        background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd;
    }
    .pagination li a:hover:not(.active) {
        background-color: #f8f9fa;
    }
</style>
    </div>
</div>

<style>
    .accordion-item:last-child { border-bottom: none !important; }
    .accordion-button:after { display: none; }
</style>
<?= $this->endSection(); ?>