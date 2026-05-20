<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            
            <div class="d-flex align-items-center mb-4">
                <!-- Sudah Benar: Tombol kembali menggunakan base_url yang valid -->
                <a href="<?= base_url('AdminRulebase/rulebase') ?>" class="btn btn-outline-primary rounded-circle p-2 lh-1 me-3 shadow-sm">
                    <i class="bi bi-arrow-left fs-5"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0">Ubah Bobot Gejala</h3>
                    <p class="text-muted small mb-0">Penyakit: <span class="badge bg-primary px-2 py-1"><?= $penyakit['kd_penyakit'] ?> - <?= $penyakit['nama_penyakit'] ?></span></p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <!-- Sudah Benar: Action form sudah menggunakan base_url yang tepat -->
                <form action="<?= base_url('AdminRulebase/update') ?>" method="post">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="kd_penyakit" value="<?= $penyakit['kd_penyakit'] ?>">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Kode Gejala</th>
                                    <th>Deskripsi Gejala</th>
                                    <th class="pe-4" width="200">Nilai CF (0.0 - 1.0)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allGejala as $ge) : ?>
                                    <?php 
                                        $val = "0";
                                        foreach($rulebase as $rb) {
                                            if($rb['kd_gejala'] == $ge['kd_gejala']) {
                                                $val = $rb['nilai_cf'];
                                                break;
                                            }
                                        }
                                    ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-primary"><?= $ge['kd_gejala'] ?></td>
                                        <td><?= $ge['nama_gejala'] ?></td>
                                        <td class="pe-4">
                                            <input type="hidden" name="kd_gejala[]" value="<?= $ge['kd_gejala'] ?>">
                                            <!-- Perbaikan: Merapikan baris input number yang berantakan -->
                                            <input type="number" name="nilai_cf[]" class="form-control form-control-sm text-center fw-bold" step="any" min="0" max="1" value="<?= $val ?>">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer bg-white p-4 border-top d-flex justify-content-end gap-2">
                        <!-- Sudah Benar: Tombol batal menggunakan base_url dinamis -->
                        <a href="<?= base_url('AdminRulebase/rulebase') ?>" class="btn btn-light rounded-pill px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>