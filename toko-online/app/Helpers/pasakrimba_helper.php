<?php

if (! function_exists('rupiah')) {
    /** Format angka menjadi Rupiah, mis. 150000 -> Rp150.000 */
    function rupiah(int|float $angka): string
    {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('label_status')) {
    /** Badge status sewa. Memakai kelas Bootstrap 5 (toko) dan Bootstrap 4 (admin) sekaligus. */
    function label_status(string $status): string
    {
        $peta = [
            'menunggu_pembayaran' => ['Menunggu pembayaran', 'warning'],
            'menunggu_verifikasi' => ['Menunggu verifikasi', 'info'],
            'disewa'              => ['Sedang disewa', 'primary'],
            'selesai'             => ['Selesai', 'success'],
            'batal'               => ['Batal', 'secondary'],
        ];

        [$teks, $warna] = $peta[$status] ?? [$status, 'light'];

        $teksGelap = in_array($warna, ['warning', 'light'], true) ? ' text-dark' : '';

        return '<span class="badge bg-' . $warna . ' badge-' . $warna . $teksGelap . '">' . esc($teks) . '</span>';
    }
}

if (! function_exists('hitung_lama_hari')) {
    /** Jumlah hari sewa, inklusif (ambil dan kembali sama = 1 hari) */
    function hitung_lama_hari(string $ambil, string $kembali): int
    {
        $selisih = (new DateTime($ambil))->diff(new DateTime($kembali))->days;

        return $selisih + 1;
    }
}

if (! function_exists('foto_alat')) {
    function foto_alat(?string $foto): string
    {
        if ($foto === null || $foto === '') {
            return '';
        }

        return preg_match('#^https?://#i', $foto) ? $foto : base_url('uploads/alat/' . $foto);
    }
}
