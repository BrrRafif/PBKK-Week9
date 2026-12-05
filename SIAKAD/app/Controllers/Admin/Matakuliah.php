<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\JurusanModel;
use App\Models\KrsModel;
use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Matakuliah extends BaseController
{
    protected $helpers = ['url', 'form'];

    private MatakuliahModel $model;

    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function __construct()
    {
        $this->model = new MatakuliahModel();
    }

    public function index()
    {
        $filter = $this->request->getGet('jurusan');

        $this->model->withDosen()
            ->select('(SELECT COUNT(*) FROM krs WHERE krs.matakuliah_id = matakuliah.id) AS jml_peserta', false)
            ->orderBy('jurusan.kode', 'ASC')
            ->orderBy('matakuliah.semester', 'ASC')
            ->orderBy('matakuliah.kode', 'ASC');
        if ($filter) {
            $this->model->where('matakuliah.jurusan_id', $filter);
        }

        return view('admin/matakuliah/index', [
            'title'      => 'Mata Kuliah & Jadwal',
            'matakuliah' => $this->model->findAll(),
            'jurusan'    => (new JurusanModel())->orderBy('kode')->findAll(),
            'filter'     => $filter,
        ]);
    }

    public function create()
    {
        return view('admin/matakuliah/form', $this->dataForm('Tambah Mata Kuliah', null));
    }

    public function store()
    {
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput();
        }

        $data = $this->ambilInput();
        if ($pesan = $this->cekLogika($data)) {
            return redirect()->back()->withInput()->with('error', $pesan);
        }

        $this->model->insert($data);

        return redirect()->to('admin/matakuliah')->with('success', "Mata kuliah {$data['nama']} berhasil ditambahkan.");
    }

    public function edit($id)
    {
        return view('admin/matakuliah/form', $this->dataForm('Edit Mata Kuliah', $this->cari((int) $id)));
    }

    public function update($id)
    {
        $mk = $this->cari((int) $id);

        if (! $this->validate($this->aturan((int) $mk['id']))) {
            return redirect()->back()->withInput();
        }

        $data = $this->ambilInput();
        if ($pesan = $this->cekLogika($data)) {
            return redirect()->back()->withInput()->with('error', $pesan);
        }

        if ((int) $data['jurusan_id'] !== (int) $mk['jurusan_id']
            && (new KrsModel())->where('matakuliah_id', $mk['id'])->countAllResults() > 0) {
            return redirect()->back()->withInput()
                ->with('error', 'Jurusan tidak bisa diubah karena mata kuliah ini sudah diambil mahasiswa.');
        }

        $this->model->update($mk['id'], $data);

        return redirect()->to('admin/matakuliah')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function delete($id)
    {
        $mk = $this->cari((int) $id);

        $this->model->delete($mk['id']);

        return redirect()->to('admin/matakuliah')->with('success', "Mata kuliah {$mk['nama']} berhasil dihapus.");
    }

    private function aturan(?int $id = null): array
    {
        $unikKode = $id ? "is_unique[matakuliah.kode,id,{$id}]" : 'is_unique[matakuliah.kode]';
        $jam      = ['required', 'regex_match[/^([01][0-9]|2[0-3]):[0-5][0-9](:00)?$/]'];

        return [
            'jurusan_id'  => ['label' => 'Jurusan', 'rules' => 'required|is_not_unique[jurusan.id]'],
            'kode'        => ['label' => 'Kode', 'rules' => "required|alpha_numeric|max_length[10]|{$unikKode}"],
            'nama'        => ['label' => 'Nama mata kuliah', 'rules' => 'required|max_length[100]'],
            'sks'         => ['label' => 'SKS', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[6]'],
            'semester'    => ['label' => 'Semester', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[8]'],
            'hari'        => ['label' => 'Hari', 'rules' => 'required|in_list[' . implode(',', self::HARI) . ']'],
            'jam_mulai'   => ['label' => 'Jam mulai', 'rules' => $jam],
            'jam_selesai' => ['label' => 'Jam selesai', 'rules' => $jam],
            'ruang'       => ['label' => 'Ruang', 'rules' => 'required|max_length[20]'],
        ];
    }

    private function ambilInput(): array
    {
        $p = $this->request->getPost();

        return [
            'jurusan_id'  => (int) $p['jurusan_id'],
            'kode'        => strtoupper(trim($p['kode'])),
            'nama'        => trim($p['nama']),
            'sks'         => (int) $p['sks'],
            'semester'    => (int) $p['semester'],
            'dosen_id'    => ($p['dosen_id'] ?? '') !== '' ? (int) $p['dosen_id'] : null,
            'hari'        => $p['hari'],
            'jam_mulai'   => substr($p['jam_mulai'], 0, 5),
            'jam_selesai' => substr($p['jam_selesai'], 0, 5),
            'ruang'       => trim($p['ruang']),
        ];
    }

    private function cekLogika(array $data): ?string
    {
        if ($data['jam_selesai'] <= $data['jam_mulai']) {
            return 'Jam selesai harus setelah jam mulai.';
        }

        if ($data['dosen_id'] !== null) {
            $dosen = (new DosenModel())->find($data['dosen_id']);
            if (! $dosen || (int) $dosen['jurusan_id'] !== $data['jurusan_id']) {
                return 'Dosen pengampu harus berasal dari jurusan yang sama dengan mata kuliah.';
            }
        }

        return null;
    }

    private function dataForm(string $title, ?array $mk): array
    {
        return [
            'title'   => $title,
            'mk'      => $mk,
            'jurusan' => (new JurusanModel())->orderBy('kode')->findAll(),
            'dosen'   => (new DosenModel())->withJurusan()->orderBy('jurusan.kode')->orderBy('dosen.nama')->findAll(),
            'hari'    => self::HARI,
        ];
    }

    private function cari(int $id): array
    {
        $mk = $this->model->find($id);
        if (! $mk) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }

        return $mk;
    }
}
