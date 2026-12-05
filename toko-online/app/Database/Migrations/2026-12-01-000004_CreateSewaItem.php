<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSewaItem extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'sewa_id'        => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'alat_id'        => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'qty'            => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'harga_per_hari' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'subtotal'       => ['type' => 'INT', 'constraint' => 12, 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('alat_id');
        $this->forge->addForeignKey('sewa_id', 'sewa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('alat_id', 'alat', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('sewa_item');
    }

    public function down(): void
    {
        $this->forge->dropTable('sewa_item', true);
    }
}
