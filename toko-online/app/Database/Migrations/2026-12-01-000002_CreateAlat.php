<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAlat extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'kode'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'kategori'      => ['type' => 'ENUM', 'constraint' => ['tenda', 'tidur', 'masak', 'penerangan', 'carrier', 'lainnya'], 'default' => 'lainnya'],
            'deskripsi'     => ['type' => 'TEXT', 'null' => true],
            'harga_per_hari' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'stok'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'foto'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->createTable('alat');
    }

    public function down(): void
    {
        $this->forge->dropTable('alat', true);
    }
}
