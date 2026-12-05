<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-1 text-gray-800">Dashboard Mahasiswa</h1>
<?php if ($mahasiswa) : ?>
    <p class="mb-4 text-gray-600">
        NRP <?= esc($mahasiswa['nrp']) ?> &middot; <?= esc($mahasiswa['nama_jurusan']) ?> &middot; Angkatan <?= esc($mahasiswa['angkatan']) ?>
    </p>
<?php endif; ?>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">IPK</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($ringkasan['ipk'], 2) ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">SKS Lulus</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ringkasan['sks_lulus'] ?> SKS</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">SKS Diambil</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ringkasan['sks_total'] ?> / <?= $maks_sks ?> SKS</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Mata Kuliah</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ringkasan['jml_mk'] ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Jadwal Kuliah</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="thead-light">
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Kuliah</th>
                        <th class="text-center">SKS</th>
                        <th>Dosen</th>
                        <th>Ruang</th>
                        <th class="text-center">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($jadwal)) : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada mata kuliah. Silakan isi KRS terlebih dahulu.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($jadwal as $j) : ?>
                        <tr>
                            <td><?= esc($j['hari'] ?? '-') ?></td>
                            <td><?= $j['jam_mulai'] ? substr($j['jam_mulai'], 0, 5) . ' - ' . substr($j['jam_selesai'], 0, 5) : '-' ?></td>
                            <td><?= esc($j['kode']) ?> - <?= esc($j['nama_mk']) ?></td>
                            <td class="text-center"><?= esc($j['sks']) ?></td>
                            <td><?= esc($j['nama_dosen'] ?? '-') ?></td>
                            <td><?= esc($j['ruang'] ?? '-') ?></td>
                            <td class="text-center">
                                <?= $j['nilai_huruf'] ? '<span class="badge badge-success">' . esc($j['nilai_huruf']) . '</span>' : '<span class="badge badge-secondary">Belum</span>' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
