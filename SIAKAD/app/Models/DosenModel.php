<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

class DosenModel extends Model
{
    protected $table         = 'dosen';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'jurusan_id', 'nidn', 'nama', 'tanggal_lahir', 'email', 'no_hp'];
    protected $useTimestamps = true;

    /**
     * Dosen beserta nama jurusannya.
     */
    public function withJurusan()
    {
        return $this->select('dosen.*, jurusan.singkatan, jurusan.nama AS nama_jurusan')
            ->join('jurusan', 'jurusan.id = dosen.jurusan_id');
    }

    /**
     * Membuat NIDN otomatis: kode (2) + tanggal lahir DDMMYY (6) + nomor urut (2).
     * Contoh: lahir 12-03-1988 -> 00 120388 01 -> 0012038801
     *
     * @param string $tanggalLahir format Y-m-d, contoh 1988-03-12
     */
    public function buatNidn(string $tanggalLahir): string
    {
        $awalan = config('Siakad')->nidnKode . date('dmy', strtotime($tanggalLahir));

        // Cari NIDN terbesar dengan awalan yang sama
        $terakhir = $this->like('nidn', $awalan, 'after')->orderBy('nidn', 'DESC')->first();
        $urut     = $terakhir ? (int) substr($terakhir['nidn'], -2) + 1 : 1;

        if ($urut > 99) {
            throw new RuntimeException('Nomor urut NIDN untuk tanggal lahir ini sudah penuh.');
        }

        return $awalan . str_pad((string) $urut, 2, '0', STR_PAD_LEFT);
    }
}
