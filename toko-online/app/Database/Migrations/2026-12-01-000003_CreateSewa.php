<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSewa extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'kode'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'user_id'     => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'tgl_ambil'   => ['type' => 'DATE'],
            'tgl_kembali' => ['type' => 'DATE'],
            'lama_hari'   => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'total'       => ['type' => 'INT', 'constraint' => 12, 'unsigned' => true],
            'status'      => [
                'type'       => 'ENUM',
                'constraint' => ['menunggu_pembayaran', 'menunggu_verifikasi', 'disewa', 'selesai', 'batal'],
                'default'    => 'menunggu_pembayaran',
            ],
            'bukti'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->addKey('user_id');
        $this->forge->addKey(['tgl_ambil', 'tgl_kembali']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('sewa');
    }

    public function down(): void
    {
        $this->forge->dropTable('sewa', true);
    }
}
