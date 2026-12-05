<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-1 text-gray-800">Transkrip Mata Kuliah</h1>
<?php if ($mahasiswa) : ?>
    <p class="mb-4 text-gray-600">
        <?= esc($mahasiswa['nama']) ?> &middot; NRP <?= esc($mahasiswa['nrp']) ?> &middot; <?= esc($mahasiswa['nama_jurusan']) ?>
    </p>
<?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">IPK</div>
                <div class="h4 mb-0 font-weight-bold text-gray-800"><?= number_format($ringkasan['ipk'], 2) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">SKS Lulus</div>
                <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $ringkasan['sks_lulus'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">SKS Sudah Dinilai</div>
                <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $ringkasan['sks_dinilai'] ?> / <?= $ringkasan['sks_total'] ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Nilai</h6>
    </div>
    <div class="card-body">
        <?php if (empty($transkrip)) : ?>
            <p class="text-muted mb-0">Belum ada mata kuliah yang diambil.</p>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">Smt</th>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">Nilai</th>
                            <th class="text-center">Huruf</th>
                            <th class="text-center">Bobot</th>
                            <th class="text-center">SKS x Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transkrip as $k) : ?>
                            <?php $dinilai = $k['nilai_huruf'] !== null; ?>
                            <tr>
                                <td class="text-center"><?= $k['semester'] ?></td>
                                <td><?= esc($k['kode']) ?></td>
                                <td><?= esc($k['nama_mk']) ?></td>
                                <td class="text-center"><?= $k['sks'] ?></td>
                                <td class="text-center"><?= $dinilai ? (float) $k['nilai_angka'] : '-' ?></td>
                                <td class="text-center">
                                    <?php if ($dinilai) : ?>
                                        <span class="badge badge-<?= $k['nilai_huruf'] === 'E' ? 'danger' : 'success' ?>"><?= esc($k['nilai_huruf']) ?></span>
                                    <?php else : ?>
                                        <span class="badge badge-secondary">Belum</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><?= $dinilai ? number_format((float) $k['bobot'], 2) : '-' ?></td>
                                <td class="text-center"><?= $dinilai ? number_format($k['bobot'] * $k['sks'], 2) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="font-weight-bold">
                        <tr>
                            <td colspan="3" class="text-right">Total (yang sudah dinilai)</td>
                            <td class="text-center"><?= $ringkasan['sks_dinilai'] ?></td>
                            <td colspan="3"></td>
                            <td class="text-center"><?= number_format($ringkasan['total_mutu'], 2) ?></td>
                        </tr>
                        <tr>
                            <td colspan="7" class="text-right">IPK = <?= number_format($ringkasan['total_mutu'], 2) ?> / <?= $ringkasan['sks_dinilai'] ?></td>
                            <td class="text-center"><?= number_format($ringkasan['ipk'], 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
