<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AlatModel;
use App\Models\SewaItemModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Alat extends BaseController
{
    private const FOTO_DIR = 'uploads/alat';

    public function index()
    {
        return view('admin/alat/index', [
            'alat' => (new AlatModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/alat/form', ['alat' => null]);
    }

    public function store()
    {
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new AlatModel();
        $model->insert($this->ambilInput() + ['foto' => $this->simpanFoto(null) ?? $this->ambilFotoUrl()]);

        return redirect()->to('/admin/alat')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/alat/form', ['alat' => $this->cari($id)]);
    }

    public function update(int $id)
    {
        $alat = $this->cari($id);

        if (! $this->validate($this->aturan($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $foto = $this->simpanFoto($alat['foto']);
        if ($foto === null) {
            $url  = $this->ambilFotoUrl();
            $foto = $alat['foto'];
            if ($url !== null && $url !== $alat['foto']) {
                $this->hapusFoto($alat['foto']);
                $foto = $url;
            }
        }

        (new AlatModel())->update($id, $this->ambilInput() + ['foto' => $foto]);

        return redirect()->to('/admin/alat')->with('success', 'Alat berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $alat = $this->cari($id);

        if ((new SewaItemModel())->where('alat_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/alat')
                ->with('error', 'Alat ini pernah disewa sehingga tidak bisa dihapus. Ubah stoknya menjadi 0 saja.');
        }

        $this->hapusFoto($alat['foto']);
        (new AlatModel())->delete($id);

        return redirect()->to('/admin/alat')->with('success', 'Alat dihapus.');
    }

    private function cari(int $id): array
    {
        $alat = (new AlatModel())->find($id);
        if ($alat === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $alat;
    }

    private function aturan(?int $id = null): array
    {
        $unik = $id === null ? 'is_unique[alat.kode]' : "is_unique[alat.kode,id,{$id}]";

        return [
            'kode'           => "required|max_length[20]|{$unik}",
            'nama'           => 'required|min_length[3]|max_length[120]',
            'kategori'       => 'required|in_list[' . implode(',', AlatModel::KATEGORI) . ']',
            'harga_per_hari' => 'required|is_natural_no_zero',
            'stok'           => 'required|is_natural',
            'deskripsi'      => 'permit_empty|max_length[2000]',
            'foto'           => 'permit_empty|is_image[foto]|max_size[foto,2048]|mime_in[foto,image/jpg,image/jpeg,image/png]',
            'foto_url'       => 'permit_empty|valid_url_strict[https,http]|max_length[255]',
        ];
    }

    private function ambilInput(): array
    {
        return [
            'kode'           => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'           => $this->request->getPost('nama'),
            'kategori'       => $this->request->getPost('kategori'),
            'harga_per_hari' => (int) $this->request->getPost('harga_per_hari'),
            'stok'           => (int) $this->request->getPost('stok'),
            'deskripsi'      => $this->request->getPost('deskripsi') ?: null,
        ];
    }

    private function ambilFotoUrl(): ?string
    {
        $url = trim((string) $this->request->getPost('foto_url'));

        return $url === '' ? null : $url;
    }

    private function simpanFoto(?string $fotoLama): ?string
    {
        $file = $this->request->getFile('foto');
        if ($file === null || ! $file->isValid()) {
            return null;
        }

        $dir = FCPATH . self::FOTO_DIR;
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $nama = $file->getRandomName();
        $file->move($dir, $nama);
        $this->hapusFoto($fotoLama);

        return $nama;
    }

    private function hapusFoto(?string $nama): void
    {
        if (preg_match('#^https?://#i', $nama)) return;
        

        $path = FCPATH . self::FOTO_DIR . '/' . $nama;
        if (is_file($path)) {
            unlink($path);
        }
    }
}



