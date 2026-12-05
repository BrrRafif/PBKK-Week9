<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Checkout<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="h4 fw-bold mb-3" style="color: var(--hutan)">Checkout sewa</h1>

<div class="row g-4">
    <div class="col-lg-7">
        <form method="post" action="<?= site_url('sewa') ?>" class="card card-body border-0 shadow-sm">
            <?= csrf_field() ?>
            <h2 class="h6 fw-bold">Tanggal pemakaian</h2>
            <div class="row g-2 mb-3">
                <div class="col-sm-6">
                    <label class="form-label small" for="tgl_ambil">Tanggal ambil</label>
                    <input id="tgl_ambil" type="date" name="tgl_ambil" class="form-control"
                           value="<?= esc(old('tgl_ambil')) ?>" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-sm-6">
                    <label class="form-label small" for="tgl_kembali">Tanggal kembali</label>
                    <input id="tgl_kembali" type="date" name="tgl_kembali" class="form-control"
                           value="<?= esc(old('tgl_kembali')) ?>" min="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <p class="small text-muted mb-3">Lama sewa maksimal <?= (int) $maksHari ?> hari. Stok dicek ulang saat pesanan dibuat.</p>
            <button class="btn btn-pr">Buat pesanan</button>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="card card-body border-0 shadow-sm">
            <h2 class="h6 fw-bold">Ringkasan keranjang</h2>
            <ul class="list-unstyled mb-0">
                <?php foreach ($items as $item): ?>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span><?= esc($item['alat']['nama']) ?> <span class="text-muted">× <?= (int) $item['qty'] ?></span></span>
                        <span><?= rupiah($item['alat']['harga_per_hari'] * $item['qty']) ?> / hari</span>
                    </li>
                <?php endforeach ?>
            </ul>
            <p class="small text-muted mt-2 mb-0">Total akhir dihitung setelah tanggal dipilih.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
