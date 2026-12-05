<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Keranjang<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $maks = config('PasakRimba')->maksQtyItem; ?>
<h1 class="h4 fw-bold mb-3" style="color: var(--hutan)">Keranjang</h1>

<?php if ($items === []): ?>
    <div class="card card-body border-0 shadow-sm text-center py-5">
        <p class="mb-3">Keranjang masih kosong.</p>
        <div><a class="btn btn-pr" href="<?= site_url('/') ?>">Lihat katalog</a></div>
    </div>
<?php else: ?>
    <form method="post" action="<?= site_url('keranjang/ubah') ?>">
        <?= csrf_field() ?>
        <div class="table-responsive">
            <table class="table align-middle bg-white shadow-sm">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th class="text-end">Harga / hari</th>
                        <th style="width:120px">Jumlah</th>
                        <th class="text-end">Estimasi / hari</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <?php $a = $item['alat']; ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($a['nama']) ?></div>
                            <div class="small text-muted"><?= esc($a['kode']) ?></div>
                        </td>
                        <td class="text-end"><?= rupiah($a['harga_per_hari']) ?></td>
                        <td>
                            <input type="number" class="form-control form-control-sm" min="0"
                                   max="<?= min($maks, (int) $a['stok']) ?>"
                                   name="qty[<?= (int) $a['id'] ?>]" value="<?= (int) $item['qty'] ?>">
                        </td>
                        <td class="text-end"><?= rupiah($a['harga_per_hari'] * $item['qty']) ?></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-danger" type="submit"
                                    formaction="<?= site_url('keranjang/hapus/' . (int) $a['id']) ?>"
                                    title="Hapus dari keranjang">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <small class="text-muted">Jumlah 0 akan menghapus item. Ketersediaan dicek saat checkout.</small>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary">Perbarui jumlah</button>
                <a class="btn btn-pr" href="<?= site_url('sewa/checkout') ?>">Lanjut ke checkout</a>
            </div>
        </div>
    </form>
<?php endif ?>
<?= $this->endSection() ?>
