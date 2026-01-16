<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table      = 'kelas';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nama_kelas',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;

    // Ambil semua kelas
    public function getAll()
    {
        return $this->findAll();
    }
}
