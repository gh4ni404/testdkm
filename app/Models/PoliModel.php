<?php

namespace App\Models;

use CodeIgniter\Model;

class PoliModel extends Model
{
    protected $table            = 'poli';
    protected $primaryKey       = 'id_poli';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nm_poli'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nm_poli' => 'required|max_length[255]',
    ];

    protected $validationMessages = [
        'nm_poli' => [
            'required' => 'Nama Poli harus diisi',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
