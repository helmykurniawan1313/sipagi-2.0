<?php

namespace App\Controllers;

use App\Models\KonsultasiModel;
use App\Models\GejalaModel;
use App\Models\HasilKonsultasiModel;
use App\Models\PenyakitModel;
use App\Models\UserInputModel;
use App\Models\UserModel;

class Konsultasi extends BaseController
{
    protected $konsultasiModel;
    protected $gejalaModel;
    protected $userInputModel;
    protected $penyakitModel;
    protected $hasilKonsultasi;
    protected $userModel;

    public function __construct()
    {
        $this->konsultasiModel = new KonsultasiModel();
        $this->gejalaModel     = new GejalaModel();
        $this->userInputModel  = new UserInputModel();
        $this->penyakitModel   = new PenyakitModel();
        $this->hasilKonsultasi = new HasilKonsultasiModel();
        $this->userModel       = new UserModel();
    }

    /**
     * STEP 1: Form Biodata
     */
    public function index()
    {
        $data = [
            'title' => 'Form Konsultasi | SIPAGI',
            'page'  => 'konsultasi'
        ];
        return view('pages/konsultasi', $data);
    }

    /**
     * STEP 2: Initialize Session & Temporary ID
     */
    public function act()
    {
        // Calculate a Predicted ID (MAX + 1) for visual consistency
        $db = \Config\Database::connect();
        $lastRow = $db->table('datapasien')->selectMax('kd_pasien')->get()->getRow();
        $temp_id = ($lastRow->kd_pasien ?? 0) + 1;

        // Save data to SESSION only (not DB yet)
        $tempData = [
            'temp_id'     => $temp_id,
            'nama_pasien' => $this->request->getPost('nama'),
            'usia'        => $this->request->getPost('usia'),
            'telp'        => $this->request->getPost('telp'),
            'jawaban'     => [] 
        ];
        session()->set('temp_konsul', $tempData);

        // Fetch the first symptom
        $pertanyaan = $this->gejalaModel->orderBy("kd_gejala", "asc")->first();

        $data = [
            'title'     => 'Konsultasi - Analisis Gejala',
            'page'      => 'konsultasi',
            'temp_id'   => $temp_id,
            'gejala'    => $pertanyaan,
        ];

        return view('pages/pertanyaan', $data);
    }

    /**
     * STEP 3: Handle Sequential Questions (One by One)
     */
    public function nextPertanyaan($kd_gejala)
    {
        $jawabanValue  = $this->request->getPost('jawaban');
        $currentGejala = $this->gejalaModel->where('kd_gejala', $kd_gejala)->first();

        // Retrieve and update session
        $sessionData = session()->get('temp_konsul');
        $sessionData['jawaban'][] = [
            'id_gejala' => $currentGejala['id_gejala'],
            'kd_gejala' => $kd_gejala,
            'nilai'     => $jawabanValue
        ];
        session()->set('temp_konsul', $sessionData);

        // Find next symptom
        $nextPertanyaan = $this->gejalaModel->where('kd_gejala >', $kd_gejala)
                                            ->orderBy('kd_gejala', 'asc')
                                            ->first();

        if ($nextPertanyaan) {
            $data = [
                'title'     => 'Konsultasi - Analisis Gejala',
                'page'      => 'konsultasi',
                'temp_id'   => $sessionData['temp_id'],
                'gejala'    => $nextPertanyaan,
            ];
            return view('pages/pertanyaan', $data);
        } else {
            // All questions answered, commit to DB
            return $this->saveFinalDataToDB();
        }
    }

    /**
     * STEP 4: Commit Session to Database
     */
    private function saveFinalDataToDB()
    {
        $sessionData = session()->get('temp_konsul');

        // 1. Save Patient Info
        $this->konsultasiModel->save([
            'nama_pasien' => $sessionData['nama_pasien'],
            'usia'        => $sessionData['usia'],
            'telp'        => $sessionData['telp']
        ]);
        $kd_pasien = $this->konsultasiModel->insertID();

        // 2. Save all gathered facts
        foreach ($sessionData['jawaban'] as $row) {
            $this->userInputModel->save([
                'kd_pasien' => $kd_pasien,
                'id_gejala' => $row['id_gejala'],
                'kd_gejala' => $row['kd_gejala'],
                'nilai'     => $row['nilai']
            ]);
        }

        // 3. Clear the session used for tracking and run engine
        return $this->diagnosa_hasil($kd_pasien);
    }

    /**
     * STEP 5: Engine - Forward Chaining
     */
    private function hitung_fc($kd_pasien)
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("SELECT rule.kd_penyakit, 
            COUNT(rule.id_rulebase) / (SELECT COUNT(id) FROM user_input WHERE nilai > 0 AND kd_pasien = $kd_pasien) as kemungkinan 
            FROM rulebase rule
            INNER JOIN user_input inpt ON rule.kd_gejala = inpt.kd_gejala
            WHERE rule.nilai_cf > 0 AND inpt.nilai > 0 AND inpt.kd_pasien = $kd_pasien
            GROUP BY rule.kd_penyakit
            HAVING kemungkinan > 0
            ORDER BY rule.kd_penyakit");

        $result = $query->getResultArray();
        return array_column($result, 'kd_penyakit');
    }

    /**
     * STEP 6: Engine - Certainty Factor Logic
     */
    private function hitung_cf($kd_pasien, $listKandidat)
    {
        $db = \Config\Database::connect();
        $resultAll = array();

        foreach ($listKandidat as $penyakit) {
            $kd_penyakit = $db->escape($penyakit);
            $query = "SELECT input.kd_pasien, gej.kd_gejala, kec.kd_penyakit, input.nilai, kec.nilai_cf, (input.nilai * kec.nilai_cf) as cf
                      FROM user_input input 
                      JOIN gejala gej ON gej.kd_gejala = input.kd_gejala
                      JOIN rulebase kec ON kec.kd_gejala = gej.kd_gejala
                      WHERE input.kd_pasien = $kd_pasien AND kec.kd_penyakit = $kd_penyakit
                      ORDER BY gej.kd_gejala";
            
            $result = $db->query($query)->getResultArray();
            $cf_combined = 0;

            if (count($result) > 0) {
                foreach ($result as $key => $row) {
                    if ($key == 0) {
                        $cf_combined = $row['cf'];
                    } else {
                        // CF Combine Formula
                        $cf_combined = $cf_combined + ($row['cf'] * (1 - $cf_combined));
                    }
                    $result[$key]['cf_final'] = $cf_combined;
                    $resultAll[] = $result[$key];
                }
            }
        }
        return $resultAll;
    }

    /**
     * STEP 7: Run Engines & Sort Highest Probabilities
     */
    public function diagnosa_hasil($kd_pasien)
    {
        $listKandidat = $this->hitung_fc($kd_pasien);
        $persentase   = $this->hitung_cf($kd_pasien, $listKandidat);

        $db = \Config\Database::connect();
        $lastRow = $db->query("SELECT kd_gejala FROM gejala ORDER BY kd_gejala DESC LIMIT 1")->getRow();
        $lastGejala = $lastRow->kd_gejala;

        $resultFinal = array_filter($persentase, function ($value) use ($lastGejala) {
            return $value['kd_gejala'] == $lastGejala;
        });

        $final_cf = array_column($resultFinal, 'cf_final');
        array_multisort($final_cf, SORT_DESC, $resultFinal);

        // Save results
        $limit = count($resultFinal) > 2 ? 2 : count($resultFinal);
        for ($i = 0; $i < $limit; $i++) {
            $this->hasilKonsultasi->save([
                'kd_pasien'     => $resultFinal[$i]['kd_pasien'],
                'kd_penyakit'   => $resultFinal[$i]['kd_penyakit'],
                'nilai_akurasi' => $resultFinal[$i]['cf_final']
            ]);
        }

        return redirect()->to(base_url('konsultasi/hasil/' . $kd_pasien));
    }

    /**
     * STEP 8: Report Results
     */
    public function tampil_hasil($kd_pasien)
    {
        $datahasil = $this->hasilKonsultasi->getHasilKonsultasi($kd_pasien);
        
        $db = \Config\Database::connect();
        $datapasien = $db->table('datapasien')->where('kd_pasien', $kd_pasien)->get()->getRow();
        $user_input = $db->table('user_input')
                         ->select('gejala.nama_gejala, user_input.nilai, user_input.kd_gejala')
                         ->join('gejala', 'user_input.kd_gejala = gejala.kd_gejala')
                         ->where('user_input.kd_pasien', $kd_pasien)
                         ->get()->getResultArray();

        $data = [
            'title'          => "Hasil Diagnosa Gigi",
            'page'           => 'konsultasi',
            'datahasil'      => $datahasil,
            'datapasien'     => $datapasien,
            'user_input'     => $user_input,
            'dataketerangan' => $this->generate_keterangan($datahasil)
        ];

        return view('pages/diagnosa_hasil', $data);
    }

    private function generate_keterangan($datahasil)
    {
        if (empty($datahasil)) return [];
        return [[
            'keterangan' => $datahasil[0]['keterangan'] ?? 'N/A',
            'saran'      => $datahasil[0]['saran'] ?? 'Silahkan hubungi dokter gigi.'
        ]];
    }
}