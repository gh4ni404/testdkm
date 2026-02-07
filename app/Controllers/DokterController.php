<?php

namespace App\Controllers;

use App\Models\DokterModel;
use App\Models\PoliModel;

class DokterController extends BaseController
{
    protected $dokterModel;
    protected $poliModel;

    public function __construct()
    {
        $this->dokterModel = new DokterModel();
        $this->poliModel = new PoliModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Data Dokter',
            'dokter' => $this->dokterModel->getDokterWithPoli()
        ];

        return view('dokter/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Dokter',
            'poli'       => $this->poliModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('dokter/create', $data);
    }

    public function store()
    {
        if (!$this->validate($this->dokterModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->dokterModel->save([
            'kd_dokter' => $this->request->getPost('kd_dokter'),
            'nm_dokter' => $this->request->getPost('nm_dokter'),
            'id_poli'   => $this->request->getPost('id_poli'),
        ]);

        return redirect()->to('/dokter')->with('success', 'Dokter berhasil ditambahkan');
    }

    public function edit($kd_dokter)
    {
        $dokter = $this->dokterModel->find($kd_dokter);

        if (!$dokter) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Dokter tidak ditemukan');
        }

        $data = [
            'title'      => 'Edit Dokter',
            'dokter'     => $dokter,
            'poli'       => $this->poliModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('dokter/edit', $data);
    }

    public function update($kd_dokter)
    {
        $rules = [
            'nm_dokter' => 'required|max_length[255]',
            'id_poli'   => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->dokterModel->update($kd_dokter, [
            'nm_dokter' => $this->request->getPost('nm_dokter'),
            'id_poli'   => $this->request->getPost('id_poli'),
        ]);

        return redirect()->to('/dokter')->with('success', 'Dokter berhasil diupdate');
    }

    public function delete($kd_dokter)
    {
        $this->dokterModel->delete($kd_dokter);
        return redirect()->to('/dokter')->with('success', 'Dokter berhasil dihapus');
    }
}
