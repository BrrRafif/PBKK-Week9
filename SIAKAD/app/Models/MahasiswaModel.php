<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'jurusan_id', 'nrp', 'nama', 'angkatan'];
    protected $useTimestamps = true;

    /**
     * Mahasiswa beserta nama jurusannya.
     */
    public function withJurusan()
    {
        return $this->select('mahasiswa.*, jurusan.singkatan, jurusan.nama AS nama_jurusan')
            ->join('jurusan', 'jurusan.id = mahasiswa.jurusan_id');
    }

    /**
     * Membuat NRP otomatis:
     *   50 + kode jurusan (2) + angkatan (2) + 1 + nomor urut (3)
     * Contoh: Sistem Informasi (26), angkatan 2025, urutan ke-1 -> 5026251001
     */
    public function buatNrp(int $jurusanId, string $angkatan): string
    {
        $jurusan = (new JurusanModel())->find($jurusanId);
        if (! $jurusan) {
            throw new RuntimeException('Jurusan tidak ditemukan.');
        }

        $cfg    = config('Siakad');
        $awalan = $cfg->nrpAwal . $jurusan['kode'] . substr($angkatan, -2) . $cfg->nrpJenjang;

        // Cari NRP terbesar dengan awalan yang sama (jurusan + angkatan yang sama)
        $terakhir = $this->like('nrp', $awalan, 'after')->orderBy('nrp', 'DESC')->first();
        $urut     = $terakhir ? (int) substr($terakhir['nrp'], -3) + 1 : 1;

        if ($urut > 999) {
            throw new RuntimeException('Nomor urut NRP untuk jurusan dan angkatan ini sudah penuh.');
        }

        return $awalan . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
    }
}
