<?php

namespace App\Controllers;

use App\Models\PasienModel;
use App\Models\DokterModel;
use App\Models\PoliModel;
use App\Models\RegistrasiPasienModel;
use App\Models\PeriksaPasienModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $pasienModel = new PasienModel();
        $dokterModel = new DokterModel();
        $poliModel = new PoliModel();
        $registrasiModel = new RegistrasiPasienModel();
        $periksaModel = new PeriksaPasienModel();

        $data = [
            'title'             => 'Dashboard Poliklinik',
            'total_pasien'      => $pasienModel->countAll(),
            'total_dokter'      => $dokterModel->countAll(),
            'total_poli'        => $poliModel->countAll(),
            'total_registrasi'  => $registrasiModel->countAll(),
            'total_periksa'     => $periksaModel->countAll(),
            'recent_registrasi' => $registrasiModel->getRegistrasiWithRelations(),
            'statistik_dokter'  => $periksaModel->getJumlahPasienPerDokter([])
        ];

        return view('dashboard', $data);
    }
}
