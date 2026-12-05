<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Pesanan <?= esc($sewa['kode']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $bisaBayar = $sewa['status'] === 'menunggu_pembayaran'; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1" style="color: var(--hutan)">Pesanan <?= esc($sewa['kode']) ?></h1>
        <div class="small text-muted"><?= esc($sewa['tgl_ambil']) ?> s/d <?= esc($sewa['tgl_kembali']) ?> · <?= (int) $sewa['lama_hari'] ?> hari</div>
    </div>
    <?= label_status($sewa['status']) ?>
</div>

<div class="table-responsive mb-4">
    <table class="table align-middle bg-white shadow-sm">
        <thead>
            <tr>
                <th>Alat</th>
                <th class="text-end">Harga / hari</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= esc($it['nama']) ?> <span class="small text-muted"><?= esc($it['kode']) ?></span></td>
                <td class="text-end"><?= rupiah($it['harga_per_hari']) ?></td>
                <td class="text-center"><?= (int) $it['qty'] ?></td>
                <td class="text-end"><?= rupiah($it['subtotal']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Total</th>
                <th class="text-end"><?= rupiah($sewa['total']) ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<?php if ($bisaBayar): ?>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card card-body border-0 shadow-sm h-100">
                <h2 class="h6 fw-bold">Pembayaran</h2>
                <p class="mb-1">Transfer tepat <strong><?= rupiah($sewa['total']) ?></strong> ke:</p>
                <p class="fw-semibold mb-3"><?= esc(config('PasakRimba')->rekening) ?></p>
                <form method="post" action="<?= site_url('sewa/' . $sewa['id'] . '/batal') ?>"
                      onsubmit="return confirm('Batalkan pesanan ini?')">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger btn-sm">Batalkan pesanan</button>
                </form>
            </div>
        </div>
        <div class="col-md-6">
            <form method="post" action="<?= site_url('sewa/' . $sewa['id'] . '/bukti') ?>" enctype="multipart/form-data"
                  class="card card-body border-0 shadow-sm h-100">
                <?= csrf_field() ?>
                <h2 class="h6 fw-bold">Unggah bukti transfer</h2>
                <input type="file" name="bukti" class="form-control mb-2" accept=".jpg,.jpeg,.png,.pdf" required>
                <div class="form-text mb-3">JPG, PNG, atau PDF, maksimal 2 MB.</div>
                <button class="btn btn-pr">Kirim bukti</button>
            </form>
        </div>
    </div>
<?php elseif (! empty($sewa['bukti'])): ?>
    <p class="small">
        Bukti transfer:
        <a href="<?= base_url('uploads/bukti/' . $sewa['bukti']) ?>" target="_blank" rel="noopener">lihat berkas</a>
    </p>
<?php endif ?>
<?= $this->endSection() ?>
