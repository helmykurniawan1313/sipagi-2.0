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
                    <h3 class="fw-bold mb-0">Ubah Data Penyakit</h3>
                    <p class="text-muted small mb-0">Perbarui informasi medis untuk kode penyakit: <b><?= $penyakit['kd_penyakit']; ?></b></p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                    <form action="<?= base_url('AdminPenyakit/update/' . $penyakit['id_penyakit']); ?>" method="post" class="needs-validation" novalidate>
                        <?= csrf_field(); ?>

                        <input type="hidden" name="id_penyakit" value="<?= $penyakit['id_penyakit']; ?>">

                        <div class="row g-4">
                            <div class="col-md-4">
                                <label for="kd_penyakit" class="form-label fw-bold small">Kode Penyakit</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted">#</span>
                                    <input type="text" name="kd_penyakit" class="form-control bg-light border-start-0 ps-0" id="kd_penyakit" value="<?= $penyakit['kd_penyakit']; ?>" readonly>
                                </div>
                                <div class="form-text mt-2 text-warning" style="font-size: 0.75rem;">
                                    <i class="bi bi-exclamation-triangle-fill"></i> Kode tidak dapat diubah untuk menjaga integritas Rule Base.
                                </div>
                            </div>

                            <div class="col-md-8">
                                <label for="nama_penyakit" class="form-label fw-bold small">Nama Penyakit <span class="text-danger">*</span></label>
                                <input type="text" name="nama_penyakit" class="form-control" id="nama_penyakit" placeholder="Masukkan Nama Penyakit" value="<?= $penyakit['nama_penyakit']; ?>" required>
                                <div class="invalid-feedback">Nama penyakit tidak boleh kosong.</div>
                            </div>

                            <div class="col-12">
                                <label for="keterangan" class="form-label fw-bold small">Keterangan Penyakit <span class="text-danger">*</span></label>
                                <textarea name="keterangan" class="form-control" id="keterangan" rows="4" placeholder="Masukkan Keterangan Medis..." required><?= $penyakit['keterangan']; ?></textarea>
                                <div class="invalid-feedback">Keterangan wajib diisi.</div>
                            </div>

                            <div class="col-12">
                                <label for="saran" class="form-label fw-bold small">Saran Tindakan <span class="text-danger">*</span></label>
                                <textarea name="saran" class="form-control" id="saran" rows="4" placeholder="Masukkan Saran Pengobatan..." required><?= $penyakit['saran']; ?></textarea>
                                <div class="invalid-feedback">Saran tindakan wajib diisi.</div>
                            </div>
                        </div>

                        <hr class="my-5 opacity-25">

                        <div class="d-flex justify-content-end gap-3">
                            <!-- Perbaikan: Mengubah href tombol batal menggunakan base_url -->
                            <a href="<?= base_url('AdminPenyakit/penyakit') ?>" class="btn btn-light rounded-pill px-4">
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