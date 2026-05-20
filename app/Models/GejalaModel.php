<?php

namespace App\Models;

use CodeIgniter\Model;

class GejalaModel extends Model
{
    protected $table = 'gejala';
    protected $primaryKey = 'id_gejala';
    //protected $useTimestamps = true;
    protected $allowedFields = ['id_gejala', 'kd_gejala', 'nama_gejala'];
    public function getGejala($id_gejala = false)
    {
        if ($id_gejala == false) {
            return $this->findAll();
        }
        return $this->where(['id_gejala' => $id_gejala])->first();
    }
    public function getGejala1($kd_gejala = false)
    {
        if ($kd_gejala == false) {
            return $this->findAll();
        }
        return $this->where(['kd_gejala' => $kd_gejala])->first();
    }
    public function getFirstGejala()
    {
    }
}
