<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-1 text-gray-800"><?= esc($mk['kode'] . ' - ' . $mk['nama']) ?></h1>
<p class="mb-4 text-gray-600">
    <?= $mk['sks'] ?> SKS &middot; Semester <?= $mk['semester'] ?> &middot;
    <?= esc($mk['hari']) ?>, <?= substr($mk['jam_mulai'], 0, 5) ?>-<?= substr($mk['jam_selesai'], 0, 5) ?> &middot; <?= esc($mk['ruang']) ?>
</p>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Peserta (<?= count($peserta) ?> mahasiswa)</h6>
            </div>
            <div class="card-body">
                <?php if (empty($peserta)) : ?>
                    <p class="text-muted mb-0">Belum ada mahasiswa yang mengambil mata kuliah ini.</p>
                <?php else : ?>
                    <form action="<?= base_url('dosen/nilai/' . $mk['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>NRP</th>
                                        <th>Nama</th>
                                        <th style="width: 130px;">Nilai Angka</th>
                                        <th class="text-center">Huruf</th>
                                        <th class="text-center">Bobot</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($peserta as $i => $p) : ?>
                                        <tr>
                                            <td class="text-center"><?= $i + 1 ?></td>
                                            <td><?= esc($p['nrp']) ?></td>
                                            <td><?= esc($p['nama']) ?></td>
                                            <td>
                                                <input type="number" name="nilai[<?= $p['id'] ?>]" class="form-control form-control-sm"
                                                    min="0" max="100" step="0.01"
                                                    value="<?= $p['nilai_angka'] !== null ? (float) $p['nilai_angka'] : '' ?>">
                                            </td>
                                            <td class="text-center">
                                                <?= $p['nilai_huruf'] ? '<span class="badge badge-success">' . esc($p['nilai_huruf']) . '</span>' : '<span class="text-muted">-</span>' ?>
                                            </td>
                                            <td class="text-center"><?= $p['bobot'] !== null ? number_format((float) $p['bobot'], 2) : '-' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <a href="<?= base_url('dosen/nilai') ?>" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Konversi Nilai</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-2">
                    <thead>
                        <tr><th>Angka</th><th class="text-center">Huruf</th><th class="text-center">Bobot</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>80 - 100</td><td class="text-center">A</td><td class="text-center">4,0</td></tr>
                        <tr><td>75 - 79</td><td class="text-center">AB</td><td class="text-center">3,5</td></tr>
                        <tr><td>70 - 74</td><td class="text-center">B</td><td class="text-center">3,0</td></tr>
                        <tr><td>65 - 69</td><td class="text-center">BC</td><td class="text-center">2,5</td></tr>
                        <tr><td>55 - 64</td><td class="text-center">C</td><td class="text-center">2,0</td></tr>
                        <tr><td>40 - 54</td><td class="text-center">D</td><td class="text-center">1,0</td></tr>
                        <tr><td>0 - 39</td><td class="text-center">E</td><td class="text-center">0</td></tr>
                    </tbody>
                </table>
                <p class="small text-muted mb-0">Kosongkan kolom nilai untuk menghapus nilai mahasiswa tersebut.</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
