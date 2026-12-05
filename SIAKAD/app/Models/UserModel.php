<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['username', 'password', 'nama', 'role', 'foto'];
    protected $useTimestamps = true;

    /** Lokasi penyimpanan foto profil (di dalam folder public) */
    public const FOLDER_FOTO = 'uploads/foto/';

    /**
     * Membuat akun login. Username dan password awal = NRP / NIDN.
     */
    public function buatAkun(string $username, string $nama, string $role): int
    {
        $this->insert([
            'username' => $username,
            'password' => password_hash($username, PASSWORD_DEFAULT),
            'nama'     => $nama,
            'role'     => $role,
        ]);

        return (int) $this->getInsertID();
    }


    /**
     * Menghapus akun beserta file fotonya.
     * Data dosen/mahasiswa ikut terhapus karena foreign key CASCADE.
     */
    public function hapusAkun(int $userId): void
    {
        $user = $this->find($userId);
        if ($user) {
            self::hapusFileFoto($user['foto']);
            $this->delete($userId);
        }
    }

    public static function hapusFileFoto(?string $foto): void
    {
        if ($foto) {
            $path = FCPATH . self::FOLDER_FOTO . basename($foto);
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}
