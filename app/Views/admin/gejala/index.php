<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-0">Daftar Gejala</h3>
            <p class="text-muted">Kelola variabel gejala untuk mesin inferensi.</p>
        </div>
        <!-- Perbaikan: Menggunakan base_url untuk tombol tambah gejala -->
        <a href="<?= base_url('AdminGejala/tambah') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Tambah Gejala
        </a>
    </div>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div><?= session()->getFlashdata('pesan'); ?></div>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3" width="15%">Kode Gejala</th>
                            <th class="py-3">Deskripsi Gejala Gigi & Mulut</th>
                            <th class="py-3 text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($gejala as $g) : ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-3 border border-info border-opacity-10">
                                        <?= $g['kd_gejala']; ?>
                                    </span>
                                </td>
                                <td class="fw-medium text-dark"><?= $g['nama_gejala']; ?></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Perbaikan: Menyatukan ID Gejala ke dalam fungsi base_url menggunakan concatenation (.) -->
                                        <a href="<?= base_url('AdminGejala/edit/' . $g['id_gejala']) ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                            <i class="bi bi-pencil-square me-1"></i>
                                        </a>
                                        
                                        <!-- Sudah Benar: Form action hapus sudah menggunakan base_url yang menyatu -->
                                        <form action="<?= base_url('AdminGejala/' . $g['id_gejala']); ?>" method="post" class="d-inline">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Menghapus gejala akan mempengaruhi data Rule Base. Lanjutkan?');">
                                                <i class="bi bi-trash me-1"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>