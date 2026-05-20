<?php

namespace App\Controllers;

use App\Models\PenyakitModel;

class AdminPenyakit extends BaseController
{
    protected $penyakitModel;

    public function __construct()
    {
        $this->penyakitModel = new PenyakitModel();
    }

    public function penyakit()
    {
        $data = [
            'title'    => 'Data Penyakit | SIPAGI',
            'page'     => 'penyakit', // For sidebar highlighting
            'penyakit' => $this->penyakitModel->findAll()
        ];
        return view('admin/penyakit/index', $data);
    }

    public function tambah()
    {
        $data = [
            'title' => 'Tambah Penyakit | SIPAGI',
            'page'  => 'penyakit'
        ];
        return view('admin/penyakit/tambah', $data);
    }

    public function save()
    {
        $kd_penyakit = $this->request->getVar('kd_penyakit');
        
        // Check if code already exists
        $existing = $this->penyakitModel->where('kd_penyakit', $kd_penyakit)->first();
        
        if ($existing) {
            session()->setFlashdata('error', 'Kode Penyakit sudah digunakan! Gunakan kode lain.');
            return redirect()->back()->withInput();
        }

        $this->penyakitModel->save([
            'kd_penyakit'   => $kd_penyakit,
            'nama_penyakit' => $this->request->getVar('nama_penyakit'),
            'keterangan'    => $this->request->getVar('keterangan'),
            'saran'         => $this->request->getVar('saran')
        ]);

        session()->setFlashdata('pesan', 'Data penyakit berhasil ditambahkan.');
        return redirect()->to('/AdminPenyakit/penyakit');
    }

    public function edit($id_penyakit)
    {
        $data = [
            'title'    => 'Edit Penyakit | SIPAGI',
            'page'     => 'penyakit',
            'penyakit' => $this->penyakitModel->getPenyakit($id_penyakit)
        ];
        return view('admin/penyakit/ubah', $data);
    }

    public function update($id_penyakit)
    {
        $this->penyakitModel->save([
            'id_penyakit'   => $id_penyakit,
            'kd_penyakit'   => $this->request->getVar('kd_penyakit'),
            'nama_penyakit' => $this->request->getVar('nama_penyakit'),
            'keterangan'    => $this->request->getVar('keterangan'),
            'saran'         => $this->request->getVar('saran')
        ]);

        session()->setFlashdata('pesan', 'Data penyakit berhasil diperbarui.');
        return redirect()->to('/AdminPenyakit/penyakit');
    }

    public function delete($id_penyakit)
    {
        $this->penyakitModel->delete($id_penyakit);
        session()->setFlashdata('pesan', 'Data penyakit berhasil dihapus.');
        return redirect()->to('/AdminPenyakit/penyakit');
    }
}