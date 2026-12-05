<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return $this->beranda();
        }

        return view('auth/login');
    }

    public function attempt()
    {
        $aturan = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('error', 'Lengkapi email dan password dengan benar.');
        }

        $email = (string) $this->request->getPost('email');
        $user  = (new UserModel())->where('email', $email)->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'nama'      => $user['nama'],
            'role'      => $user['role'],
        ]);

        return $this->beranda()->with('success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function store()
    {
        $aturan = [
            'nama'       => 'required|min_length[3]|max_length[100]',
            'email'      => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'no_hp'      => 'permit_empty|numeric|max_length[20]',
            'password'   => 'required|min_length[6]',
            'konfirmasi' => 'required|matches[password]',
        ];

        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'no_hp'    => $this->request->getPost('no_hp') ?: null,
            'password' => $this->request->getPost('password'),
            'role'     => 'penyewa',
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda sudah keluar.');
    }

    private function beranda()
    {
        return redirect()->to(session()->get('role') === 'admin' ? '/admin' : '/');
    }
}
