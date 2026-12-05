<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Dashboard Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$kartu = [
    ['Jenis alat',               (int) $totalAlat,       'primary', 'fa-toolbox'],
    ['Sedang disewa',            (int) $sedangDisewa,    'info',    'fa-campground'],
    ['Perlu verifikasi',         (int) $perluVerifikasi, 'warning', 'fa-hourglass-half'],
    ['Omzet (disewa + selesai)', rupiah($omzet),         'success', 'fa-wallet'],
];
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    <?php if ($perluVerifikasi > 0): ?>
        <a href="<?= site_url('admin/sewa?status=menunggu_verifikasi') ?>" class="btn btn-sm btn-warning shadow-sm">
            <i class="fas fa-bell fa-sm"></i> <?= (int) $perluVerifikasi ?> pesanan perlu diverifikasi
        </a>
    <?php endif ?>
</div>

<div class="row">
    <?php foreach ($kartu as [$label, $nilai, $warna, $ikon]): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-<?= $warna ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-<?= $warna ?> text-uppercase mb-1"><?= esc($label) ?></div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc((string) $nilai) ?></div>
                        </div>
                        <div class="col-auto"><i class="fas <?= $ikon ?> fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Pesanan terbaru</h6>
        <a class="small" href="<?= site_url('admin/sewa') ?>">Lihat semua</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr><th>Kode</th><th>Periode</th><th class="text-right">Total</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                <?php if ($terbaru === []): ?>
                    <tr><td colspan="5" class="text-center text-gray-600">Belum ada pesanan.</td></tr>
                <?php endif ?>
                <?php foreach ($terbaru as $s): ?>
                    <tr>
                        <td class="font-weight-bold"><?= esc($s['kode']) ?></td>
                        <td><?= esc($s['tgl_ambil']) ?> s/d <?= esc($s['tgl_kembali']) ?></td>
                        <td class="text-right"><?= rupiah($s['total']) ?></td>
                        <td><?= label_status($s['status']) ?></td>
                        <td class="text-right"><a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/sewa/' . $s['id']) ?>">Buka</a></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
