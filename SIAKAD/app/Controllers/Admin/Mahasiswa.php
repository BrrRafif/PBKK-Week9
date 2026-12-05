<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JurusanModel;
use App\Models\MahasiswaModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;
use Throwable;

class Mahasiswa extends BaseController
{
    protected $helpers = ['url', 'form'];

    private MahasiswaModel $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index()
    {
        $filter = $this->request->getGet('jurusan');

        $this->model->withJurusan()->orderBy('mahasiswa.nrp', 'ASC');
        if ($filter) {
            $this->model->where('mahasiswa.jurusan_id', $filter);
        }

        return view('admin/mahasiswa/index', [
            'title'     => 'Data Mahasiswa',
            'mahasiswa' => $this->model->findAll(),
            'jurusan'   => (new JurusanModel())->orderBy('kode')->findAll(),
            'filter'    => $filter,
        ]);
    }

    public function create()
    {
        return view('admin/mahasiswa/form', [
            'title'   => 'Tambah Mahasiswa',
            'mhs'     => null,
            'jurusan' => (new JurusanModel())->orderBy('kode')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'       => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'jurusan_id' => ['label' => 'Jurusan', 'rules' => 'required|is_not_unique[jurusan.id]'],
            'angkatan'   => ['label' => 'Angkatan', 'rules' => 'required|exact_length[4]|is_natural|greater_than_equal_to[2000]|less_than_equal_to[' . (date('Y') + 1) . ']'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $nama      = trim((string) $this->request->getPost('nama'));
        $jurusanId = (int) $this->request->getPost('jurusan_id');
        $angkatan  = (string) $this->request->getPost('angkatan');

        $db = Database::connect();
        $db->transBegin();

        try {
            $nrp    = $this->model->buatNrp($jurusanId, $angkatan);
            $userId = (new UserModel())->buatAkun($nrp, $nama, 'mahasiswa');

            $this->model->insert([
                'user_id'    => $userId,
                'jurusan_id' => $jurusanId,
                'nrp'        => $nrp,
                'nama'       => $nama,
                'angkatan'   => $angkatan,
            ]);

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

        return redirect()->to('admin/mahasiswa')
            ->with('success', "Mahasiswa {$nama} ditambahkan dengan NRP {$nrp}. Username dan password awal = NRP.");
    }

    public function edit($id)
    {
        return view('admin/mahasiswa/form', [
            'title'   => 'Edit Mahasiswa',
            'mhs'     => $this->cari((int) $id),
            'jurusan' => (new JurusanModel())->orderBy('kode')->findAll(),
        ]);
    }

    public function update($id)
    {
        $mhs = $this->cari((int) $id);

        $rules = [
            'nama' => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $nama = trim((string) $this->request->getPost('nama'));

        $this->model->update($mhs['id'], ['nama' => $nama]);
        (new UserModel())->update($mhs['user_id'], ['nama' => $nama]);

        return redirect()->to('admin/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $mhs = $this->cari((int) $id);

        (new UserModel())->hapusAkun((int) $mhs['user_id']);

        return redirect()->to('admin/mahasiswa')->with('success', "Mahasiswa {$mhs['nama']} ({$mhs['nrp']}) berhasil dihapus.");
    }


    private function cari(int $id): array
    {
        $mhs = $this->model->withJurusan()->find($id);
        if (! $mhs) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        return $mhs;
    }
}
