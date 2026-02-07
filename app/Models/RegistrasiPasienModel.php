<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistrasiPasienModel extends Model
{
    protected $table            = 'registrasi_pasien';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['no_rekam_medis', 'no_registrasi', 'id_poli_tujuan', 'tgl_registrasi'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'no_rekam_medis' => 'required',
        'no_registrasi'  => 'required|max_length[3]',
        'id_poli_tujuan' => 'required|numeric',
        'tgl_registrasi' => 'required|valid_date',
    ];

    protected $validationMessages = [
        'no_rekam_medis' => [
            'required' => 'Nomor Rekam Medis harus diisi',
        ],
        'no_registrasi' => [
            'required' => 'Nomor Registrasi harus diisi',
        ],
        'id_poli_tujuan' => [
            'required' => 'Poli Tujuan harus dipilih',
        ],
        'tgl_registrasi' => [
            'required'   => 'Tanggal Registrasi harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Generate nomor antrian
    public function generateNoRegistrasi($tgl_registrasi, $id_poli)
    {
        $lastNo = $this->where('tgl_registrasi', $tgl_registrasi)
                       ->where('id_poli_tujuan', $id_poli)
                       ->orderBy('no_registrasi', 'DESC')
                       ->first();

        if ($lastNo) {
            $nextNo = intval($lastNo['no_registrasi']) + 1;
        } else {
            $nextNo = 1;
        }

        return str_pad($nextNo, 3, '0', STR_PAD_LEFT);
    }

    // Get registrasi dengan relasi lengkap
    public function getRegistrasiWithRelations($id = null)
    {
        $builder = $this->db->table('registrasi_pasien r')
            ->select('r.*, p.nama_pasien, p.NIK, po.nm_poli')
            ->join('pasien p', 'r.no_rekam_medis = p.no_rekam_medis', 'left')
            ->join('poli po', 'r.id_poli_tujuan = po.id_poli', 'left');

        if ($id) {
            $builder->where('r.id', $id);
            return $builder->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }
}
