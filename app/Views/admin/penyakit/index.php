<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-0">Alternatif Penyakit</h3>
            <p class="text-muted">Kelola data penyakit dan diagnosa sistem.</p>
        </div>
        <!-- Perbaikan: Merapikan penulisan base_url tombol tambah -->
        <a href="<?= base_url('AdminPenyakit/tambah') ?>" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-lg me-2"></i>Tambah Penyakit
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
                            <th class="ps-4 py-3" width="10%">Kode</th>
                            <th class="py-3" width="20%">Nama Penyakit</th>
                            <th class="py-3" width="30%">Keterangan</th>
                            <th class="py-3" width="25%">Saran Tindakan</th>
                            <th class="py-3 text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($penyakit as $p) : ?>
                            <tr>
                                <td class="ps-4"><span class="badge bg-primary bg-opacity-10 text-primary px-3"><?= $p['kd_penyakit']; ?></span></td>
                                <td class="fw-bold text-dark"><?= $p['nama_penyakit']; ?></td>
                                <td><small class="text-muted text-truncate d-inline-block" style="max-width: 250px;"><?= $p['keterangan']; ?></small></td>
                                <td><small class="text-muted text-truncate d-inline-block" style="max-width: 250px;"><?= $p['saran']; ?></small></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Sudah Benar: Tombol edit menggunakan satu fungsi base_url -->
                                        <a href="<?= base_url('AdminPenyakit/edit/' . $p['id_penyakit']) ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        
                                        <!-- Perbaikan: Menggabungkan base_url dan ID penyakit pada action form -->
                                        <form action="<?= base_url('AdminPenyakit/' . $p['id_penyakit']) ?>" method="post" class="d-inline">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="_method" value="delete">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus penyakit ini? Data rulebase terkait mungkin ikut terpengaruh.');">
                                                <i class="bi bi-trash"></i>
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