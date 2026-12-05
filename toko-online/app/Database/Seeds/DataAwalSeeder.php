<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            [
                'nama'       => 'Administrator',
                'email'      => 'admin@pasakrimba.test',
                'no_hp'      => null,
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Budi Santoso',
                'email'      => 'budi@pasakrimba.test',
                'no_hp'      => '081234567890',
                'password'   => password_hash('penyewa123', PASSWORD_DEFAULT),
                'role'       => 'penyewa',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Sari Wulandari',
                'email'      => 'sari@pasakrimba.test',
                'no_hp'      => '085712345678',
                'password'   => password_hash('penyewa123', PASSWORD_DEFAULT),
                'role'       => 'penyewa',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $alat = [
            // Tenda
            ['TND-001', 'Tenda Dome', 'tenda', 75000, 5, 'Tenda dome ringan untuk 2 orang, lapisan ganda, tahan hujan ringan.',
            'https://images.pexels.com/photos/35549466/pexels-photo-35549466.jpeg?auto=compress&cs=tinysrgb&w=600&h=450&fit=crop&crop=bottom'],
            ['TND-002', 'Tenda Keluarga', 'tenda', 120000, 2, 'Tenda luas dengan ruang tengah, cocok untuk camping keluarga.',
            'https://plus.unsplash.com/premium_photo-1661432653477-8945d3b87877?w=600&h=450&auto=format&fit=crop&q=60&crop=bottom'],
            ['TND-003', 'Tenda Ultralight', 'tenda', 65000, 4, 'Bobot sekitar 1,2 kg, pas untuk pendaki solo.',
            'https://images.unsplash.com/photo-1643840154458-6d2375f7c5a7?w=600&h=450&auto=format&fit=crop&q=60&crop=bottom'],
            ['TND-005', 'Tenda Gunung 4 Musim', 'tenda', 150000, 2, 'Rangka kokoh dan tahan angin kencang untuk gunung tinggi.',
            'https://images.unsplash.com/photo-1628087236671-6730a5b9d79a?w=600&h=450&auto=format&fit=crop&q=60&crop=bottom'],
            ['TND-006', 'Flysheet 3x4 Meter', 'tenda', 25000, 8, 'Atap tambahan untuk area masak atau berkumpul saat hujan.',
            'https://images.pexels.com/photos/16284703/pexels-photo-16284703.jpeg'],

            // Tidur
            ['TDR-001', 'Sleeping Bag Hangat', 'tidur', 35000, 8, 'Nyaman sampai suhu sekitar 10 derajat Celsius.',
            'https://images.unsplash.com/photo-1518388389348-b60e09ab7627?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['TDR-006', 'Hammock Parasut', 'tidur', 20000, 6, 'Hammock kain parasut lengkap dengan tali webbing.',
            'https://images.unsplash.com/photo-1445307806294-bff7f67ff225?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['TDR-007', 'Bantal Tiup', 'tidur', 7000, 15, 'Bantal angin kecil untuk tidur lebih nyenyak di tenda.',
            'https://images.pexels.com/photos/31443013/pexels-photo-31443013.jpeg'],

            // Masak
            ['MSK-001', 'Kompor Portable + Gas', 'masak', 25000, 4, 'Kompor koper dengan satu kaleng gas butana.',
            'https://plus.unsplash.com/premium_photo-1745622687274-2945383fcd22?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['MSK-002', 'Kompor Lipat Mini', 'masak', 15000, 8, 'Kompor kecil yang dipasang langsung di tabung gas kaleng.',
            'https://images.unsplash.com/photo-1546890948-82b45c9712c2?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['MSK-003', 'Ketel Air 1 Liter', 'masak', 10000, 6, 'Ketel ringan untuk merebus air kopi dan mi instan.',
            'https://images.pexels.com/photos/221445/pexels-photo-221445.jpeg'],
            ['MSK-004', 'Grill Pan Camping', 'masak', 20000, 4, 'Wajan panggang untuk bakar-bakaran di perkemahan.',
            'https://images.pexels.com/photos/30537297/pexels-photo-30537297.jpeg'],

            // Penerangan
            ['PNR-001', 'Headlamp', 'penerangan', 15000, 12, 'Lampu kepala tiga mode, cocok untuk pendakian malam.',
            'https://images.unsplash.com/photo-1517457773273-412ec74a18cd?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['PNR-002', 'Senter', 'penerangan', 10000, 10, 'Senter genggam yang tetap menyala saat hujan.',
            'https://images.unsplash.com/photo-1561916960-dea3b9b0355a?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['PNR-003', 'Lampu Tenda Gantung', 'penerangan', 10000, 12, 'Lampu LED kecil yang digantung di atap tenda.',
            'https://images.unsplash.com/photo-1571800618799-1b569be70930?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],

            // Carrier
            ['CRR-001', 'Carrier 60L', 'carrier', 45000, 6, 'Ransel gunung 60 liter dengan rangka aluminium.',
            'https://images.pexels.com/photos/7969132/pexels-photo-7969132.jpeg'],
            ['CRR-002', 'Carrier 40L', 'carrier', 35000, 6, 'Ukuran sedang untuk pendakian satu sampai dua hari.',
            'https://images.pexels.com/photos/10772002/pexels-photo-10772002.jpeg'],
            ['CRR-003', 'Daypack 20L', 'carrier', 20000, 8, 'Tas kecil untuk summit attack atau hiking satu hari.',
            'https://images.unsplash.com/photo-1569697008488-e88ca8a71a39?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['CRR-004', 'Raincover Carrier', 'carrier', 5000, 15, 'Pelindung tas dari hujan, muat untuk 45 sampai 80 liter.',
            'https://images.unsplash.com/photo-1587646387386-4c4df92c7901?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],

            // Lainnya
            ['LNN-001', 'Trekking Pole (sepasang)', 'lainnya', 10000, 15, 'Tongkat pendakian lipat, sepasang.',
            'https://images.unsplash.com/photo-1750167068812-f23f2edb4edf?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['LNN-002', 'Jaket Gunung Waterproof', 'lainnya', 35000, 6, 'Jaket tahan air dan angin untuk cuaca puncak.',
            'https://images.unsplash.com/photo-1736598734718-daa665cc511c?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['LNN-003', 'Ponco Hujan', 'lainnya', 8000, 15, 'Ponco plastik tebal yang juga menutupi tas.',
            'https://plus.unsplash.com/premium_photo-1664360970485-99ec77c55787?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['LNN-004', 'Kursi Lipat Camping', 'lainnya', 15000, 10, 'Kursi lipat ringan untuk bersantai di perkemahan.',
            'https://images.unsplash.com/photo-1757346086052-b4940a168c3d?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['LNN-005', 'Meja Lipat Camping', 'lainnya', 20000, 4, 'Meja aluminium lipat untuk masak dan makan bersama.',
            'https://images.unsplash.com/photo-1650241144984-4aa84407f259?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
            ['LNN-006', 'Kotak P3K Pendakian', 'lainnya', 10000, 6, 'Perlengkapan pertolongan pertama ukuran ringkas.',
            'https://images.unsplash.com/photo-1734445006214-848226ea7d57?w=1000&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'],
        ];

        $rows = [];
        foreach ($alat as [$kode, $nama, $kategori, $harga, $stok, $deskripsi, $foto]) {
            $rows[] = [
                'kode'           => $kode,
                'nama'           => $nama,
                'kategori'       => $kategori,
                'harga_per_hari' => $harga,
                'stok'           => $stok,
                'deskripsi'      => $deskripsi,
                'foto'           => $foto,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }

        $this->db->table('alat')->insertBatch($rows);
    }
}
