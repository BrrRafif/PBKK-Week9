<?php

namespace App\Controllers;

use App\Models\AlatModel;

class Keranjang extends BaseController
{
    public function index()
    {
        $isi   = session()->get('keranjang') ?? [];
        $items = [];

        if ($isi !== []) {
            $rows = (new AlatModel())->whereIn('id', array_keys($isi))->findAll();
            foreach ($rows as $alat) {
                $items[] = ['alat' => $alat, 'qty' => $isi[(int) $alat['id']]];
            }
        }

        return view('keranjang/index', ['items' => $items]);
    }

    public function tambah()
    {
        $maks = config('PasakRimba')->maksQtyItem;

        $aturan = [
            'alat_id' => 'required|is_natural_no_zero',
            'qty'     => "required|is_natural_no_zero|less_than_equal_to[{$maks}]",
        ];

        if (! $this->validate($aturan)) {
            return redirect()->back()->with('error', 'Jumlah tidak valid (maksimal ' . $maks . ' unit).');
        }

        $id  = (int) $this->request->getPost('alat_id');
        $qty = (int) $this->request->getPost('qty');

        $alat = (new AlatModel())->find($id);
        if ($alat === null) {
            return redirect()->back()->with('error', 'Alat tidak ditemukan.');
        }

        $isi = session()->get('keranjang') ?? [];
        $isi[$id] = min(($isi[$id] ?? 0) + $qty, $maks);
        session()->set('keranjang', $isi);

        return redirect()->to('/keranjang')->with('success', $alat['nama'] . ' ditambahkan ke keranjang.');
    }

    public function ubah()
    {
        $maks  = config('PasakRimba')->maksQtyItem;
        $isi   = session()->get('keranjang') ?? [];
        $input = (array) $this->request->getPost('qty');

        foreach (array_keys($isi) as $id) {
            $qty = (int) ($input[$id] ?? $isi[$id]);
            if ($qty <= 0) {
                unset($isi[$id]);
            } else {
                $isi[$id] = min($qty, $maks);
            }
        }

        session()->set('keranjang', $isi);

        return redirect()->to('/keranjang')->with('success', 'Keranjang diperbarui.');
    }

    public function hapus(int $id)
    {
        $isi = session()->get('keranjang') ?? [];
        unset($isi[$id]);
        session()->set('keranjang', $isi);

        return redirect()->to('/keranjang')->with('success', 'Item dihapus dari keranjang.');
    }
}
