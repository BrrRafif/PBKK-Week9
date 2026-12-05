<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-1 text-gray-800">Dashboard Dosen</h1>
<?php if ($dosen) : ?>
    <p class="mb-4 text-gray-600">
        NIDN <?= esc($dosen['nidn']) ?> &middot; <?= esc($dosen['nama_jurusan']) ?>
    </p>
<?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Mata Kuliah Diampu</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jml_mk ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Peserta</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jml_peserta ?> mahasiswa</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Belum Dinilai</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $belum_dinilai ?> mahasiswa</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Jadwal Mengajar</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="thead-light">
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kode</th>
                        <th>Mata Kuliah</th>
                        <th class="text-center">SKS</th>
                        <th>Ruang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($matakuliah)) : ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Anda belum mengampu mata kuliah.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($matakuliah as $mk) : ?>
                        <tr>
                            <td><?= esc($mk['hari'] ?? '-') ?></td>
                            <td><?= $mk['jam_mulai'] ? substr($mk['jam_mulai'], 0, 5) . ' - ' . substr($mk['jam_selesai'], 0, 5) : '-' ?></td>
                            <td><?= esc($mk['kode']) ?></td>
                            <td><?= esc($mk['nama']) ?></td>
                            <td class="text-center"><?= esc($mk['sks']) ?></td>
                            <td><?= esc($mk['ruang'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
