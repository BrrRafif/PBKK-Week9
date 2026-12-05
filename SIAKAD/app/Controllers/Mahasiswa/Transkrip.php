<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;

class Transkrip extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        $mahasiswaId = (int) session()->get('profil_id');
        $krsModel    = new KrsModel();

        return view('mahasiswa/transkrip', [
            'title'     => 'Transkrip Mata Kuliah',
            'mahasiswa' => (new MahasiswaModel())->withJurusan()->find($mahasiswaId),
            'transkrip' => $krsModel->transkrip($mahasiswaId),
            'ringkasan' => $krsModel->ringkasan($mahasiswaId),
        ]);
    }
}
