<?php

namespace App\Controllers;

use App\Models\HasilKonsultasiModel;
use App\Models\KonsultasiModel; // Assuming this is the 'datapasien' model

class AdminHasil extends BaseController
{
    protected $hasilModel;

    public function __construct()
    {
        $this->hasilModel = new HasilKonsultasiModel();
    }

    public function hasil()
{
    // 1. Setup the query builder on the model
    // We join with datapasien to get names while paginating the results
    $this->hasilModel->select('hasil_konsultasi.kd_pasien, datapasien.nama_pasien, datapasien.telp')
        ->join('datapasien', 'hasil_konsultasi.kd_pasien = datapasien.kd_pasien')
        ->groupBy('hasil_konsultasi.kd_pasien')
        ->orderBy('hasil_konsultasi.kd_pasien', 'DESC');

    // 2. Paginate the results (15 per page)
    // 'hasil' is the name of the group for the pager
    $hasil_pasien = $this->hasilModel->paginate(10, 'hasil');

    // 3. Get all detailed results for ONLY the patients on the current page
    // This is much faster than getting ALL results in the database
    $patientIds = array_column($hasil_pasien, 'kd_pasien');
    $all_results = [];
    if (!empty($patientIds)) {
        $all_results = $this->hasilModel
            ->select('hasil_konsultasi.*, penyakit.nama_penyakit')
            ->join('penyakit', 'hasil_konsultasi.kd_penyakit = penyakit.kd_penyakit')
            ->whereIn('hasil_konsultasi.kd_pasien', $patientIds)
            ->findAll();
    }

    $data = [
        'title'        => 'Riwayat Diagnosa | SIPAGI',
        'page'         => 'hasil',
        'hasil_pasien' => $hasil_pasien,
        'all_results'  => $all_results,
        'pager'        => $this->hasilModel->pager // Pass the pager object
    ];

    return view('admin/hasildiagnosis', $data);
}

    public function delete($kd_pasien)
    {
        // Delete results AND the patient record if you want a clean wipe
        $db = \Config\Database::connect();
        $this->hasilModel->where('kd_pasien', $kd_pasien)->delete();
        $db->table('datapasien')->where('kd_pasien', $kd_pasien)->delete();
        $db->table('user_input')->where('kd_pasien', $kd_pasien)->delete();

        session()->setFlashdata('pesan', 'Data riwayat pasien berhasil dihapus secara permanen.');
        return redirect()->to('/AdminHasil/hasil');
    }
}