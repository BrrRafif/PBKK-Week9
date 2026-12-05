<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateMatakuliah extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'jurusan_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kode'        => ['type' => 'VARCHAR', 'constraint' => 10],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'sks'         => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true],
            'semester'    => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true],
            'dosen_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'hari'        => ['type' => 'ENUM', 'constraint' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'], 'null' => true],
            'jam_mulai'   => ['type' => 'TIME', 'null' => true],
            'jam_selesai' => ['type' => 'TIME', 'null' => true],
            'ruang'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->addForeignKey('jurusan_id', 'jurusan', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('dosen_id', 'dosen', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('matakuliah');
    }

    public function down()
    {
        $this->forge->dropTable('matakuliah');
    }
}
