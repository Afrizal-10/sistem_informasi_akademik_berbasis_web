<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengumpulan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'tugas_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'mahasiswa_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'file_tugas' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'nilai' => [
                'type' => 'INT',
                'null' => true,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'waktu_upload' => [
                'type' => 'DATETIME',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addForeignKey('tugas_id', 'tugas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey(
            'mahasiswa_id',
            'mahasiswa',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('pengumpulan');
    }

    public function down()
    {
        $this->forge->dropTable('pengumpulan');
    }
}
