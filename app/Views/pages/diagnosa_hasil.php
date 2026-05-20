<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
                <a href="/" class="btn btn-outline-secondary rounded-pill">
                    <i class="bi bi-house-door me-2"></i>Beranda
                </a>
                <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    <i class="bi bi-printer me-2"></i>Cetak Laporan
                </button>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-5">
                
                <div class="card-header bg-white border-bottom p-4">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-center text-md-start">
                            <img src="<?= base_url('/assets/images/logo_eis.png') ?>" alt="SIPAGI" height="50" class="mb-2">
                            <h5 class="fw-bold mb-0 text-primary">Sistem Pakar Diagnosa Gigi</h5>
                            <small class="text-muted">Hasil Analisis Berbasis Certainty Factor</small>
                        </div>
                        <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                            <div class="bg-light p-2 rounded-3 d-inline-block">
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">ID Konsultasi</small>
                                <span class="fw-bold text-dark">#<?= $datapasien->kd_pasien ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    <div class="row mb-5 pb-4 border-bottom">
                        <div class="col-sm-4 mb-3 mb-sm-0">
                            <label class="small text-muted text-uppercase fw-bold">Nama Pasien</label>
                            <p class="h5 fw-bold mb-0"><?= $datapasien->nama_pasien ?></p>
                        </div>
                        <div class="col-sm-4 mb-3 mb-sm-0">
                            <label class="small text-muted text-uppercase fw-bold">Usia</label>
                            <p class="h5 fw-bold mb-0"><?= $datapasien->usia ?> Tahun</p>
                        </div>
                        <div class="col-sm-4">
                            <label class="small text-muted text-uppercase fw-bold">Kontak</label>
                            <p class="h5 fw-bold mb-0"><?= $datapasien->telp ?: '-' ?></p>
                        </div>
                    </div>

                    <?php if (!$datahasil) : ?>
                        <div class="alert alert-warning border-0 p-4 text-center rounded-4">
                            <i class="bi bi-exclamation-triangle fs-1 d-block mb-3"></i>
                            <h4 class="fw-bold">Hasil Tidak Ditemukan</h4>
                            <p class="mb-0 text-muted">Sistem tidak menemukan penyakit yang cocok dengan gejala yang Anda masukkan. Silahkan lakukan konsultasi ulang atau hubungi Dokter Gigi.</p>
                        </div>
                    <?php else : ?>
                        
                        <div class="text-center mb-5">
                            <h6 class="text-uppercase fw-bold text-muted mb-3">Hasil Diagnosa Utama</h6>
                            <?php 
                                $topResult = $datahasil[0]; 
                                $percentage = round($topResult['nilai_akurasi'] * 100, 2);
                            ?>
                            <h1 class="display-4 fw-bold text-primary mb-2"><?= $topResult['nama_penyakit'] ?></h1>
                            <div class="d-flex justify-content-center align-items-center">
                                <div class="progress w-50 me-3" style="height: 10px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= $percentage ?>%"></div>
                                </div>
                                <span class="h4 fw-bold text-success mb-0"><?= $percentage ?>%</span>
                            </div>
                            <small class="text-muted">Tingkat Keyakinan (Certainty Factor)</small>
                        </div>

                        <?php if (count($datahasil) > 1): ?>
                        <div class="mb-5">
                            <h6 class="fw-bold text-muted border-bottom pb-2 mb-3">Diagnosa Banding (Kemungkinan Lain)</h6>
                            <?php for($i=1; $i < count($datahasil); $i++): ?>
                                <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-2">
                                    <span class="fw-bold text-dark"><?= $datahasil[$i]['nama_penyakit'] ?></span>
                                    <span class="badge bg-secondary"><?= round($datahasil[$i]['nilai_akurasi'] * 100, 2) ?>%</span>
                                </div>
                            <?php endfor; ?>
                        </div>
                        <?php endif; ?>

                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <div class="p-4 bg-primary bg-opacity-10 rounded-4 h-100">
                                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle me-2"></i>Keterangan Penyakit</h6>
                                    <p class="mb-0 text-dark" style="line-height: 1.6;"><?= $dataketerangan[0]['keterangan'] ?></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 bg-success bg-opacity-10 rounded-4 h-100 border border-success border-opacity-25">
                                    <h6 class="fw-bold text-success mb-3"><i class="bi bi-check2-circle me-2"></i>Saran Tindakan</h6>
                                    <p class="mb-0 text-dark" style="line-height: 1.6;"><?= $dataketerangan[0]['saran'] ?></p>
                                </div>
                            </div>
                        </div>

                    <?php endif; ?>

                    <div class="mt-5 pt-4 border-top">
                        <h6 class="fw-bold mb-4">Data Gejala yang Dilaporkan:</h6>
                        <div class="row g-2">
                            <?php foreach ($user_input as $i) : ?>
                                <?php if($i['nilai'] > 0): ?> <div class="col-md-6">
                                    <div class="d-flex align-items-center p-2 border rounded-3 bg-white h-100">
                                        <i class="bi bi-check-square-fill text-primary me-2"></i>
                                        <span class="small"><?= $i['nama_gejala'] ?> 
                                            <b class="text-primary ms-1">
                                                (<?php 
                                                    if ($i['nilai'] == 0.2) echo "Kurang Yakin";
                                                    elseif ($i['nilai'] == 0.4) echo "Sedikit Yakin";
                                                    elseif ($i['nilai'] == 0.6) echo "Cukup Yakin";
                                                    elseif ($i['nilai'] == 0.8) echo "Yakin";
                                                    elseif ($i['nilai'] == 1) echo "Sangat Yakin";
                                                ?>)
                                            </b>
                                        </span>
                                    </div>
                                </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-light p-4 text-center text-muted border-0">
                    <p class="small mb-0">Laporan ini dibuat secara otomatis oleh SIPAGI Expert System pada <?= date('d M Y - H:i') ?> WIB.</p>
                    <p class="x-small mb-0 mt-1">Disclaimer: Hasil ini adalah diagnosa awal berbasis kecerdasan buatan. Segera hubungi tenaga medis profesional.</p>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    @media print {
        body { background: white !important; }
        .container { width: 100% !important; max-width: 100% !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        .navbar, .d-print-none, footer { display: none !important; }
        .card-body { padding: 0 !important; }
    }
    .x-small { font-size: 0.75rem; }
</style>
<?= $this->endSection() ?>