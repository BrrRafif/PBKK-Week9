<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\JurusanModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;
use Throwable;

class Dosen extends BaseController
{
    protected $helpers = ['url', 'form'];

    private DosenModel $model;

    public function __construct()
    {
        $this->model = new DosenModel();
    }

    public function index()
    {
        $filter = $this->request->getGet('jurusan');

        $this->model->withJurusan()
            ->select('(SELECT COUNT(*) FROM matakuliah WHERE matakuliah.dosen_id = dosen.id) AS jml_mk', false)
            ->orderBy('dosen.nama', 'ASC');
        if ($filter) {
            $this->model->where('dosen.jurusan_id', $filter);
        }

        return view('admin/dosen/index', [
            'title'   => 'Data Dosen',
            'dosen'   => $this->model->findAll(),
            'jurusan' => (new JurusanModel())->orderBy('kode')->findAll(),
            'filter'  => $filter,
        ]);
    }

    public function create()
    {
        return view('admin/dosen/form', [
            'title'   => 'Tambah Dosen',
            'dosen'   => null,
            'jurusan' => (new JurusanModel())->orderBy('kode')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'          => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'jurusan_id'    => ['label' => 'Jurusan', 'rules' => 'required|is_not_unique[jurusan.id]'],
            'tanggal_lahir' => ['label' => 'Tanggal lahir', 'rules' => 'required|valid_date[Y-m-d]'],
        ] + $this->aturanKontak();

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $tanggalLahir = (string) $this->request->getPost('tanggal_lahir');
        if ($tanggalLahir >= date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Tanggal lahir harus sebelum hari ini.');
        }

        $nama = trim((string) $this->request->getPost('nama'));

        $db = Database::connect();
        $db->transBegin();

        try {
            $nidn   = $this->model->buatNidn($tanggalLahir);
            $userId = (new UserModel())->buatAkun($nidn, $nama, 'dosen');

            $this->model->insert([
                'user_id'       => $userId,
                'jurusan_id'    => (int) $this->request->getPost('jurusan_id'),
                'nidn'          => $nidn,
                'nama'          => $nama,
                'tanggal_lahir' => $tanggalLahir,
                'email'         => $this->request->getPost('email') ?: null,
                'no_hp'         => $this->request->getPost('no_hp') ?: null,
            ]);

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

        return redirect()->to('admin/dosen')
            ->with('success', "Dosen {$nama} ditambahkan dengan NIDN {$nidn}. Username dan password awal = NIDN.");
    }

    public function edit($id)
    {
        return view('admin/dosen/form', [
            'title'   => 'Edit Dosen',
            'dosen'   => $this->cari((int) $id),
            'jurusan' => (new JurusanModel())->orderBy('kode')->findAll(),
        ]);
    }

    public function update($id)
    {
        $dosen = $this->cari((int) $id);

        $rules = [
            'nama' => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
        ] + $this->aturanKontak();

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $nama = trim((string) $this->request->getPost('nama'));

        $this->model->update($dosen['id'], [
            'nama'  => $nama,
            'email' => $this->request->getPost('email') ?: null,
            'no_hp' => $this->request->getPost('no_hp') ?: null,
        ]);
        (new UserModel())->update($dosen['user_id'], ['nama' => $nama]);

        return redirect()->to('admin/dosen')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function delete($id)
    {
        $dosen = $this->cari((int) $id);

        (new UserModel())->hapusAkun((int) $dosen['user_id']);

        return redirect()->to('admin/dosen')->with('success', "Dosen {$dosen['nama']} berhasil dihapus.");
    }


    private function aturanKontak(): array
    {
        return [
            'email' => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[100]'],
            'no_hp' => ['label' => 'No. HP', 'rules' => ['permit_empty', 'regex_match[/^[0-9]{10,15}$/]']],
        ];
    }

    private function cari(int $id): array
    {
        $dosen = $this->model->withJurusan()->find($id);
        if (! $dosen) {
            throw PageNotFoundException::forPageNotFound('Data dosen tidak ditemukan.');
        }

        return $dosen;
    }
}
