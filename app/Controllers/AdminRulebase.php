<?php

namespace App\Controllers;

use App\Models\RulebaseModel;
use App\Models\PenyakitModel;
use App\Models\GejalaModel;

class AdminRulebase extends BaseController
{
    protected $rulebaseModel;
    protected $penyakitModel;
    protected $gejalaModel;

    public function __construct()
    {
        $this->rulebaseModel = new RulebaseModel();
        $this->penyakitModel = new PenyakitModel();
        $this->gejalaModel   = new GejalaModel();
    }

    public function rulebase()
    {
        $data = [
            'title'    => 'Knowledge Base (Rule) | SIPAGI',
            'page'     => 'rulebase', // For sidebar highlighting
            'penyakit' => $this->penyakitModel->findAll(),
            'gejala'   => $this->gejalaModel->findAll(),
            // Fetch all rules at once to avoid N+1 query issues
            'rules'    => $this->rulebaseModel->findAll() 
        ];

        return view('admin/rulebase/index', $data);
    }

   public function edit($id_penyakit)
{
    // 1. Get the specific disease being edited
    $penyakit = $this->penyakitModel->find($id_penyakit);
    
    if (!$penyakit) {
        return redirect()->to('/AdminRulebase/rulebase');
    }

    // 2. Get the current rules for this disease
    $rulebase = $this->rulebaseModel->where('kd_penyakit', $penyakit['kd_penyakit'])->findAll();

    // 3. Prepare the data for the view
    $data = [
        'title'     => 'Ubah Rulebase',
        'page'      => 'rulebase',
        'penyakit'  => $penyakit,
        'rulebase'  => $rulebase,
        'allGejala' => $this->gejalaModel->findAll() // <-- This MUST match the view variable
    ];

    return view('admin/rulebase/ubah', $data);
}

    public function update()
{
    $kd_penyakit = $this->request->getVar('kd_penyakit');
    $kd_gejala_array = $this->request->getVar('kd_gejala'); // This is an array
    $nilai_cf_array = $this->request->getVar('nilai_cf');   // This is an array

    // 1. Validation: Ensure we have data
    if (!$kd_penyakit || empty($kd_gejala_array)) {
        return redirect()->back()->with('error', 'Data tidak valid.');
    }

    // 2. Clear existing rules for this disease (The "Clean Slate" method)
    // This prevents duplicate rows if you edit multiple times
    $this->rulebaseModel->where('kd_penyakit', $kd_penyakit)->delete();

    // 3. Loop and Save
    $rulesToInsert = [];
    foreach ($kd_gejala_array as $index => $kd_gejala) {
        $cf = $nilai_cf_array[$index];

        // Only save if the user actually assigned a weight > 0
        if ($cf > 0) {
            $rulesToInsert[] = [
                'kd_penyakit' => $kd_penyakit,
                'kd_gejala'   => $kd_gejala,
                'nilai_cf'    => $cf
            ];
        }
    }

    if (!empty($rulesToInsert)) {
        $this->rulebaseModel->insertBatch($rulesToInsert);
    }

    session()->setFlashdata('pesan', 'Rule Base untuk ' . $kd_penyakit . ' berhasil diperbarui.');
    return redirect()->to('/AdminRulebase/rulebase');
}
}