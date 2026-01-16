<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nama',
        'email',
        'password',
        'role',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;

    // Menghitung jumlah user berdasarkan role
    public function countByRole($role)
    {
        return $this->where('role', $role)->countAllResults();
    }

    // Mengambil semua user berdasarkan role
    public function getByRole($role)
    {
        return $this->where('role', $role)->findAll();
    }
}
