<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Kartu Rencana Studi (KRS)</h1>

<?php $persen = $maks_sks > 0 ? min(100, round($total_sks / $maks_sks * 100)) : 0; ?>
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between small font-weight-bold mb-1">
            <span>SKS diambil</span>
            <span><?= $total_sks ?> / <?= $maks_sks ?> SKS</span>
        </div>
        <div class="progress">
            <div class="progress-bar bg-<?= $persen >= 100 ? 'danger' : 'primary' ?>" role="progressbar" style="width: <?= $persen ?>%"></div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Mata Kuliah yang Diambil</h6>
    </div>
    <div class="card-body">
        <?php if (empty($diambil)) : ?>
            <p class="text-muted mb-0">Belum ada mata kuliah. Pilih dari daftar di bawah.</p>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th class="text-center">SKS</th>
                            <th>Dosen</th>
                            <th>Jadwal</th>
                            <th>Ruang</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($diambil as $d) : ?>
                            <tr>
                                <td><?= esc($d['kode']) ?></td>
                                <td><?= esc($d['nama_mk']) ?></td>
                                <td class="text-center"><?= $d['sks'] ?></td>
                                <td><?= esc($d['nama_dosen'] ?? '-') ?></td>
                                <td class="text-nowrap"><?= esc($d['hari']) ?>, <?= substr($d['jam_mulai'], 0, 5) ?>-<?= substr($d['jam_selesai'], 0, 5) ?></td>
                                <td><?= esc($d['ruang']) ?></td>
                                <td class="text-center">
                                    <?php if ($d['nilai_huruf'] === null) : ?>
                                        <form action="<?= base_url('mahasiswa/krs/batal/' . $d['id']) ?>" method="post"
                                            onsubmit="return confirm('Batalkan <?= esc($d['nama_mk'], 'js') ?>?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Batal</button>
                                        </form>
                                    <?php else : ?>
                                        <span class="badge badge-success">Sudah dinilai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Mata Kuliah Tersedia di Jurusan Anda</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm datatable" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th>Kode</th>
                        <th>Mata Kuliah</th>
                        <th class="text-center">SKS</th>
                        <th class="text-center">Smt</th>
                        <th>Dosen</th>
                        <th>Jadwal</th>
                        <th class="text-center" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tersedia as $mk) : ?>
                        <tr>
                            <td><?= esc($mk['kode']) ?></td>
                            <td><?= esc($mk['nama']) ?></td>
                            <td class="text-center"><?= $mk['sks'] ?></td>
                            <td class="text-center"><?= $mk['semester'] ?></td>
                            <td><?= $mk['nama_dosen'] ? esc($mk['nama_dosen']) : '<span class="text-muted">Belum ada</span>' ?></td>
                            <td class="text-nowrap"><?= esc($mk['hari']) ?>, <?= substr($mk['jam_mulai'], 0, 5) ?>-<?= substr($mk['jam_selesai'], 0, 5) ?></td>
                            <td class="text-center">
                                <?php if (in_array($mk['id'], $id_diambil)) : ?>
                                    <span class="badge badge-secondary">Sudah diambil</span>
                                <?php elseif ($mk['dosen_id'] === null) : ?>
                                    <span class="badge badge-light">Belum dibuka</span>
                                <?php else : ?>
                                    <form action="<?= base_url('mahasiswa/krs/ambil') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="matakuliah_id" value="<?= $mk['id'] ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">Ambil</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="small text-muted mt-2 mb-0">
            Aturan: maksimal <?= $maks_sks ?> SKS, jadwal tidak boleh bentrok, dan mata kuliah yang sudah dinilai tidak bisa dibatalkan.
        </p>
    </div>
</div>

<?= $this->endSection() ?>
