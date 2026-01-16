<?php

namespace App\Models;

use CodeIgniter\Model;

class PengumpulanModel extends Model
{
    protected $table      = 'pengumpulan';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'tugas_id',
        'mahasiswa_id',
        'file_tugas',
        'nilai',
        'catatan',
        'waktu_upload',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;

    // Pengumpulan + mahasiswa
    public function getWithRelation()
    {
        return $this->select('pengumpulan.*, users.nama AS nama_mahasiswa, tugas.judul')
                    ->join('users', 'users.id = pengumpulan.mahasiswa_id')
                    ->join('tugas', 'tugas.id = pengumpulan.tugas_id')
                    ->findAll();
    }

    // Pengumpulan berdasarkan mahasiswa
    public function getByMahasiswa($mahasiswaId)
    {
        return $this->where('mahasiswa_id', $mahasiswaId)->findAll();
    }
}
