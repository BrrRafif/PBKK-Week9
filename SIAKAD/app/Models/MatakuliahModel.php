<?php

namespace App\Models;

use CodeIgniter\Model;

class MatakuliahModel extends Model
{
    protected $table         = 'matakuliah';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['jurusan_id', 'kode', 'nama', 'sks', 'semester', 'dosen_id', 'hari', 'jam_mulai', 'jam_selesai', 'ruang'];
    protected $useTimestamps = true;

    /**
     * Mata kuliah beserta nama dosen pengampu dan jurusannya.
     */
    public function withDosen()
    {
        return $this->select('matakuliah.*, dosen.nama AS nama_dosen, jurusan.singkatan')
            ->join('dosen', 'dosen.id = matakuliah.dosen_id', 'left')
            ->join('jurusan', 'jurusan.id = matakuliah.jurusan_id');
    }

    /**
     * Urutkan berdasarkan hari (Senin s.d. Sabtu) lalu jam mulai.
     */
    public function urutJadwal()
    {
        return $this->orderBy("FIELD(matakuliah.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')", '', false)
            ->orderBy('matakuliah.jam_mulai', 'ASC');
    }
}
