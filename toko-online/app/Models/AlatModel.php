<?php

namespace App\Models;

use CodeIgniter\Model;

class AlatModel extends Model
{
    protected $table         = 'alat';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kode', 'nama', 'kategori', 'deskripsi', 'harga_per_hari', 'stok', 'foto'];

    public const KATEGORI = ['tenda', 'tidur', 'masak', 'penerangan', 'carrier', 'lainnya'];

    /** Status sewa yang masih menahan stok. */
    public const STATUS_AKTIF = ['menunggu_pembayaran', 'menunggu_verifikasi', 'disewa'];

    /**
     * Jumlah unit yang bisa disewa per alat pada rentang tanggal tertentu.
     * Tersedia = stok - jumlah yang sudah dipesan pada sewa aktif yang tanggalnya bertabrakan.
     *
     * @return array<int, int> [alat_id => tersedia]
     */
    public function ketersediaan(string $ambil, string $kembali): array
    {
        $status = "'" . implode("','", self::STATUS_AKTIF) . "'";

        $rows = $this->db->query("
            SELECT a.id, a.stok - COALESCE(SUM(CASE WHEN s.id IS NOT NULL THEN si.qty END), 0) AS tersedia
            FROM alat a
            LEFT JOIN sewa_item si ON si.alat_id = a.id
            LEFT JOIN sewa s ON s.id = si.sewa_id
                AND s.status IN ({$status})
                AND s.tgl_ambil <= ?
                AND s.tgl_kembali >= ?
            GROUP BY a.id, a.stok
        ", [$kembali, $ambil])->getResultArray();

        $hasil = [];
        foreach ($rows as $row) {
            $hasil[(int) $row['id']] = max(0, (int) $row['tersedia']);
        }

        return $hasil;
    }
}
