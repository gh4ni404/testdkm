<?php

namespace App\Models;

use CodeIgniter\Model;

class PasienModel extends Model
{
    protected $table            = 'pasien';
    protected $primaryKey       = 'no_rekam_medis';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['no_rekam_medis', 'nama_pasien', 'NIK'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'no_rekam_medis' => 'required|is_unique[pasien.no_rekam_medis]',
        'nama_pasien'    => 'required|max_length[255]',
        'NIK'            => 'required|exact_length[16]|numeric',
    ];

    protected $validationMessages = [
        'no_rekam_medis' => [
            'required'  => 'Nomor Rekam Medis harus diisi',
            'is_unique' => 'Nomor Rekam Medis sudah terdaftar',
        ],
        'nama_pasien' => [
            'required' => 'Nama Pasien harus diisi',
        ],
        'NIK' => [
            'required'     => 'NIK harus diisi',
            'exact_length' => 'NIK harus 16 digit',
            'numeric'      => 'NIK harus berupa angka',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Get pasien dengan relasi
    public function getPasienWithRelations($no_rekam_medis = null)
    {
        $builder = $this->db->table('pasien p')
            ->select('p.*, r.no_registrasi, r.tgl_registrasi, 
                      po.nm_poli, d.nm_dokter, pr.ket_diagnosa')
            ->join('registrasi_pasien r', 'p.no_rekam_medis = r.no_rekam_medis', 'left')
            ->join('poli po', 'r.id_poli_tujuan = po.id_poli', 'left')
            ->join('periksa_pasien pr', 'p.no_rekam_medis = pr.no_rekam_medis', 'left')
            ->join('dokter d', 'pr.kd_dokter = d.kd_dokter', 'left');

        if ($no_rekam_medis) {
            $builder->where('p.no_rekam_medis', $no_rekam_medis);
            return $builder->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }
}
