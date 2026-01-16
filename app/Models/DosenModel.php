<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama',
        'email',
        'nidn',
        'password',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
}
