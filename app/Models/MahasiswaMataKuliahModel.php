<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaMataKuliahModel extends Model
{
    protected $table      = 'mahasiswa_mata_kuliah';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'mahasiswa_id',
        'mata_kuliah_id',
        'created_at',
    ];
    protected $useTimestamps = true;

    // Cek apakah mahasiswa sudah mengambil mata kuliah
    public function cekSudahAmbil($mahasiswaId, $mataKuliahId)
    {
        return $this->where('mahasiswa_id', $mahasiswaId)
                    ->where('mata_kuliah_id', $mataKuliahId)
                    ->countAllResults() > 0;
    }

    // Ambil mata kuliah yang sudah diambil mahasiswa
    public function getByMahasiswa($mahasiswaId)
    {
        return $this->select('mahasiswa_mata_kuliah.*, mata_kuliah.nama_mk, mata_kuliah.sks, kelas.nama_kelas')
                    ->join('mata_kuliah', 'mata_kuliah.id = mahasiswa_mata_kuliah.mata_kuliah_id')
                    ->join('kelas', 'kelas.id = mata_kuliah.kelas_id', 'left')
                    ->where('mahasiswa_id', $mahasiswaId)
                    ->findAll();
    }

    // Ambil semua mahasiswa yang mengambil mata kuliah tertentu
    public function getByMataKuliah($mataKuliahId)
    {
        return $this->where('mata_kuliah_id', $mataKuliahId)->findAll();
    }
}
