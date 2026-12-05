<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\MatakuliahModel;

class Krs extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        $mahasiswaId = (int) session()->get('profil_id');
        $krsModel    = new KrsModel();

        $diambil   = $krsModel->krsMahasiswa($mahasiswaId);
        $idDiambil = array_column($diambil, 'matakuliah_id');

        $tersedia = (new MatakuliahModel())
            ->withDosen()
            ->where('matakuliah.jurusan_id', (int) session()->get('jurusan_id'))
            ->orderBy('matakuliah.semester', 'ASC')
            ->orderBy('matakuliah.kode', 'ASC')
            ->findAll();

        return view('mahasiswa/krs', [
            'title'      => 'Kartu Rencana Studi',
            'diambil'    => $diambil,
            'id_diambil' => $idDiambil,
            'tersedia'   => $tersedia,
            'total_sks'  => array_sum(array_column($diambil, 'sks')),
            'maks_sks'   => config('Siakad')->maksSks,
        ]);
    }

    public function ambil()
    {
        $mahasiswaId = (int) session()->get('profil_id');
        $mk          = (new MatakuliahModel())->find((int) $this->request->getPost('matakuliah_id'));
        $krsModel    = new KrsModel();

        if (! $mk || (int) $mk['jurusan_id'] !== (int) session()->get('jurusan_id')) {
            return redirect()->to('mahasiswa/krs')->with('error', 'Mata kuliah tidak tersedia untuk jurusan Anda.');
        }

        if ($mk['dosen_id'] === null) {
            return redirect()->to('mahasiswa/krs')->with('error', "{$mk['nama']} belum memiliki dosen pengampu.");
        }

        $diambil = $krsModel->krsMahasiswa($mahasiswaId);

        if (in_array($mk['id'], array_column($diambil, 'matakuliah_id'))) {
            return redirect()->to('mahasiswa/krs')->with('error', "{$mk['nama']} sudah ada di KRS Anda.");
        }

        $maks  = config('Siakad')->maksSks;
        $total = array_sum(array_column($diambil, 'sks')) + $mk['sks'];
        if ($total > $maks) {
            return redirect()->to('mahasiswa/krs')->with('error', "Total SKS menjadi {$total}, melebihi batas {$maks} SKS.");
        }

        foreach ($diambil as $d) {
            if ($d['hari'] === $mk['hari'] && $mk['jam_mulai'] < $d['jam_selesai'] && $d['jam_mulai'] < $mk['jam_selesai']) {
                return redirect()->to('mahasiswa/krs')
                    ->with('error', "Jadwal {$mk['nama']} bentrok dengan {$d['nama_mk']} ({$d['hari']}, " . substr($d['jam_mulai'], 0, 5) . '-' . substr($d['jam_selesai'], 0, 5) . ').');
            }
        }

        $krsModel->insert([
            'mahasiswa_id'  => $mahasiswaId,
            'matakuliah_id' => $mk['id'],
        ]);

        return redirect()->to('mahasiswa/krs')->with('success', "{$mk['nama']} berhasil ditambahkan ke KRS.");
    }

    public function batal($id)
    {
        $krsModel = new KrsModel();
        $krs      = $krsModel->where('mahasiswa_id', (int) session()->get('profil_id'))->find((int) $id);

        if (! $krs) {
            return redirect()->to('mahasiswa/krs')->with('error', 'Data KRS tidak ditemukan.');
        }

        if ($krs['nilai_huruf'] !== null) {
            return redirect()->to('mahasiswa/krs')->with('error', 'Mata kuliah yang sudah dinilai tidak bisa dibatalkan.');
        }

        $krsModel->delete($krs['id']);

        return redirect()->to('mahasiswa/krs')->with('success', 'Mata kuliah berhasil dibatalkan.');
    }
}
