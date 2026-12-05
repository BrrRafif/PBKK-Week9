<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Pesanan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $daftarStatus = ['menunggu_pembayaran', 'menunggu_verifikasi', 'disewa', 'selesai', 'batal']; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-2 mb-sm-0 text-gray-800">Pesanan sewa</h1>
    <form method="get" action="<?= site_url('admin/sewa') ?>" class="form-inline">
        <select name="status" class="form-control form-control-sm mr-2">
            <option value="">Semua status</option>
            <?php foreach ($daftarStatus as $s): ?>
                <option value="<?= $s ?>" <?= $filter === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
            <?php endforeach ?>
        </select>
        <button class="btn btn-sm btn-primary"><i class="fas fa-filter fa-sm"></i> Filter</button>
    </form>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr><th>Kode</th><th>Dibuat</th><th>Periode</th><th class="text-right">Total</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($sewa as $s): ?>
                    <tr>
                        <td class="font-weight-bold"><?= esc($s['kode']) ?></td>
                        <td class="small"><?= esc($s['created_at']) ?></td>
                        <td><?= esc($s['tgl_ambil']) ?> s/d <?= esc($s['tgl_kembali']) ?></td>
                        <td class="text-right" data-order="<?= (int) $s['total'] ?>"><?= rupiah($s['total']) ?></td>
                        <td><?= label_status($s['status']) ?></td>
                        <td class="text-right"><a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/sewa/' . $s['id']) ?>">Detail</a></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
