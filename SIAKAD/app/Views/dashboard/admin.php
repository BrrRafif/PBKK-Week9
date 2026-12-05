<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Dashboard Admin</h1>

<div class="row">
    <?php
    $kartu = [
        ['Mahasiswa', $jml_mahasiswa, 'primary', 'fa-user-graduate'],
        ['Dosen', $jml_dosen, 'success', 'fa-chalkboard-teacher'],
        ['Mata Kuliah', $jml_matakuliah, 'info', 'fa-book'],
        ['Pengambilan KRS', $jml_krs, 'warning', 'fa-clipboard-list'],
    ];
    foreach ($kartu as [$label, $jumlah, $warna, $ikon]) : ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-<?= $warna ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-<?= $warna ?> text-uppercase mb-1"><?= $label ?></div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas <?= $ikon ?> fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Rekap per Jurusan (FTEIC)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead class="thead-light">
                    <tr>
                        <th class="text-center">Kode NRP</th>
                        <th>Singkatan</th>
                        <th>Jurusan</th>
                        <th class="text-center">Mahasiswa</th>
                        <th class="text-center">Dosen</th>
                        <th class="text-center">Mata Kuliah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rekap as $r) : ?>
                        <tr>
                            <td class="text-center"><?= esc($r['kode']) ?></td>
                            <td><?= esc($r['singkatan']) ?></td>
                            <td><?= esc($r['nama']) ?></td>
                            <td class="text-center"><?= $r['jml_mahasiswa'] ?></td>
                            <td class="text-center"><?= $r['jml_dosen'] ?></td>
                            <td class="text-center"><?= $r['jml_matakuliah'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
