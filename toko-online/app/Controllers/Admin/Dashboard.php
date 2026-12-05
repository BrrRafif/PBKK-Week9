<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AlatModel;
use App\Models\SewaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $sewaModel = new SewaModel();

        $omzet = $sewaModel->selectSum('total', 'omzet')
            ->whereIn('status', ['disewa', 'selesai'])
            ->first();

        return view('admin/dashboard', [
            'totalAlat'     => (new AlatModel())->countAllResults(),
            'sedangDisewa'  => $sewaModel->where('status', 'disewa')->countAllResults(),
            'perluVerifikasi' => $sewaModel->where('status', 'menunggu_verifikasi')->countAllResults(),
            'omzet'         => (int) ($omzet['omzet'] ?? 0),
            'terbaru'       => (new SewaModel())->orderBy('created_at', 'DESC')->findAll(8),
        ]);
    }
}
