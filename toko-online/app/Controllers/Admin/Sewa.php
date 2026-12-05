<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SewaItemModel;
use App\Models\SewaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Sewa extends BaseController
{
    private const STATUS = ['menunggu_pembayaran', 'menunggu_verifikasi', 'disewa', 'selesai', 'batal'];

    public function index()
    {
        $model = new SewaModel();
        $filter = (string) $this->request->getGet('status');

        if (in_array($filter, self::STATUS, true)) {
            $model->where('status', $filter);
        }

        return view('admin/sewa/index', [
            'sewa'   => $model->orderBy('created_at', 'DESC')->findAll(),
            'filter' => $filter,
        ]);
    }

    public function detail(int $id)
    {
        $sewa = (new SewaModel())->find($id);
        if ($sewa === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/sewa/detail', [
            'sewa'  => $sewa,
            'items' => (new SewaItemModel())->rincian($id),
        ]);
    }

    public function status(int $id)
    {
        $model = new SewaModel();
        $sewa  = $model->find($id);
        if ($sewa === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $baru = (string) $this->request->getPost('status');

        if (! in_array($baru, self::STATUS, true)) {
            return redirect()->back()->with('error', 'Status tidak dikenal.');
        }
        if (in_array($sewa['status'], ['selesai', 'batal'], true)) {
            return redirect()->back()->with('error', 'Pesanan yang sudah selesai atau batal tidak bisa diubah.');
        }

        $model->update($id, ['status' => $baru]);

        return redirect()->to('/admin/sewa/' . $id)->with('success', 'Status pesanan diperbarui.');
    }
}
