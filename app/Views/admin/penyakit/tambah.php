<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="d-flex align-items-center mb-4">
                <!-- Perbaikan: Mengubah href tombol kembali menggunakan base_url -->
                <a href="<?= base_url('AdminPenyakit/penyakit') ?>" class="btn btn-outline-primary rounded-circle p-2 lh-1 me-3">
                    <i class="bi bi-arrow-left fs-5"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0">Tambah Alternatif Penyakit</h3>
                    <p class="text-muted small mb-0">Masukkan data penyakit baru ke dalam sistem pakar.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                    <!-- Sudah Benar: Action form sudah menggunakan base_url yang tepat -->
                    <form action="<?= base_url('AdminPenyakit/save') ?>" method="post" class="needs-validation" novalidate>
                        <?= csrf_field(); ?>

                        <div class="row g-4">
                            <div class="col-md-4">
                                <label for="kd_penyakit" class="form-label fw-bold small">Kode Penyakit <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted">#</span>
                                    <input type="text" name="kd_penyakit" class="form-control border-start-0 ps-0" id="kd_penyakit" placeholder="P01" required>
                                    <div class="invalid-feedback">Masukkan kode unik (contoh: P01).</div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <label for="nama_penyakit" class="form-label fw-bold small">Nama Penyakit <span class="text-danger">*</span></label>
                                <input type="text" name="nama_penyakit" class="form-control" id="nama_penyakit" placeholder="Contoh: Gingivitis" required>
                                <div class="invalid-feedback">Nama penyakit wajib diisi.</div>
                            </div>

                            <div class="col-12">
                                <label for="keterangan" class="form-label fw-bold small">Keterangan Penyakit <span class="text-danger">*</span></label>
                                <textarea name="keterangan" class="form-control" id="keterangan" rows="4" placeholder="Jelaskan detail klinis penyakit ini..." required></textarea>
                                <div class="invalid-feedback">Berikan keterangan medis singkat.</div>
                            </div>

                            <div class="col-12">
                                <label for="saran" class="form-label fw-bold small">Saran Tindakan <span class="text-danger">*</span></label>
                                <textarea name="saran" class="form-control" id="saran" rows="4" placeholder="Tindakan atau pengobatan yang disarankan..." required></textarea>
                                <div class="invalid-feedback">Saran tindakan sangat penting untuk hasil diagnosa.</div>
                            </div>
                        </div>

                        <hr class="my-5 opacity-25">

                        <div class="d-flex justify-content-end gap-3">
                            <button type="reset" class="btn btn-light rounded-pill px-4">
                                Reset Form
                            </button>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                <i class="bi bi-save me-2"></i>Simpan Penyakit
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="mt-4 p-3 bg-primary bg-opacity-10 rounded-3 border-start border-primary border-4">
                <div class="d-flex">
                    <i class="bi bi-info-circle-fill text-primary me-3 fs-4"></i>
                    <div>
                        <h6 class="fw-bold text-primary">Tips Penginputan</h6>
                        <small class="text-muted d-block">Pastikan <b>Kode Penyakit</b> belum pernah digunakan sebelumnya agar tidak terjadi konflik pada data Rule Base.</small>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
<?= $this->endSection(); ?>