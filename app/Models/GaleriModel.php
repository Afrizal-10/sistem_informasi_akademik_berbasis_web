<?php

namespace App\Models;
use CodeIgniter\Model;

class GaleriModel extends Model
{
    protected $table      = 'galeri';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'mahasiswa_id', 
        'judul', 
        'foto',
        'created_at',
        'updated_at'];
    protected $useTimestamps = true;

    // Ambil semua galeri (admin)
    public function getAllWithMahasiswa()
    {
        return $this->select('galeri.*, mahasiswa.nama AS nama_mahasiswa, mahasiswa.npm, mahasiswa.angkatan')
                ->join('mahasiswa', 'mahasiswa.id = galeri.mahasiswa_id')
                ->orderBy('galeri.created_at', 'DESC')
                ->findAll();
    }

    // Ambil galeri khusus mahasiswa
    public function getGaleriByMahasiswa($mahasiswa_id)
    {
        return $this->select('galeri.*, mahasiswa.nama AS nama_mahasiswa, mahasiswa.npm, mahasiswa.angkatan')
                ->join('mahasiswa', 'mahasiswa.id = galeri.mahasiswa_id')
                ->where('galeri.mahasiswa_id', $mahasiswa_id)
                ->orderBy('galeri.created_at', 'DESC')
                ->findAll();
    }

}
