<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    html { scroll-behavior: smooth; }
    section { padding: 60px 0; }
    /* Keeps the hero looking tight at the top */
    #home { padding-top: 20px; }
</style>

<div class="container">
    
    <section id="home">
        <div class="hero-gradient p-5 mb-5 shadow-lg">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-4 fw-bold mb-3 text-white">Diagnosa Kesehatan Gigi Secara Digital.</h1>
                    <p class="lead opacity-75 mb-4 text-white">Mendeteksi dini masalah pada jaringan keras dan pulpa gigi menggunakan sistem pakar berbasis kecerdasan buatan.</p>
                    <div class="d-flex gap-3">
                        <a href="<?= base_url('konsultasi') ?>" class="btn btn-light btn-lg text-primary shadow">Mulai Konsultasi <i class="bi bi-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-center text-white">
                    <i class="bi bi-shield-check" style="font-size: 10rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang">
        <div class="row mb-5 py-4 align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-4">Bagaimana Sistem Bekerja?</h2>
                <p class="text-muted">SIPAGI bukan sekadar kuesioner biasa. Sistem ini menggunakan pendekatan saintifik untuk menghasilkan diagnosa yang akurat.</p>
                
                <div class="d-flex mb-3">
                    <div class="me-3 text-primary"><i class="bi bi-gear-wide-connected fs-3"></i></div>
                    <div>
                        <h5 class="fw-bold">Forward Chaining</h5>
                        <p class="small text-muted">Sistem memulai dari fakta (gejala) yang Anda berikan untuk menarik kesimpulan penyakit yang sesuai.</p>
                    </div>
                </div>
                
                <div class="d-flex">
                    <div class="me-3 text-primary"><i class="bi bi-percent fs-3"></i></div>
                    <div>
                        <h5 class="fw-bold">Certainty Factor</h5>
                        <p class="small text-muted">Sistem menghitung tingkat keyakinan diagnosa untuk memberikan hasil yang lebih presisi mendekati hasil diagnosa dokter gigi.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-5 offset-md-1">
                <div class="card bg-white p-4 text-center border-0 shadow-sm">
                    <i class="bi bi-cpu text-primary mb-3" style="font-size: 4rem;"></i>
                    <h5 class="fw-bold">Expert Logic</h5>
                    <p class="text-muted small">Algoritma didasari pada keilmuan Pakar Ododonti untuk menjamin validitas data diagnosa.</p>
                </div>
            </div>
        </div>
    </section>

    <hr class="my-5 opacity-25">

    <section id="tim">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Behind the Project</h2>
            <p class="text-muted">Kolaborasi antara pakar kesehatan gigi dan teknologi informasi.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card text-center p-4">
                    <div class="mb-3">
                        <img src="https://ui-avatars.com/api/?name=Andreas+Joko&background=0ea5e9&color=fff&size=128" alt="Expert" class="rounded-circle shadow-sm" width="100">
                    </div>
                    <h5 class="fw-bold mb-1">drg. Andreas Joko Wiyono, Sp.KG</h5>
                    <p class="text-primary small mb-2">Dokter Gigi Pakar Ododonti</p>
                    <p class="text-muted x-small">Memberikan basis pengetahuan medis dan aturan diagnosa (Rulebase).</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card text-center p-4">
                    <div class="mb-3">
                        <img src="https://ui-avatars.com/api/?name=Helmy+Kurniawan&background=1e293b&color=fff&size=128" alt="Developer" class="rounded-circle shadow-sm" width="100">
                    </div>
                    <h5 class="fw-bold mb-1">Helmy Kurniawan</h5>
                    <p class="text-primary small mb-2">Sistem Developer</p>
                    <p class="text-muted x-small">Bertanggung jawab atas arsitektur perangkat lunak dan implementasi algoritma.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="mt-5 py-5 text-center bg-light rounded-4">
        <h3 class="fw-bold">Sudah Siap Melakukan Tes?</h3>
        <p class="text-muted mb-4">Diagnosa hanya membutuhkan waktu kurang dari 5 menit.</p>
       <a href="<?= base_url('konsultasi') ?>" class="btn btn-primary btn-lg px-5 shadow">Mulai Tes Sekarang</a>
    </div>

</div>
<?= $this->endSection() ?>