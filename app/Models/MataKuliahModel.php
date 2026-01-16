<?php

namespace App\Models;

use CodeIgniter\Model;

class MataKuliahModel extends Model
{
    protected $table      = 'mata_kuliah';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nama_mk',
        'sks',
        'dosen_id',
        'kelas_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;

    /**
     * Ambil semua mata kuliah dengan info dosen & kelas (untuk admin/super admin)
     */
    public function getWithRelation()
{
    return $this->select('
            mata_kuliah.*,
            dosen.nama AS nama_dosen,
            kelas.nama_kelas
        ')
        ->join('dosen', 'dosen.id = mata_kuliah.dosen_id', 'left')
        ->join('kelas', 'kelas.id = mata_kuliah.kelas_id', 'left')
        ->findAll();
}


    /**
     * Ambil mata kuliah berdasarkan dosen (untuk dashboard dosen)
     */
    public function getByDosen($dosenId)
    {
        if (!$dosenId) return [];

        return $this->select('mata_kuliah.*, kelas.nama_kelas')
                    ->join('kelas', 'kelas.id = mata_kuliah.kelas_id', 'left')
                    ->where('dosen_id', $dosenId)
                    ->findAll();
    }
    public function getAll()
    {
        return $this->findAll();
    }
}
