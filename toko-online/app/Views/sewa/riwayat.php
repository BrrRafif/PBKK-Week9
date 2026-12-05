<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Sewa Saya<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="h4 fw-bold mb-3" style="color: var(--hutan)">Sewa saya</h1>

<?php if ($sewa === []): ?>
    <div class="card card-body border-0 shadow-sm text-center py-5">
        <p class="mb-3">Belum ada pesanan sewa.</p>
        <div><a class="btn btn-pr" href="<?= site_url('/') ?>">Mulai cari alat</a></div>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle bg-white shadow-sm">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Periode</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($sewa as $s): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($s['kode']) ?></td>
                    <td><?= esc($s['tgl_ambil']) ?> s/d <?= esc($s['tgl_kembali']) ?> <span class="text-muted small">(<?= (int) $s['lama_hari'] ?> hari)</span></td>
                    <td class="text-end"><?= rupiah($s['total']) ?></td>
                    <td><?= label_status($s['status']) ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('sewa/' . $s['id']) ?>">Detail</a></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
