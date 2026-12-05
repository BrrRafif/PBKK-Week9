<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Nilai extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        $dosenId = (int) session()->get('profil_id');

        $matakuliah = (new MatakuliahModel())
            ->select('matakuliah.*,
                (SELECT COUNT(*) FROM krs WHERE krs.matakuliah_id = matakuliah.id) AS jml_peserta,
                (SELECT COUNT(*) FROM krs WHERE krs.matakuliah_id = matakuliah.id AND krs.nilai_huruf IS NOT NULL) AS jml_dinilai', false)
            ->where('matakuliah.dosen_id', $dosenId)
            ->orderBy('matakuliah.semester', 'ASC')
            ->orderBy('matakuliah.kode', 'ASC')
            ->findAll();

        return view('dosen/nilai/index', [
            'title'      => 'Input Nilai',
            'matakuliah' => $matakuliah,
        ]);
    }

    public function form($id)
    {
        $mk = $this->cariMilikSaya((int) $id);

        return view('dosen/nilai/form', [
            'title'   => 'Input Nilai ' . $mk['nama'],
            'mk'      => $mk,
            'peserta' => (new KrsModel())->peserta((int) $mk['id']),
        ]);
    }

    public function simpan($id)
    {
        $mk       = $this->cariMilikSaya((int) $id);
        $krsModel = new KrsModel();
        $input    = (array) $this->request->getPost('nilai');

        $disimpan = 0;
        $salah    = [];

        foreach ($input as $krsId => $angka) {
            $krs = $krsModel->where('matakuliah_id', $mk['id'])->find((int) $krsId);
            if (! $krs) {
                continue;
            }

            $angka = trim((string) $angka);

            if ($angka === '') {
                $data = ['nilai_angka' => null, 'nilai_huruf' => null, 'bobot' => null];
            } elseif (is_numeric($angka) && $angka >= 0 && $angka <= 100) {
                [$huruf, $bobot] = KrsModel::konversiNilai((float) $angka);
                $data = ['nilai_angka' => round((float) $angka, 2), 'nilai_huruf' => $huruf, 'bobot' => $bobot];
            } else {
                $salah[] = $angka;

                continue;
            }

            $krsModel->update($krs['id'], $data);
            $disimpan++;
        }

        $redirect = redirect()->to('dosen/nilai/' . $mk['id']);

        if ($salah) {
            $redirect->with('error', 'Nilai berikut tidak valid dan tidak disimpan (harus angka 0-100): ' . implode(', ', $salah));
        }

        return $redirect->with('success', "{$disimpan} nilai berhasil disimpan.");
    }

    private function cariMilikSaya(int $id): array
    {
        $mk = (new MatakuliahModel())
            ->where('dosen_id', (int) session()->get('profil_id'))
            ->find($id);

        if (! $mk) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan atau bukan milik Anda.');
        }

        return $mk;
    }
}
