<?php

namespace App\Models;

use CodeIgniter\Model;

class JurusanModel extends Model
{
    protected $table         = 'jurusan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode', 'singkatan', 'nama'];

    /**
     * Jumlah mahasiswa, dosen, dan mata kuliah di setiap jurusan.
     */
    public function rekap(): array
    {
        return $this->select('jurusan.*,
                (SELECT COUNT(*) FROM mahasiswa WHERE mahasiswa.jurusan_id = jurusan.id) AS jml_mahasiswa,
                (SELECT COUNT(*) FROM dosen WHERE dosen.jurusan_id = jurusan.id) AS jml_dosen,
                (SELECT COUNT(*) FROM matakuliah WHERE matakuliah.jurusan_id = jurusan.id) AS jml_matakuliah', false)
            ->orderBy('jurusan.kode', 'ASC')
            ->findAll();
    }
}
