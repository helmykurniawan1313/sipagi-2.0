<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <div class="d-flex align-items-center mb-4">
                <!-- Perbaikan: Mengubah tautan tombol kembali ke daftar gejala menggunakan base_url -->
                <a href="<?= base_url('AdminGejala/gejala') ?>" class="btn btn-outline-primary rounded-circle p-2 lh-1 me-3 shadow-sm">
                    <i class="bi bi-arrow-left fs-5"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0">Tambah Gejala Baru</h3>
                    <p class="text-muted small mb-0">Definisikan indikator gejala untuk sistem pakar gigi.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                    <form action="<?= base_url('AdminGejala/save') ?>" method="post" class="needs-validation" novalidate>
                        <?= csrf_field(); ?>

                        <div class="mb-4">
                            <label for="kd_gejala" class="form-label fw-bold small">Kode Gejala <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-tag"></i></span>
                                <input type="text" name="kd_gejala" class="form-control border-start-0 ps-0" id="kd_gejala" placeholder="Contoh: G01" required>
                                <div class="invalid-feedback">Masukkan kode gejala unik.</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="nama_gejala" class="form-label fw-bold small">Deskripsi Gejala <span class="text-danger">*</span></label>
                            <textarea name="nama_gejala" class="form-control" id="nama_gejala" rows="3" placeholder="Contoh: Gusi berdarah saat menyikat gigi" required></textarea>
                            <div class="invalid-feedback">Deskripsi gejala wajib diisi.</div>
                        </div>

                        <hr class="my-5 opacity-25">

                        <div class="d-flex justify-content-end gap-3">
                            <button type="reset" class="btn btn-light rounded-pill px-4">Reset</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                <i class="bi bi-save me-2"></i>Simpan Gejala
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="mt-4 p-3 bg-info bg-opacity-10 rounded-3 border-start border-info border-4">
                <div class="d-flex align-items-start">
                    <i class="bi bi-lightbulb-fill text-info me-3 fs-4"></i>
                    <div>
                        <h6 class="fw-bold text-info">Informasi Rule Base</h6>
                        <small class="text-muted">Setiap gejala yang Anda tambahkan di sini nantinya harus dihubungkan dengan penyakit melalui menu <b>Rule Base</b> agar sistem dapat melakukan diagnosa.</small>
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