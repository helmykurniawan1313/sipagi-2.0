<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilKonsultasiModel extends Model
{
    protected $table = 'hasil_konsultasi';
    protected $primaryKey = 'kd_hasil';
    protected $useTimestamps = false;
    protected $allowedFields = ['kd_hasil', 'kd_konsultasi', 'kd_pasien', 'kd_penyakit', 'nilai_akurasi'];
    protected $useAutoIncrement = true;

    public function getHasilKonsultasi($kd_pasien)
    {
        $result = $this->db->table('hasil_konsultasi')
            ->join('penyakit', 'hasil_konsultasi.kd_penyakit = penyakit.kd_penyakit')
            ->where('hasil_konsultasi.kd_pasien', $kd_pasien)
            ->orderBy('hasil_konsultasi.nilai_akurasi', 'desc')
            ->get()->getResultArray();

        // if (sizeof($result) > 1) {
        //     if ($result[0]['nilai_akurasi'] == $result[1]['nilai_akurasi']) {
        //         return $result;
        //     } else {
        //         $array = [];
        //         array_push($array, $result[0]);
        //         return $array;
        //     }
        // } else {
        //     return $result;
        // }

        // dd($result);
        return $result;
    }
}
