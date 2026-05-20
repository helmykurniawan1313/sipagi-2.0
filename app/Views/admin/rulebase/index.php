<?= $this->extend('layout/admintemplate'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-0">Knowledge Base Matrix</h3>
            <p class="text-muted">Pemetaan hubungan Gejala (G) terhadap Penyakit (P) dengan bobot CF.</p>
        </div>
        <div class="bg-white p-2 rounded-3 shadow-sm border">
            <small class="text-muted fw-bold">Total Aturan: <span class="text-primary"><?= count($rules); ?></span></small>
        </div>
    </div>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('pesan'); ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 700px; overflow-y: auto;">
                <table class="table table-bordered align-middle mb-0 text-center">
                    <thead class="bg-light sticky-top" style="z-index: 10;">
                        <tr>
                            <th class="bg-light sticky-col" style="min-width: 250px; left: 0; z-index: 11;">Alternatif Penyakit</th>
                            <?php foreach ($gejala as $g) : ?>
                                <th class="small py-3" title="<?= $g['nama_gejala'] ?>"><?= $g['kd_gejala'] ?></th>
                            <?php endforeach; ?>
                            <th class="py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($penyakit as $p) : ?>
                            <tr>
                                <td class="text-start ps-4 fw-bold bg-white sticky-col" style="left: 0;">
                                    <span class="text-primary me-1"><?= $p['kd_penyakit'] ?></span> - <?= $p['nama_penyakit'] ?>
                                </td>
                                
                                <?php foreach ($gejala as $g) : ?>
                                    <?php 
                                        // Look for the rule in the pre-fetched rules array
                                        $matchingRule = array_filter($rules, function($r) use ($p, $g) {
                                            return $r['kd_penyakit'] == $p['kd_penyakit'] && $r['kd_gejala'] == $g['kd_gejala'];
                                        });
                                        $rule = reset($matchingRule);
                                    ?>
                                    <td class="<?= $rule ? 'bg-primary bg-opacity-10' : '' ?>">
                                        <?php if ($rule) : ?>
                                            <span class="fw-bold text-primary" style="font-size: 0.8rem;">
                                                <?= $rule['nilai_cf'] ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="text-muted opacity-25">-</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>

                                <td class="px-4">
                                    <!-- Perbaikan: Menyatukan id_penyakit ke dalam fungsi base_url menggunakan penggabung string (.) -->
                                    <a href="<?= base_url('AdminRulebase/edit/' . $p['id_penyakit']) ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                                        <i class="bi bi-gear-fill me-1"></i> Atur
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body py-2 px-3">
                    <small class="text-muted me-3">Keterangan:</small>
                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 fw-normal border border-primary border-opacity-10">0.2 - 1.0 : Ada Hubungan</span>
                    <span class="badge bg-light text-muted fw-normal border"> - : Tidak Ada Hubungan</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Sticky Column Styling */
    .sticky-col {
        position: sticky;
        border-right: 2px solid #eee !important;
    }
    .table-responsive::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background: #dee2e6;
        border-radius: 10px;
    }
</style>
<?= $this->endSection(); ?>