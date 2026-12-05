<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateKrs extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mahasiswa_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'matakuliah_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nilai_angka'   => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_huruf'   => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'bobot'         => ['type' => 'DECIMAL', 'constraint' => '3,2', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['mahasiswa_id', 'matakuliah_id']);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('matakuliah_id', 'matakuliah', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('krs');
    }

    public function down()
    {
        $this->forge->dropTable('krs');
    }
}
