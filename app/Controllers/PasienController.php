<?php

namespace App\Controllers;

use App\Models\PasienModel;

class PasienController extends BaseController
{
    protected $pasienModel;

    public function __construct()
    {
        $this->pasienModel = new PasienModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Data Pasien',
            'pasien'  => $this->pasienModel->findAll()
        ];

        return view('pasien/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Pasien',
            'validation' => \Config\Services::validation()
        ];

        return view('pasien/create', $data);
    }

    public function store()
    {
        if (!$this->validate($this->pasienModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pasienModel->save([
            'no_rekam_medis' => $this->request->getPost('no_rekam_medis'),
            'nama_pasien'    => $this->request->getPost('nama_pasien'),
            'NIK'            => $this->request->getPost('NIK'),
        ]);

        return redirect()->to('/pasien')->with('success', 'Pasien berhasil ditambahkan');
    }

    public function edit($no_rekam_medis)
    {
        $pasien = $this->pasienModel->find($no_rekam_medis);

        if (!$pasien) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pasien tidak ditemukan');
        }

        $data = [
            'title'      => 'Edit Pasien',
            'pasien'     => $pasien,
            'validation' => \Config\Services::validation()
        ];

        return view('pasien/edit', $data);
    }

    public function update($no_rekam_medis)
    {
        $rules = [
            'nama_pasien' => 'required|max_length[255]',
            'NIK'         => 'required|exact_length[16]|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pasienModel->update($no_rekam_medis, [
            'nama_pasien' => $this->request->getPost('nama_pasien'),
            'NIK'         => $this->request->getPost('NIK'),
        ]);

        return redirect()->to('/pasien')->with('success', 'Pasien berhasil diupdate');
    }

    public function delete($no_rekam_medis)
    {
        $this->pasienModel->delete($no_rekam_medis);
        return redirect()->to('/pasien')->with('success', 'Pasien berhasil dihapus');
    }
}
