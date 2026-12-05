<?php

namespace App\Controllers;

use App\Models\AlatModel;
use App\Models\SewaItemModel;
use App\Models\SewaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Sewa extends BaseController
{
    public function checkout()
    {
        $items = $this->itemKeranjang();
        if ($items === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang masih kosong.');
        }

        return view('sewa/checkout', [
            'items'  => $items,
            'maksHari' => config('PasakRimba')->maksHariSewa,
        ]);
    }

    public function store()
    {
        $aturan = [
            'tgl_ambil'   => 'required|valid_date[Y-m-d]',
            'tgl_kembali' => 'required|valid_date[Y-m-d]',
        ];

        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('error', 'Isi tanggal ambil dan tanggal kembali dengan benar.');
        }

        $ambil   = (string) $this->request->getPost('tgl_ambil');
        $kembali = (string) $this->request->getPost('tgl_kembali');
        $maksHari = config('PasakRimba')->maksHariSewa;

        if ($ambil < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Tanggal ambil tidak boleh sebelum hari ini.');
        }
        if ($kembali < $ambil) {
            return redirect()->back()->withInput()->with('error', 'Tanggal kembali tidak boleh sebelum tanggal ambil.');
        }

        $lama = hitung_lama_hari($ambil, $kembali);
        if ($lama > $maksHari) {
            return redirect()->back()->withInput()->with('error', "Lama sewa maksimal {$maksHari} hari.");
        }

        $isi = session()->get('keranjang') ?? [];
        if ($isi === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang masih kosong.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $ids = array_keys($isi);
            $in  = implode(',', array_fill(0, count($ids), '?'));
            $db->query("SELECT id FROM alat WHERE id IN ({$in}) FOR UPDATE", $ids);

            $alatModel = new AlatModel();
            $alatMap   = [];
            foreach ($alatModel->whereIn('id', $ids)->findAll() as $alat) {
                $alatMap[(int) $alat['id']] = $alat;
            }

            $tersedia = $alatModel->ketersediaan($ambil, $kembali);
            $total    = 0;
            $baris    = [];

            foreach ($isi as $id => $qty) {
                $alat = $alatMap[$id] ?? null;
                if ($alat === null) {
                    $db->transRollback();

                    return redirect()->to('/keranjang')->with('error', 'Ada alat yang sudah tidak tersedia. Periksa keranjang Anda.');
                }
                if ($qty > ($tersedia[$id] ?? 0)) {
                    $db->transRollback();

                    return redirect()->back()->withInput()->with('error', "Stok {$alat['nama']} pada tanggal tersebut hanya tersisa " . ($tersedia[$id] ?? 0) . ' unit.');
                }

                $subtotal = (int) $alat['harga_per_hari'] * $qty * $lama;
                $total   += $subtotal;
                $baris[]  = [
                    'alat_id'        => $id,
                    'qty'            => $qty,
                    'harga_per_hari' => $alat['harga_per_hari'],
                    'subtotal'       => $subtotal,
                ];
            }

            $sewaModel = new SewaModel();
            $sewaModel->insert([
                'kode'        => $sewaModel->buatKode(),
                'user_id'     => session()->get('user_id'),
                'tgl_ambil'   => $ambil,
                'tgl_kembali' => $kembali,
                'lama_hari'   => $lama,
                'total'       => $total,
                'status'      => 'menunggu_pembayaran',
            ]);
            $sewaId = (int) $sewaModel->getInsertID();

            $itemModel = new SewaItemModel();
            foreach ($baris as &$b) {
                $b['sewa_id'] = $sewaId;
            }
            $itemModel->insertBatch($baris);

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal membuat sewa: ' . $e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Pesanan gagal dibuat, silakan coba lagi.');
        }

        session()->remove('keranjang');

        return redirect()->to('/sewa/' . $sewaId)
            ->with('success', 'Pesanan dibuat. Lakukan pembayaran lalu unggah bukti transfer.');
    }

    public function riwayat()
    {
        $sewa = (new SewaModel())
            ->where('user_id', session()->get('user_id'))
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('sewa/riwayat', ['sewa' => $sewa]);
    }

    public function detail(int $id)
    {
        $sewa = $this->milikSaya($id);

        return view('sewa/detail', [
            'sewa'  => $sewa,
            'items' => (new SewaItemModel())->rincian($id),
        ]);
    }

    public function bukti(int $id)
    {
        $sewa = $this->milikSaya($id);

        if ($sewa['status'] !== 'menunggu_pembayaran') {
            return redirect()->to('/sewa/' . $id)->with('error', 'Bukti tidak bisa diunggah pada status ini.');
        }

        $aturan = [
            'bukti' => 'uploaded[bukti]|max_size[bukti,2048]|mime_in[bukti,image/jpg,image/jpeg,image/png,application/pdf]',
        ];

        if (! $this->validate($aturan)) {
            return redirect()->back()->with('error', 'Bukti harus berupa JPG, PNG, atau PDF dengan ukuran maksimal 2 MB.');
        }

        $file = $this->request->getFile('bukti');
        $dir  = FCPATH . 'uploads/bukti';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $nama = $file->getRandomName();
        $file->move($dir, $nama);

        (new SewaModel())->update($id, [
            'bukti'  => $nama,
            'status' => 'menunggu_verifikasi',
        ]);

        return redirect()->to('/sewa/' . $id)->with('success', 'Bukti transfer diterima. Mohon tunggu verifikasi admin.');
    }

    public function batal(int $id)
    {
        $sewa = $this->milikSaya($id);

        if ($sewa['status'] !== 'menunggu_pembayaran') {
            return redirect()->to('/sewa/' . $id)->with('error', 'Pesanan hanya bisa dibatalkan sebelum pembayaran.');
        }

        (new SewaModel())->update($id, ['status' => 'batal']);

        return redirect()->to('/sewa/' . $id)->with('success', 'Pesanan dibatalkan.');
    }

    private function milikSaya(int $id): array
    {
        $sewa = (new SewaModel())
            ->where('id', $id)
            ->where('user_id', session()->get('user_id'))
            ->first();

        if ($sewa === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $sewa;
    }

    private function itemKeranjang(): array
    {
        $isi = session()->get('keranjang') ?? [];
        if ($isi === []) {
            return [];
        }

        $items = [];
        foreach ((new AlatModel())->whereIn('id', array_keys($isi))->findAll() as $alat) {
            $items[] = ['alat' => $alat, 'qty' => $isi[(int) $alat['id']]];
        }

        return $items;
    }
}
