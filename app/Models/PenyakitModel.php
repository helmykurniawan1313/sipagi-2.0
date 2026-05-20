<?php

namespace App\Models;

use CodeIgniter\Model;

class PenyakitModel extends Model
{
    protected $table = 'penyakit';
    protected $primaryKey = 'id_penyakit';
    protected $useTimestamps = false;
    protected $allowedFields = ['id_penyakit', 'kd_penyakit', 'nama_penyakit', 'keterangan', 'saran'];

    public function getPenyakit($id_penyakit = false)
    {
        if ($id_penyakit == false) {
            return $this->findAll();
        }
        return $this->where(['id_penyakit' => $id_penyakit])->first();
    }
}
