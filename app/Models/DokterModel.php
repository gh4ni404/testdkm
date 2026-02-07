<?php

namespace App\Models;

use CodeIgniter\Model;

class DokterModel extends Model
{
    protected $table            = 'dokter';
    protected $primaryKey       = 'kd_dokter';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kd_dokter', 'nm_dokter', 'id_poli'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'kd_dokter' => 'required|exact_length[4]|is_unique[dokter.kd_dokter]',
        'nm_dokter' => 'required|max_length[255]',
        'id_poli'   => 'required|numeric',
    ];

    protected $validationMessages = [
        'kd_dokter' => [
            'required'     => 'Kode Dokter harus diisi',
            'exact_length' => 'Kode Dokter harus 4 karakter (contoh: D001)',
            'is_unique'    => 'Kode Dokter sudah terdaftar',
        ],
        'nm_dokter' => [
            'required' => 'Nama Dokter harus diisi',
        ],
        'id_poli' => [
            'required' => 'Poli harus dipilih',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Get dokter dengan poli
    public function getDokterWithPoli($kd_dokter = null)
    {
        $builder = $this->db->table('dokter d')
            ->select('d.*, p.nm_poli')
            ->join('poli p', 'd.id_poli = p.id_poli', 'left');

        if ($kd_dokter) {
            $builder->where('d.kd_dokter', $kd_dokter);
            return $builder->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }
}
