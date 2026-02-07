<?php

namespace App\Controllers;

use App\Models\PeriksaPasienModel;
use App\Models\PasienModel;
use App\Models\DokterModel;

class PeriksaController extends BaseController
{
    protected $periksaModel;
    protected $pasienModel;
    protected $dokterModel;

    public function __construct()
    {
        $this->periksaModel = new PeriksaPasienModel();
        $this->pasienModel = new PasienModel();
        $this->dokterModel = new DokterModel();
    }

    public function index()
    {
        $filters = [
            'tgl_dari'     => $this->request->getGet('tgl_dari'),
            'tgl_sampai'   => $this->request->getGet('tgl_sampai'),
            'nama_pasien'  => $this->request->getGet('nama_pasien'),
            'nama_dokter'  => $this->request->getGet('nama_dokter'),
        ];

        $filters = array_filter($filters);

        $data = [
            'title'   => 'Data Pemeriksaan Pasien',
            'periksa' => $this->periksaModel->getAllPasienData($filters),
            'filters' => $filters
        ];

        return view('periksa/index', $data);
    }

    public function statistik()
    {
        $filters = [
            'tgl_dari'     => $this->request->getGet('tgl_dari'),
            'tgl_sampai'   => $this->request->getGet('tgl_sampai'),
            'nama_dokter'  => $this->request->getGet('nama_dokter'),
        ];

        $filters = array_filter($filters);

        $data = [
            'title'     => 'Statistik Pasien Per Dokter',
            'statistik' => $this->periksaModel->getJumlahPasienPerDokter($filters),
            'filters'   => $filters
        ];

        return view('periksa/statistik', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Data Pemeriksaan',
            'pasien'     => $this->pasienModel->findAll(),
            'dokter'     => $this->dokterModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('periksa/create', $data);
    }

    public function store()
    {
        if (!$this->validate($this->periksaModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->periksaModel->save([
            'no_rekam_medis' => $this->request->getPost('no_rekam_medis'),
            'kd_dokter'      => $this->request->getPost('kd_dokter'),
            'ket_diagnosa'   => $this->request->getPost('ket_diagnosa'),
        ]);

        return redirect()->to('/periksa')->with('success', 'Data pemeriksaan berhasil ditambahkan');
    }

    public function delete($id)
    {
        $this->periksaModel->delete($id);
        return redirect()->to('/periksa')->with('success', 'Data pemeriksaan berhasil dihapus');
    }
}
