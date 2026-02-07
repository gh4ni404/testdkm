<?php

namespace App\Controllers;

use App\Models\RegistrasiPasienModel;
use App\Models\PasienModel;
use App\Models\PoliModel;

class RegistrasiController extends BaseController
{
    protected $registrasiModel;
    protected $pasienModel;
    protected $poliModel;

    public function __construct()
    {
        $this->registrasiModel = new RegistrasiPasienModel();
        $this->pasienModel = new PasienModel();
        $this->poliModel = new PoliModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Data Registrasi Pasien',
            'registrasi' => $this->registrasiModel->getRegistrasiWithRelations()
        ];

        return view('registrasi/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Registrasi Pasien',
            'pasien'     => $this->pasienModel->findAll(),
            'poli'       => $this->poliModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('registrasi/create', $data);
    }

    public function store()
    {
        $tgl_registrasi = $this->request->getPost('tgl_registrasi');
        $id_poli_tujuan = $this->request->getPost('id_poli_tujuan');
        
        // Generate nomor registrasi otomatis
        $no_registrasi = $this->registrasiModel->generateNoRegistrasi($tgl_registrasi, $id_poli_tujuan);

        $data = [
            'no_rekam_medis' => $this->request->getPost('no_rekam_medis'),
            'no_registrasi'  => $no_registrasi,
            'id_poli_tujuan' => $id_poli_tujuan,
            'tgl_registrasi' => $tgl_registrasi,
        ];

        if (!$this->registrasiModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->registrasiModel->errors());
        }

        return redirect()->to('/registrasi')->with('success', 'Registrasi berhasil dengan nomor antrian: ' . $no_registrasi);
    }

    public function delete($id)
    {
        $this->registrasiModel->delete($id);
        return redirect()->to('/registrasi')->with('success', 'Registrasi berhasil dihapus');
    }
}
