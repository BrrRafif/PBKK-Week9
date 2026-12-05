<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\UserModel;
class Profil extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        $role     = session()->get('role');
        $profilId = (int) session()->get('profil_id');

        $detail = null;
        if ($role === 'mahasiswa') {
            $detail = (new MahasiswaModel())->withJurusan()->find($profilId);
        } elseif ($role === 'dosen') {
            $detail = (new DosenModel())->withJurusan()->find($profilId);
        }

        return view('profil/index', [
            'title'  => 'Profil Saya',
            'user'   => (new UserModel())->find((int) session()->get('user_id')),
            'detail' => $detail,
        ]);
    }

    public function foto()
    {
        $rules = [
            'foto' => [
                'label' => 'Foto',
                'rules' => 'uploaded[foto]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto,2048]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('profil')->with('error', $this->validator->getError('foto'));
        }

        $file = $this->request->getFile('foto');
        if (! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('profil')->with('error', 'File foto gagal diunggah.');
        }

        $folder = FCPATH . UserModel::FOLDER_FOTO;
        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $namaBaru = $file->getRandomName();
        $file->move($folder, $namaBaru);

        $userModel = new UserModel();
        $user      = $userModel->find((int) session()->get('user_id'));

        UserModel::hapusFileFoto($user['foto']);
        $userModel->update($user['id'], ['foto' => $namaBaru]);
        session()->set('foto', $namaBaru);

        return redirect()->to('profil')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function kontak()
    {
        if (session()->get('role') !== 'dosen') {
            return redirect()->to('profil');
        }

        $rules = [
            'email' => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[100]'],
            'no_hp' => ['label' => 'No. HP', 'rules' => ['permit_empty', 'regex_match[/^[0-9]{10,15}$/]']],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        (new DosenModel())->update((int) session()->get('profil_id'), [
            'email' => $this->request->getPost('email') ?: null,
            'no_hp' => $this->request->getPost('no_hp') ?: null,
        ]);

        return redirect()->to('profil')->with('success', 'Kontak berhasil diperbarui.');
    }

    public function password()
    {
        $rules = [
            'password_lama' => ['label' => 'Password lama', 'rules' => 'required'],
            'password_baru' => ['label' => 'Password baru', 'rules' => 'required|min_length[6]'],
            'konfirmasi'    => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password_baru]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $userModel = new UserModel();
        $user      = $userModel->find((int) session()->get('user_id'));

        if (! password_verify((string) $this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->to('profil')->with('error', 'Password lama salah.');
        }

        $userModel->update($user['id'], [
            'password' => password_hash((string) $this->request->getPost('password_baru'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('profil')->with('success', 'Password berhasil diganti.');
    }
}
