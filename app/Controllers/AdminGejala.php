<?php

namespace App\Controllers;

use App\Models\GejalaModel;

class AdminGejala extends BaseController
{
    protected $gejalaModel;

    public function __construct()
    {
        $this->gejalaModel = new GejalaModel();
    }

    public function gejala()
    {
        $data = [
            'title'  => 'Data Gejala | SIPAGI',
            'page'   => 'gejala', // For sidebar highlighting
            'gejala' => $this->gejalaModel->findAll()
        ];

        return view('admin/gejala/index', $data);
    }

    public function tambah()
    {
        $data = [
            'title' => 'Tambah Gejala | SIPAGI',
            'page'  => 'gejala'
        ];

        return view('admin/gejala/tambah', $data);
    }

    public function save()
    {
        $kd_gejala = $this->request->getVar('kd_gejala');
        
        // Check if Code already exists to prevent duplicates
        $existing = $this->gejalaModel->where('kd_gejala', $kd_gejala)->first();

        if ($existing) {
            session()->setFlashdata('pesan', 'Gagal! Kode Gejala sudah terdaftar.');
            return redirect()->back()->withInput();
        }

        $this->gejalaModel->save([
            'kd_gejala'   => $kd_gejala,
            'nama_gejala' => $this->request->getVar('nama_gejala')
        ]);

        session()->setFlashdata('pesan', 'Data Gejala berhasil ditambahkan.');
        return redirect()->to('/AdminGejala/gejala');
    }

    public function edit($id_gejala)
    {
        $data = [
            'title'  => 'Edit Gejala | SIPAGI',
            'page'   => 'gejala',
            'gejala' => $this->gejalaModel->find($id_gejala)
        ];

        return view('admin/gejala/ubah', $data);
    }

    public function update($id_gejala)
    {
        $this->gejalaModel->save([
            'id_gejala'   => $id_gejala,
            'kd_gejala'   => $this->request->getVar('kd_gejala'),
            'nama_gejala' => $this->request->getVar('nama_gejala')
        ]);

        session()->setFlashdata('pesan', 'Data Gejala berhasil diubah.');
        return redirect()->to('/AdminGejala/gejala');
    }

    public function delete($id_gejala)
    {
        $this->gejalaModel->delete($id_gejala);
        session()->setFlashdata('pesan', 'Data Gejala berhasil dihapus.');
        return redirect()->to('/AdminGejala/gejala');
    }
}