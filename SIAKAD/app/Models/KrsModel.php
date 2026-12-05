<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table         = 'krs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['mahasiswa_id', 'matakuliah_id', 'nilai_angka', 'nilai_huruf', 'bobot'];
    protected $useTimestamps = true;

    /**
     * Daftar mata kuliah yang diambil seorang mahasiswa, lengkap dengan jadwal dan dosen.
     */
    public function krsMahasiswa(int $mahasiswaId): array
    {
        return $this->select('krs.*, matakuliah.kode, matakuliah.nama AS nama_mk, matakuliah.sks, matakuliah.semester,
                matakuliah.hari, matakuliah.jam_mulai, matakuliah.jam_selesai, matakuliah.ruang, dosen.nama AS nama_dosen')
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->join('dosen', 'dosen.id = matakuliah.dosen_id', 'left')
            ->where('krs.mahasiswa_id', $mahasiswaId)
            ->orderBy("FIELD(matakuliah.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')", '', false)
            ->orderBy('matakuliah.jam_mulai', 'ASC')
            ->findAll();
    }

    /**
     * Ringkasan studi mahasiswa: IPK, SKS lulus, dan total SKS yang diambil.
     * IPK = jumlah (bobot x sks) / jumlah sks, hanya dari mata kuliah yang sudah dinilai.
     */
    public function ringkasan(int $mahasiswaId): array
    {
        $rows = $this->select('krs.nilai_huruf, krs.bobot, matakuliah.sks')
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->where('krs.mahasiswa_id', $mahasiswaId)
            ->findAll();

        $totalSks   = 0;
        $sksDinilai = 0;
        $sksLulus   = 0;
        $totalMutu  = 0;

        foreach ($rows as $r) {
            $totalSks += $r['sks'];

            if ($r['nilai_huruf'] !== null) {
                $sksDinilai += $r['sks'];
                $totalMutu  += $r['bobot'] * $r['sks'];

                if ($r['nilai_huruf'] !== 'E') {
                    $sksLulus += $r['sks'];
                }
            }
        }

        return [
            'ipk'         => $sksDinilai > 0 ? round($totalMutu / $sksDinilai, 2) : 0,
            'sks_lulus'   => $sksLulus,
            'sks_total'   => $totalSks,
            'jml_mk'      => count($rows),
            'sks_dinilai' => $sksDinilai,
            'total_mutu'  => $totalMutu,
        ];
    }

    /**
     * Data transkrip: semua mata kuliah yang diambil, diurutkan per semester.
     */
    public function transkrip(int $mahasiswaId): array
    {
        return $this->select('krs.*, matakuliah.kode, matakuliah.nama AS nama_mk, matakuliah.sks, matakuliah.semester')
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->where('krs.mahasiswa_id', $mahasiswaId)
            ->orderBy('matakuliah.semester', 'ASC')
            ->orderBy('matakuliah.kode', 'ASC')
            ->findAll();
    }

    /**
     * Daftar peserta (mahasiswa) sebuah mata kuliah beserta nilainya.
     */
    public function peserta(int $matakuliahId): array
    {
        return $this->select('krs.*, mahasiswa.nrp, mahasiswa.nama, mahasiswa.angkatan')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->where('krs.matakuliah_id', $matakuliahId)
            ->orderBy('mahasiswa.nrp', 'ASC')
            ->findAll();
    }

    /**
     * Mengubah nilai angka (0-100) menjadi huruf mutu dan bobot.
     */
    public static function konversiNilai(float $angka): array
    {
        if ($angka >= 80) {
            return ['A', 4.00];
        }
        if ($angka >= 75) {
            return ['AB', 3.50];
        }
        if ($angka >= 70) {
            return ['B', 3.00];
        }
        if ($angka >= 65) {
            return ['BC', 2.50];
        }
        if ($angka >= 55) {
            return ['C', 2.00];
        }
        if ($angka >= 40) {
            return ['D', 1.00];
        }

        return ['E', 0.00];
    }
}
