<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class PasakRimba extends BaseConfig
{
    public string $nama    = 'PasakRimba';
    public string $tagline = 'Sewa Alat Camping & Pendakian';

    /**
     * Link langsung (hotlink) ke foto pegunungan, mis. dari Unsplash.
     * Isi dengan alamat gambar langsung (klik kanan foto > Copy image address),
     * contoh bentuk: https://images.unsplash.com/photo-XXXX?w=1920&q=80
     * Kosongkan ('') untuk memakai latar gradien bawaan.
     */
    public string $bgGunung = '';

    public int $maksHariSewa   = 14;
    public int $maksQtyItem    = 20;
    public string $rekening    = 'BCA 1234567890 a.n. PasakRimba';
}
