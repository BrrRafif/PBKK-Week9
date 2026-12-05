<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\JurusanModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;

class Dashboard extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        $role = session()->get('role');

        if ($role === 'admin') {
            return $this->admin();
        }
        if ($role === 'dosen') {
            return $this->dosen();
        }

        return $this->mahasiswa();
    }

    private function admin()
    {
        $data = [
            'title'          => 'Dashboard',
            'jml_mahasiswa'  => (new MahasiswaModel())->countAllResults(),
            'jml_dosen'      => (new DosenModel())->countAllResults(),
            'jml_matakuliah' => (new MatakuliahModel())->countAllResults(),
            'jml_krs'        => (new KrsModel())->countAllResults(),
            'rekap'          => (new JurusanModel())->rekap(),
        ];

        return view('dashboard/admin', $data);
    }

    private function dosen()
    {
        $dosenId = (int) session()->get('profil_id');

        $matakuliah = (new MatakuliahModel())
            ->where('dosen_id', $dosenId)
            ->urutJadwal()
            ->findAll();

        $jmlPeserta = (new KrsModel())
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->where('matakuliah.dosen_id', $dosenId)
            ->countAllResults();

        $belumDinilai = (new KrsModel())
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->where('matakuliah.dosen_id', $dosenId)
            ->where('krs.nilai_huruf', null)
            ->countAllResults();

        $data = [
            'title'         => 'Dashboard',
            'dosen'         => (new DosenModel())->withJurusan()->find($dosenId),
            'matakuliah'    => $matakuliah,
            'jml_mk'        => count($matakuliah),
            'jml_peserta'   => $jmlPeserta,
            'belum_dinilai' => $belumDinilai,
        ];

        return view('dashboard/dosen', $data);
    }

    private function mahasiswa()
    {
        $mahasiswaId = (int) session()->get('profil_id');
        $krsModel    = new KrsModel();

        $data = [
            'title'     => 'Dashboard',
            'mahasiswa' => (new MahasiswaModel())->withJurusan()->find($mahasiswaId),
            'ringkasan' => $krsModel->ringkasan($mahasiswaId),
            'jadwal'    => $krsModel->krsMahasiswa($mahasiswaId),
            'maks_sks'  => config('Siakad')->maksSks,
        ];

        return view('dashboard/mahasiswa', $data);
    }
}
