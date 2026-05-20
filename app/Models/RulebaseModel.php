<?php

namespace App\Models;

use CodeIgniter\Model;

class RulebaseModel extends Model
{
    protected $table = 'rulebase';

    protected $primaryKey = 'id_rulebase';
    protected $useTimestamps = false;
    protected $allowedFields = ['id_rulebase',  'kd_penyakit', 'kd_gejala', 'nilai_cf'];
    protected $useAutoIncrement = true;

    public function getRulebase($kd_penyakit = false)
    {
        if ($kd_penyakit == false) {
            return $this->findAll();
        }
        $dataRuleBase =  $this->where(['kd_penyakit' => $kd_penyakit])->findAll();
        if ($dataRuleBase != null) {
            return $dataRuleBase;
        }
        return -1;
    }

    public function getData()
    {
        $query = $this->query("SELECT * FROM rulebase INNER JOIN penyakit ON 
        rulebase.kd_penyakit=penyakit.kd_penyakit 
        INNER JOIN=gejala ON rulebase.kd_gejala = gejala.kd_gejala");
    }
}
