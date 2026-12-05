<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateMahasiswa extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jurusan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nrp'        => ['type' => 'CHAR', 'constraint' => 10],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'angkatan'   => ['type' => 'CHAR', 'constraint' => 4],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nrp');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('jurusan_id', 'jurusan', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('mahasiswa');
    }

    public function down()
    {
        $this->forge->dropTable('mahasiswa');
    }
}
