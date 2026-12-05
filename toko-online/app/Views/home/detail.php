<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?><?= esc($alat['nama']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$role  = session()->get('role');
$maks  = min(config('PasakRimba')->maksQtyItem, $sisa ?? (int) $alat['stok'], (int) $alat['stok']);
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Katalog</a></li>
        <li class="breadcrumb-item active"><?= esc($alat['nama']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-md-6">
        <?php if (! empty($alat['foto'])): ?>
            <img src="<?= foto_alat($alat['foto']) ?>" class="foto-detail rounded-4" alt="<?= esc($alat['nama']) ?>">        <?php else: ?>
            <div class="foto-kosong rounded-4" style="height:320px"><i class="bi bi-tree"></i></div>
        <?php endif ?>
    </div>

    <div class="col-md-6">
        <span class="badge badge-kategori mb-2"><?= esc($alat['kategori']) ?></span>
        <h1 class="h3 fw-bold"><?= esc($alat['nama']) ?></h1>
        <p class="text-muted"><?= nl2br(esc($alat['deskripsi'] ?? 'Tidak ada deskripsi.')) ?></p>

        <table class="table table-sm w-auto mb-3">
            <tr><th class="pe-4">Harga sewa</th><td><?= rupiah($alat['harga_per_hari']) ?> / hari</td></tr>
            <tr><th class="pe-4">Stok total</th><td><?= (int) $alat['stok'] ?> unit</td></tr>
            <?php if ($sisa !== null): ?>
                <tr>
                    <th class="pe-4">Tersedia</th>
                    <td>
                        <?php if ($sisa > 0): ?>
                            <span class="stok-ada"><?= $sisa ?> unit untuk <?= esc($ambil) ?> s/d <?= esc($kembali) ?></span>
                        <?php else: ?>
                            <span class="stok-habis">Habis pada tanggal tersebut</span>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endif ?>
        </table>

        <?php if ($role === 'penyewa' && $maks > 0): ?>
            <form method="post" action="<?= site_url('keranjang/tambah') ?>" class="d-flex gap-2 align-items-center">
                <?= csrf_field() ?>
                <input type="hidden" name="alat_id" value="<?= (int) $alat['id'] ?>">
                <label class="small" for="qty">Jumlah</label>
                <input id="qty" type="number" name="qty" value="1" min="1" max="<?= $maks ?>" class="form-control" style="width:90px">
                <button class="btn btn-pr"><i class="bi bi-bag-plus"></i> Tambah ke keranjang</button>
            </form>
        <?php elseif ($role === null): ?>
            <a class="btn btn-pr" href="<?= site_url('login') ?>">Masuk untuk menyewa</a>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
