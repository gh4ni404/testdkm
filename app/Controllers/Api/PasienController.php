<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\PeriksaPasienModel;

class PasienController extends ResourceController
{
    protected $modelName = 'App\Models\PasienModel';
    protected $format    = 'json';

    /**
     * Query 1 & 2: Menampilkan data pasien dengan JOIN semua tabel
     * Mendukung filter: tgl_dari, tgl_sampai, nama_pasien, nama_dokter
     * 
     * Endpoint: GET /api/pasien
     * 
     * Query Parameters:
     * - tgl_dari: Filter tanggal mulai (format: Y-m-d)
     * - tgl_sampai: Filter tanggal akhir (format: Y-m-d)
     * - nama_pasien: Filter berdasarkan nama pasien (partial match)
     * - nama_dokter: Filter berdasarkan nama dokter (partial match)
     * 
     * Example: /api/pasien?tgl_dari=2024-01-01&tgl_sampai=2024-12-31&nama_pasien=iwan
     */
    public function index()
    {
        $periksaModel = new PeriksaPasienModel();
        
        // Ambil filter dari query string
        $filters = [
            'tgl_dari'     => $this->request->getGet('tgl_dari'),
            'tgl_sampai'   => $this->request->getGet('tgl_sampai'),
            'nama_pasien'  => $this->request->getGet('nama_pasien'),
            'nama_dokter'  => $this->request->getGet('nama_dokter'),
        ];

        // Hapus filter yang kosong
        $filters = array_filter($filters);

        $data = $periksaModel->getAllPasienData($filters);

        return $this->respond([
            'status'  => 200,
            'message' => 'Data pasien berhasil diambil',
            'data'    => $data,
            'filters' => $filters,
            'total'   => count($data)
        ]);
    }

    /**
     * Query 3 & 4: Menampilkan jumlah pasien per dokter
     * Mendukung filter: tgl_dari, tgl_sampai, nama_dokter
     * 
     * Endpoint: GET /api/pasien/statistik-dokter
     */
    public function statistikDokter()
    {
        $periksaModel = new PeriksaPasienModel();
        
        // Ambil filter dari query string
        $filters = [
            'tgl_dari'     => $this->request->getGet('tgl_dari'),
            'tgl_sampai'   => $this->request->getGet('tgl_sampai'),
            'nama_dokter'  => $this->request->getGet('nama_dokter'),
        ];

        // Hapus filter yang kosong
        $filters = array_filter($filters);

        $data = $periksaModel->getJumlahPasienPerDokter($filters);

        return $this->respond([
            'status'  => 200,
            'message' => 'Statistik pasien per dokter berhasil diambil',
            'data'    => $data,
            'filters' => $filters,
            'total_dokter' => count($data)
        ]);
    }

    /**
     * Menampilkan detail pasien berdasarkan no_rekam_medis
     * 
     * Endpoint: GET /api/pasien/{no_rekam_medis}
     */
    public function show($no_rekam_medis = null)
    {
        $data = $this->model->find($no_rekam_medis);

        if (!$data) {
            return $this->failNotFound('Pasien dengan No. Rekam Medis ' . $no_rekam_medis . ' tidak ditemukan');
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Data pasien ditemukan',
            'data'    => $data
        ]);
    }

    /**
     * Menambah pasien baru
     * 
     * Endpoint: POST /api/pasien
     * Body (JSON):
     * {
     *   "no_rekam_medis": "01",
     *   "nama_pasien": "John Doe",
     *   "NIK": "1234567890123456"
     * }
     */
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$this->model->save($data)) {
            return $this->fail($this->model->errors());
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Pasien berhasil ditambahkan',
            'data'    => $data
        ]);
    }

    /**
     * Update data pasien
     * 
     * Endpoint: PUT /api/pasien/{no_rekam_medis}
     */
    public function update($no_rekam_medis = null)
    {
        $data = $this->request->getJSON(true);
        
        if (!$this->model->find($no_rekam_medis)) {
            return $this->failNotFound('Pasien tidak ditemukan');
        }

        if (!$this->model->update($no_rekam_medis, $data)) {
            return $this->fail($this->model->errors());
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Data pasien berhasil diupdate',
            'data'    => $data
        ]);
    }

    /**
     * Hapus pasien
     * 
     * Endpoint: DELETE /api/pasien/{no_rekam_medis}
     */
    public function delete($no_rekam_medis = null)
    {
        if (!$this->model->find($no_rekam_medis)) {
            return $this->failNotFound('Pasien tidak ditemukan');
        }

        $this->model->delete($no_rekam_medis);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => 'Pasien berhasil dihapus'
        ]);
    }
}
