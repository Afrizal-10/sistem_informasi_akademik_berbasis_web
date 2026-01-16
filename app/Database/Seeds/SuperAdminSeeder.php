<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'nama'            => 'Super Admin',
            'email'           => 'superadmin@gmail.com',
            'nomor_identitas' => null,
            'password'        => password_hash('superadmin123', PASSWORD_DEFAULT),
            'role'            => 'super_admin',
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ];

        $this->db->table('users')->insert($data);
    }
}
