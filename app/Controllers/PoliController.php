<?php

namespace App\Controllers;

use App\Models\PoliModel;

class PoliController extends BaseController
{
    protected $poliModel;

    public function __construct()
    {
        $this->poliModel = new PoliModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Poli',
            'poli'  => $this->poliModel->findAll()
        ];

        return view('poli/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Poli',
            'validation' => \Config\Services::validation()
        ];

        return view('poli/create', $data);
    }

    public function store()
    {
        if (!$this->validate($this->poliModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->poliModel->save([
            'nm_poli' => $this->request->getPost('nm_poli'),
        ]);

        return redirect()->to('/poli')->with('success', 'Poli berhasil ditambahkan');
    }

    public function edit($id)
    {
        $poli = $this->poliModel->find($id);

        if (!$poli) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Poli tidak ditemukan');
        }

        $data = [
            'title'      => 'Edit Poli',
            'poli'       => $poli,
            'validation' => \Config\Services::validation()
        ];

        return view('poli/edit', $data);
    }

    public function update($id)
    {
        if (!$this->validate($this->poliModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->poliModel->update($id, [
            'nm_poli' => $this->request->getPost('nm_poli'),
        ]);

        return redirect()->to('/poli')->with('success', 'Poli berhasil diupdate');
    }

    public function delete($id)
    {
        $this->poliModel->delete($id);
        return redirect()->to('/poli')->with('success', 'Poli berhasil dihapus');
    }
}
