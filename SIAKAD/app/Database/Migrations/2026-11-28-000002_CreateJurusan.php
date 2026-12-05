<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateJurusan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode'      => ['type' => 'CHAR', 'constraint' => 2],
            'singkatan' => ['type' => 'VARCHAR', 'constraint' => 10],
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 100],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->createTable('jurusan');
    }

    public function down()
    {
        $this->forge->dropTable('jurusan');
    }
}
