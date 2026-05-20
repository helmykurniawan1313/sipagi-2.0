<?php

namespace App\Controllers;



use App\Models\PenyakitModel;


class AdminPages extends BaseController
{
    protected $table_penyakit = 'penyakit';
    protected $table_gejala = 'gejala';
    protected $table_rulebase = 'rulebase';
    protected $table_hasil_konsultasi = 'hasil_konsultasi';
    private $db;
    protected $penyakittModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->penyakitModel = new PenyakitModel();
    }

    //fungsi lihat dashboard
    public function home()
    {
        $data = [
            'title' => 'ADMIN | Home',
            'count_penyakit' => $this->db->table($this->table_penyakit)->countAllResults(),
            'count_gejala' => $this->db->table($this->table_gejala)->countAllResults(),
            'count_rulebase' => $this->db->table($this->table_rulebase)->countAllResults(),
            'count_user' => $this->db->table($this->table_hasil_konsultasi)->countAllResults()
        ];
        return view('Pages/admin/adminhome', $data);
    }
}
