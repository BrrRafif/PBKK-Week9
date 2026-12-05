<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan khusus aplikasi SIAKAD.
 * Dipanggil dengan: config('Siakad')
 */
class Siakad extends BaseConfig
{
    /**
     * Format NRP (10 digit):
     *   50 | kode jurusan (2) | angkatan (2) | 1 | nomor urut (3)
     *   contoh: 50 26 25 1 001 -> 5026251001
     */
    public string $nrpAwal    = '50';
    public string $nrpJenjang = '1';

    /**
     * Format NIDN (10 digit):
     *   kode (2) | tanggal lahir DDMMYY (6) | nomor urut (2)
     *   contoh: 00 120388 01 -> 0012038801
     */
    public string $nidnKode = '00';

    /** Batas SKS yang boleh diambil mahasiswa */
    public int $maksSks = 24;
}
