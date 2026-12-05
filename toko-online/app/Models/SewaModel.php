<?php

namespace App\Models;

use CodeIgniter\Model;

class SewaModel extends Model
{
    protected $table         = 'sewa';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kode', 'user_id', 'tgl_ambil', 'tgl_kembali', 'lama_hari', 'total', 'status', 'bukti'];

    /** Kode pesanan unik, mis. PR261201-A1B2C3 */
    public function buatKode(): string
    {
        do {
            $kode = 'PR' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        } while ($this->where('kode', $kode)->countAllResults() > 0);

        return $kode;
    }
}
