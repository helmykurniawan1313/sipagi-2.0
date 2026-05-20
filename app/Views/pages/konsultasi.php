<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Biodata Pasien</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="bg-primary p-4 text-white text-center">
                    <h3 class="fw-bold mb-0">Form Konsultasi</h3>
                    <p class="small opacity-75 mb-0">Langkah 1 dari 2: Identitas Pasien</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <p class="text-muted mb-4">Silahkan lengkapi data diri Anda. Informasi ini membantu sistem mencatat riwayat diagnosa Anda dengan benar.</p>

                    <form action="<?= base_url('konsultasi/act') ?>" method="post" class="needs-validation" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-4">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap Pasien <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama" class="form-control form-control-lg border-start-0 ps-0" id="nama" placeholder="Contoh: Helmy Kurniawan" required>
                                <div class="invalid-feedback">Mohon masukkan nama lengkap.</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="usia" class="form-label fw-semibold">Usia <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="usia" class="form-control form-control-lg" id="usia" min="1" max="120" placeholder="0" required>
                                    <span class="input-group-text">Tahun</span>
                                    <div class="invalid-feedback">Usia tidak valid.</div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="telp" class="form-label fw-semibold">No. Telepon/WA</label>
                                <input type="tel" name="telp" class="form-control form-control-lg" id="telp" placeholder="0812xxxxxxxx">
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-light btn-lg px-4 flex-grow-1">Reset</button>
                            <button type="submit" class="btn btn-primary btn-lg px-5 flex-grow-1 shadow-sm">
                                Lanjutkan <i class="bi bi-chevron-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4 text-muted small">
                <i class="bi bi-shield-check me-1"></i> Data privasi Anda terjaga dan aman.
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
<?= $this->endSection() ?>