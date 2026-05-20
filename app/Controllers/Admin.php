<?php

namespace App\Controllers;

use App\Models\PenyakitModel;
use App\Models\GejalaModel;
use App\Models\KonsultasiModel;

class Admin extends BaseController
{
    protected $penyakitModel;
    protected $gejalaModel;
    protected $konsulModel;

    public function __construct()
    {
        // Initialize them once in the constructor
        $this->penyakitModel = new PenyakitModel();
        $this->gejalaModel = new GejalaModel();
        $this->konsulModel = new KonsultasiModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();

        $data = [
            'title'          => 'Admin Dashboard | SIPAGI',
            'count_penyakit' => $this->penyakitModel->countAll(),
            'count_gejala'   => $this->gejalaModel->countAll(),
            'count_user'     => $this->konsulModel->countAll(),
            'count_rulebase' => $db->table('rulebase')->countAllResults(),
            'page'           => 'dashboard', 
        ];

        return view('admin/dashboard', $data);
    }
}