<?php

namespace App\Models;

use CodeIgniter\Model;

class PeriksaPasienModel extends Model
{
    protected $table            = 'periksa_pasien';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['no_rekam_medis', 'kd_dokter', 'ket_diagnosa'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'no_rekam_medis' => 'required',
        'kd_dokter'      => 'required',
        'ket_diagnosa'   => 'required',
    ];

    protected $validationMessages = [
        'no_rekam_medis' => [
            'required' => 'Nomor Rekam Medis harus diisi',
        ],
        'kd_dokter' => [
            'required' => 'Dokter harus dipilih',
        ],
        'ket_diagnosa' => [
            'required' => 'Keterangan Diagnosa harus diisi',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Query 1: JOIN semua tabel - tampilkan data lengkap pasien
    public function getAllPasienData($filters = [])
    {
        $builder = $this->db->table('pasien p')
            ->select('p.no_rekam_medis, p.nama_pasien, p.NIK, 
                      r.no_registrasi, r.tgl_registrasi,
                      po.nm_poli, d.kd_dokter, d.nm_dokter, 
                      pr.ket_diagnosa')
            ->join('registrasi_pasien r', 'p.no_rekam_medis = r.no_rekam_medis', 'left')
            ->join('poli po', 'r.id_poli_tujuan = po.id_poli', 'left')
            ->join('periksa_pasien pr', 'p.no_rekam_medis = pr.no_rekam_medis', 'left')
            ->join('dokter d', 'pr.kd_dokter = d.kd_dokter', 'left');

        // Filter berdasarkan range tanggal
        if (!empty($filters['tgl_dari']) && !empty($filters['tgl_sampai'])) {
            $builder->where('r.tgl_registrasi >=', $filters['tgl_dari'])
                    ->where('r.tgl_registrasi <=', $filters['tgl_sampai']);
        }

        // Filter berdasarkan nama pasien
        if (!empty($filters['nama_pasien'])) {
            $builder->like('p.nama_pasien', $filters['nama_pasien']);
        }

        // Filter berdasarkan nama dokter
        if (!empty($filters['nama_dokter'])) {
            $builder->like('d.nm_dokter', $filters['nama_dokter']);
        }

        return $builder->get()->getResultArray();
    }

    // Query 3 & 4: Jumlah pasien per dokter dengan filter
    public function getJumlahPasienPerDokter($filters = [])
    {
        $builder = $this->db->table('periksa_pasien pr')
            ->select('d.kd_dokter, d.nm_dokter, po.nm_poli, COUNT(DISTINCT pr.no_rekam_medis) as jumlah_pasien')
            ->join('dokter d', 'pr.kd_dokter = d.kd_dokter', 'left')
            ->join('poli po', 'd.id_poli = po.id_poli', 'left')
            ->groupBy('d.kd_dokter, d.nm_dokter, po.nm_poli');

        // Jika ada filter tanggal, perlu JOIN dengan registrasi_pasien
        if (!empty($filters['tgl_dari']) || !empty($filters['tgl_sampai'])) {
            $builder->join('registrasi_pasien r', 'pr.no_rekam_medis = r.no_rekam_medis', 'left');
            
            if (!empty($filters['tgl_dari']) && !empty($filters['tgl_sampai'])) {
                $builder->where('r.tgl_registrasi >=', $filters['tgl_dari'])
                        ->where('r.tgl_registrasi <=', $filters['tgl_sampai']);
            }
        }

        // Filter berdasarkan nama dokter
        if (!empty($filters['nama_dokter'])) {
            $builder->like('d.nm_dokter', $filters['nama_dokter']);
        }

        return $builder->get()->getResultArray();
    }
}
