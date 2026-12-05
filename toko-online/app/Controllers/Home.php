<?php

namespace App\Controllers;

use App\Models\AlatModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $ambil    = (string) $this->request->getGet('ambil');
        $kembali  = (string) $this->request->getGet('kembali');

        $builder = (new AlatModel())->orderBy('nama', 'ASC');

        if ($q !== '') {
            $builder->groupStart()
                ->like('nama', $q)
                ->orLike('kategori', $q)
                ->orLike('kode', $q)
                ->groupEnd();
        }

        $alat = $builder->findAll();

        return view('home/index', [
            'alat'     => $alat,
            'tersedia' => $this->cekTersedia($ambil, $kembali),
            'q'        => $q,
            'ambil'    => $ambil,
            'kembali'  => $kembali,
        ]);
    }

    public function detail(int $id)
    {
        $alat = (new AlatModel())->find($id);
        if ($alat === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $ambil   = (string) $this->request->getGet('ambil');
        $kembali = (string) $this->request->getGet('kembali');

        $tersedia = $this->cekTersedia($ambil, $kembali);

        return view('home/detail', [
            'alat'        => $alat,
            'sisa'        => $tersedia[$id] ?? null,
            'ambil'       => $ambil,
            'kembali'     => $kembali,
        ]);
    }

    private function cekTersedia(string $ambil, string $kembali): ?array
    {
        if ($ambil === '' || $kembali === '') {
            return null;
        }

        $valid = $this->validateData(
            ['ambil' => $ambil, 'kembali' => $kembali],
            ['ambil' => 'required|valid_date[Y-m-d]', 'kembali' => 'required|valid_date[Y-m-d]']
        );

        if (! $valid || $kembali < $ambil) {
            return null;
        }

        return (new AlatModel())->ketersediaan($ambil, $kembali);
    }
}
