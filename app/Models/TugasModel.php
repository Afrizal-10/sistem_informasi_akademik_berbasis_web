<?php

namespace App\Models;

use CodeIgniter\Model;

class TugasModel extends Model
{
    protected $table      = 'tugas';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'mata_kuliah_id',
        'judul',
        'deskripsi',
        'deadline',
        'file',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;

    // Ambil semua tugas beserta nama mata kuliah
    public function getByDosen($dosenId)
    {
        return $this->select('tugas.*, mata_kuliah.nama_mk')
                    ->join('mata_kuliah', 'mata_kuliah.id = tugas.mata_kuliah_id')
                    ->where('mata_kuliah.dosen_id', $dosenId)
                    ->findAll();
    }

    // Hitung semua tugas milik dosen
    public function countByDosen($dosenId)
    {
        return $this->join('mata_kuliah', 'mata_kuliah.id = tugas.mata_kuliah_id')
                    ->where('mata_kuliah.dosen_id', $dosenId)
                    ->countAllResults();
    }
}


