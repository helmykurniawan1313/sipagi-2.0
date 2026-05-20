<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <div class="d-flex align-items-center mb-4">
                <!-- Perbaikan: Mengubah href tombol kembali menggunakan base_url -->
                <a href="<?= base_url('AdminGejala/gejala') ?>" class="btn btn-outline-primary rounded-circle p-2 lh-1 me-3 shadow-sm">
                    <i class="bi bi-arrow-left fs-5"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0">Ubah Data Gejala</h3>
                    <p class="text-muted small mb-0">Perbarui deskripsi klinis untuk kode: <b><?= $gejala['kd_gejala']; ?></b></p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                    <form action="<?= base_url('AdminGejala/update/' . $gejala['id_gejala']); ?>" method="post" class="needs-validation" novalidate>
                        <?= csrf_field(); ?>

                        <input type="hidden" name="id_gejala" value="<?= $gejala['id_gejala']; ?>">

                        <div class="mb-4">
                            <label for="kd_gejala" class="form-label fw-bold small">Kode Gejala</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock-fill"></i></span>
                                <input type="text" name="kd_gejala" class="form-control bg-light border-start-0 ps-0" id="kd_gejala" value="<?= $gejala['kd_gejala']; ?>" readonly>
                            </div>
                            <div class="form-text mt-2 text-warning" style="font-size: 0.75rem;">
                                <i class="bi bi-info-circle"></i> Kode tidak dapat diubah agar tidak merusak relasi pada data Rule Base.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="nama_gejala" class="form-label fw-bold small">Deskripsi Gejala <span class="text-danger">*</span></label>
                            <textarea name="nama_gejala" class="form-control" id="nama_gejala" rows="4" placeholder="Contoh: Gusi tampak kemerahan dan bengkak" required><?= $gejala['nama_gejala']; ?></textarea>
                            <div class="invalid-feedback">Nama/Deskripsi gejala tidak boleh kosong.</div>
                        </div>

                        <hr class="my-5 opacity-25">

                        <div class="d-flex justify-content-end gap-3">
                            <!-- Perbaikan: Mengubah href tombol batal menggunakan base_url -->
                            <a href="<?= base_url('AdminGejala/gejala') ?>" class="btn btn-light rounded-pill px-4">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                            </button>
                        </div>

                    </form>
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