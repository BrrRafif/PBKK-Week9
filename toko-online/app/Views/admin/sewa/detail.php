<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Pesanan <?= esc($sewa['kode']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$selesaiAtauBatal = in_array($sewa['status'], ['selesai', 'batal'], true);
$berikut = [
    'menunggu_verifikasi' => 'Tandai menunggu verifikasi',
    'disewa'              => 'Verifikasi & mulai sewa',
    'selesai'             => 'Tandai selesai',
    'batal'               => 'Batalkan',
];
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Pesanan <?= esc($sewa['kode']) ?></h1>
        <div class="small text-gray-600"><?= esc($sewa['tgl_ambil']) ?> s/d <?= esc($sewa['tgl_kembali']) ?> · <?= (int) $sewa['lama_hari'] ?> hari</div>
    </div>
    <div class="h5 mb-0"><?= label_status($sewa['status']) ?></div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Rincian alat</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead><tr><th>Alat</th><th class="text-right">Harga / hari</th><th class="text-center">Qty</th><th class="text-right">Subtotal</th></tr></thead>
                <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?= esc($it['nama']) ?> <span class="small text-gray-600"><?= esc($it['kode']) ?></span></td>
                        <td class="text-right"><?= rupiah($it['harga_per_hari']) ?></td>
                        <td class="text-center"><?= (int) $it['qty'] ?></td>
                        <td class="text-right"><?= rupiah($it['subtotal']) ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
                <tfoot><tr><th colspan="3" class="text-right">Total</th><th class="text-right"><?= rupiah($sewa['total']) ?></th></tr></tfoot>
            </table>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Bukti transfer</h6>
            </div>
            <div class="card-body">
                <?php if (! empty($sewa['bukti'])): ?>
                    <a href="<?= base_url('uploads/bukti/' . $sewa['bukti']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-receipt"></i> Buka bukti
                    </a>
                <?php else: ?>
                    <p class="text-gray-600 small mb-0">Belum ada bukti transfer.</p>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ubah status</h6>
            </div>
            <div class="card-body">
                <?php if ($selesaiAtauBatal): ?>
                    <p class="text-gray-600 small mb-0">Pesanan ini sudah final dan tidak bisa diubah.</p>
                <?php else: ?>
                    <form method="post" action="<?= site_url('admin/sewa/' . $sewa['id'] . '/status') ?>">
                        <?= csrf_field() ?>
                        <?php foreach ($berikut as $nilai => $label): ?>
                            <?php if ($nilai !== $sewa['status']): ?>
                                <button name="status" value="<?= $nilai ?>"
                                        class="btn btn-sm btn-block <?= $nilai === 'batal' ? 'btn-outline-danger' : 'btn-primary' ?>"
                                        onclick="return confirm('Ubah status menjadi: <?= esc($label, 'js') ?>?')">
                                    <?= esc($label) ?>
                                </button>
                            <?php endif ?>
                        <?php endforeach ?>
                    </form>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
