<?php

namespace App\Models;

use CodeIgniter\Model;

class KondisiModel extends Model
{
    protected $table = 'kondisi';
    protected $primaryKey = 'kd_kondisi';
    //protected $useTimestamps = true;
    protected $allowedFields = ['kd_kondisi', 'kondisi'];
    public function getKondisi($kd_kondisi = false)
    {
        if ($kd_kondisi == false) {
            return $this->findAll();
        }
        return $this->where(['kd_kondisi' => $kd_kondisi])->first();
    }

    public function getFirstGejala()
    {
    }
}
