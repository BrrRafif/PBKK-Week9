<?php

namespace App\Models;

use CodeIgniter\Model;

class SewaItemModel extends Model
{
    protected $table         = 'sewa_item';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['sewa_id', 'alat_id', 'qty', 'harga_per_hari', 'subtotal'];

    /** Rincian item sebuah sewa, lengkap dengan nama dan foto alat. */
    public function rincian(int $sewaId): array
    {
        return $this->select('sewa_item.*, alat.nama, alat.kode, alat.foto')
            ->join('alat', 'alat.id = sewa_item.alat_id')
            ->where('sewa_item.sewa_id', $sewaId)
            ->findAll();
    }
}
