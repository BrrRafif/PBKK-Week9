<?php

namespace App\Database\Seeds;

use App\Models\DosenModel;
use App\Models\JurusanModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;
use App\Models\UserModel;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class DataAwalSeeder extends Seeder
{
    private UserModel $userModel;

    public function run()
    {
        $this->call('JurusanSeeder');

        $this->userModel = new UserModel();
        $jurusanModel    = new JurusanModel();
        $dosenModel      = new DosenModel();
        $mahasiswaModel  = new MahasiswaModel();
        $mkModel         = new MatakuliahModel();
        $krsModel        = new KrsModel();

        $jur = array_column($jurusanModel->findAll(), 'id', 'singkatan');

        $akun = [['Admin', 'admin', 'admin123']];

        $this->userModel->insert([
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'nama'     => 'Administrator',
            'role'     => 'admin',
        ]);

        $dataDosen = [
            'rina'  => ['SI', 'Dr. Rina Kartika, M.Kom.', '1988-03-12', 'rina@kampus.ac.id'],
            'budi'  => ['SI', 'Budi Santoso, M.T.', '1986-08-25', 'budi@kampus.ac.id'],
            'ahmad' => ['TC', 'Ahmad Fauzi, Ph.D.', '1985-07-20', 'ahmad@kampus.ac.id'],
            'dewi'  => ['Tektro', 'Dewi Lestari, M.T.', '1990-11-05', 'dewi@kampus.ac.id'],
        ];
        $dosen = [];
        foreach ($dataDosen as $key => [$singkatan, $nama, $lahir, $email]) {
            $nidn   = $dosenModel->buatNidn($lahir);
            $userId = $this->buatAkun($nidn, $nama, 'dosen');

            $dosenModel->insert([
                'user_id'       => $userId,
                'jurusan_id'    => $jur[$singkatan],
                'nidn'          => $nidn,
                'nama'          => $nama,
                'tanggal_lahir' => $lahir,
                'email'         => $email,
            ]);
            $dosen[$key] = $dosenModel->getInsertID();
            $akun[]      = ["Dosen {$singkatan}", $nidn, $nidn];
        }

        $dataMahasiswa = [
            'andi'  => ['SI', 'Andi Pratama', '2025'],
            'siti'  => ['SI', 'Siti Rahmawati', '2025'],
            'dimas' => ['TC', 'Dimas Saputra', '2025'],
            'rizky' => ['Tektro', 'Rizky Hidayat', '2024'],
        ];
        $mhs = [];
        foreach ($dataMahasiswa as $key => [$singkatan, $nama, $angkatan]) {
            $nrp    = $mahasiswaModel->buatNrp((int) $jur[$singkatan], $angkatan);
            $userId = $this->buatAkun($nrp, $nama, 'mahasiswa');

            $mahasiswaModel->insert([
                'user_id'    => $userId,
                'jurusan_id' => $jur[$singkatan],
                'nrp'        => $nrp,
                'nama'       => $nama,
                'angkatan'   => $angkatan,
            ]);
            $mhs[$key] = $mahasiswaModel->getInsertID();
            $akun[]    = ["Mahasiswa {$singkatan}", $nrp, $nrp];
        }

        $dataMk = [
            'pweb' => ['SI', 'SI2101', 'Pemrograman Web', 3, 3, 'rina', 'Senin', '08:00', '10:30', 'SI-101'],
            'bd'   => ['SI', 'SI2102', 'Basis Data', 3, 3, 'budi', 'Selasa', '10:00', '12:30', 'SI-Lab 2'],
            'ads'  => ['SI', 'SI2103', 'Analisis dan Desain Sistem', 3, 3, 'rina', 'Rabu', '13:00', '15:30', 'SI-102'],
            'stat' => ['SI', 'SI2104', 'Statistika', 3, 3, 'budi', 'Senin', '09:00', '11:30', 'SI-103'],
            'imk'  => ['SI', 'SI2105', 'Interaksi Manusia dan Komputer', 3, 5, 'rina', 'Kamis', '08:00', '10:30', 'SI-104'],
            'sd'   => ['TC', 'IF2101', 'Struktur Data', 4, 3, 'ahmad', 'Senin', '13:00', '16:20', 'IF-105'],
            'so'   => ['TC', 'IF2102', 'Sistem Operasi', 3, 3, 'ahmad', 'Kamis', '08:00', '10:30', 'IF-106'],
            'rl'   => ['Tektro', 'EE2101', 'Rangkaian Listrik', 3, 3, 'dewi', 'Selasa', '08:00', '10:30', 'EE-201'],
        ];
        $mk = [];
        foreach ($dataMk as $key => $m) {
            $mkModel->insert([
                'jurusan_id'  => $jur[$m[0]],
                'kode'        => $m[1],
                'nama'        => $m[2],
                'sks'         => $m[3],
                'semester'    => $m[4],
                'dosen_id'    => $dosen[$m[5]],
                'hari'        => $m[6],
                'jam_mulai'   => $m[7],
                'jam_selesai' => $m[8],
                'ruang'       => $m[9],
            ]);
            $mk[$key] = $mkModel->getInsertID();
        }

        $dataKrs = [
            ['andi', 'pweb', 88],
            ['andi', 'bd', 76],
            ['andi', 'ads', null],
            ['siti', 'pweb', null],
            ['dimas', 'sd', 82],
        ];
        foreach ($dataKrs as [$m, $k, $angka]) {
            $huruf = $bobot = null;
            if ($angka !== null) {
                [$huruf, $bobot] = KrsModel::konversiNilai($angka);
            }
            $krsModel->insert([
                'mahasiswa_id'  => $mhs[$m],
                'matakuliah_id' => $mk[$k],
                'nilai_angka'   => $angka,
                'nilai_huruf'   => $huruf,
                'bobot'         => $bobot,
            ]);
        }

        CLI::write('Akun yang bisa dipakai login:', 'green');
        CLI::table($akun, ['Peran', 'Username', 'Password']);
    }

    private function buatAkun(string $username, string $nama, string $role): int
    {
        $this->userModel->insert([
            'username' => $username,
            'password' => password_hash($username, PASSWORD_DEFAULT),
            'nama'     => $nama,
            'role'     => $role,
        ]);

        return (int) $this->userModel->getInsertID();
    }
}
