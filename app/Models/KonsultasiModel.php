<?php

namespace App\Models;

use CodeIgniter\Model;

class KonsultasiModel extends Model
{
    protected $table = 'datapasien';
    protected $primaryKey = 'kd_pasien';
    protected $useTimestamps = false;
    protected $allowedFields = ['kd_pasien', 'nama_pasien', 'usia', 'telp'];

    public function getKonsultasi($kd_pasien = false)
    {
        if ($kd_pasien == false) {
            return $this->findAll();
        }
        return $this->where(['kd_pasien' => $kd_pasien])->first();
    }
}
