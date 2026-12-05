<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('jurusan')->insertBatch([
            ['kode' => '22', 'singkatan' => 'Tektro', 'nama' => 'Teknik Elektro'],
            ['kode' => '23', 'singkatan' => 'TB',     'nama' => 'Teknik Biomedik'],
            ['kode' => '24', 'singkatan' => 'Tekkom', 'nama' => 'Teknik Komputer'],
            ['kode' => '25', 'singkatan' => 'TC',     'nama' => 'Teknik Informatika'],
            ['kode' => '26', 'singkatan' => 'SI',     'nama' => 'Sistem Informasi'],
            ['kode' => '27', 'singkatan' => 'IT',     'nama' => 'Teknologi Informasi'],
        ]);
    }
}
