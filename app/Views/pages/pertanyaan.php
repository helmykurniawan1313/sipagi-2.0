<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="text-center mb-5">
                <div class="d-inline-block bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-bold mb-3">
                    Analisis Gejala Selesai Secara Bertahap
                </div>
                <h2 class="fw-bold">Konsultasi Pakar</h2>
                <p class="text-muted">ID Pasien: #<?= $temp_id ?></p>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="text-center mb-5">
                        <span class="badge bg-light text-primary mb-3 border px-3 py-2 fs-6"><?= $gejala['kd_gejala'] ?></span>
                        <h3 class="fw-bold" style="line-height: 1.5;">
                            Apakah Anda mengalami <span class="text-primary">"<?= $gejala['nama_gejala'] ?>"</span>?
                        </h3>
                        <p class="text-muted">Pilih tingkat keyakinan yang paling sesuai dengan kondisi Anda saat ini.</p>
                    </div>

                    <form action="<?= base_url('konsultasi/nextPertanyaan/' . $gejala['kd_gejala']) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="list-group gap-2 border-0">
                            <label class="list-group-item list-group-item-action border rounded-3 p-3 d-flex align-items-center">
                                <input class="form-check-input me-3" type="radio" name="jawaban" value="1" required>
                                <div>
                                    <span class="fw-bold d-block">Sangat Yakin</span>
                                    <small class="text-muted">Gejala ini sangat terasa dan jelas.</small>
                                </div>
                            </label>

                            <label class="list-group-item list-group-item-action border rounded-3 p-3 d-flex align-items-center">
                                <input class="form-check-input me-3" type="radio" name="jawaban" value="0.8">
                                <div>
                                    <span class="fw-bold d-block">Yakin</span>
                                    <small class="text-muted">Gejala terasa cukup jelas.</small>
                                </div>
                            </label>

                            <label class="list-group-item list-group-item-action border rounded-3 p-3 d-flex align-items-center">
                                <input class="form-check-input me-3" type="radio" name="jawaban" value="0.6">
                                <div>
                                    <span class="fw-bold d-block">Cukup Yakin</span>
                                    <small class="text-muted">Gejala terasa namun tidak terlalu kuat.</small>
                                </div>
                            </label>

                            <label class="list-group-item list-group-item-action border rounded-3 p-3 d-flex align-items-center">
                                <input class="form-check-input me-3" type="radio" name="jawaban" value="0.4">
                                <div>
                                    <span class="fw-bold d-block">Sedikit Yakin</span>
                                    <small class="text-muted">Gejala sesekali muncul.</small>
                                </div>
                            </label>

                            <label class="list-group-item list-group-item-action border rounded-3 p-3 d-flex align-items-center">
                                <input class="form-check-input me-3" type="radio" name="jawaban" value="0.2">
                                <div>
                                    <span class="fw-bold d-block">Kurang Yakin</span>
                                    <small class="text-muted">Mungkin terasa, tapi tidak yakin.</small>
                                </div>
                            </label>

                            <label class="list-group-item list-group-item-action border rounded-3 p-3 d-flex align-items-center bg-light">
                                <input class="form-check-input me-3" type="radio" name="jawaban" value="0" checked>
                                <div>
                                    <span class="fw-bold d-block">Tidak</span>
                                    <small class="text-muted">Sama sekali tidak merasakan gejala ini.</small>
                                </div>
                            </label>
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-primary btn-lg py-3 rounded-pill shadow">
                                Selanjutnya <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-4 text-center">
                <p class="text-muted small">
                    <i class="bi bi-calculator me-1"></i> 
                    Perhitungan didasarkan pada skala <b>Certainty Factor</b> (0.0 - 1.0).
                </p>
            </div>

        </div>
    </div>
</div>

<style>
    /* Styling for the radio selection effect */
    .list-group-item-action {
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .list-group-item-action:hover {
        background-color: #f8fbff;
        border-color: #0ea5e9 !important;
    }
    input[type="radio"]:checked + div {
        color: #0d6efd;
    }
    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
</style>
<?= $this->endSection() ?>