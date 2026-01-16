<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMahasiswaMataKuliah extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'mahasiswa_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => false,
            ],
            'mata_kuliah_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
            ],
        ]);

        // Menambahkan primary key
        $this->forge->addKey('id', true);

        // Menambahkan index untuk mahasiswa_id dan mata_kuliah_id
        $this->forge->addKey('mahasiswa_id');
        $this->forge->addKey('mata_kuliah_id');

        // Membuat tabel
        $this->forge->createTable('mahasiswa_mata_kuliah');
    }

    public function down()
    {
        $this->forge->dropTable('mahasiswa_mata_kuliah');
    }
}
