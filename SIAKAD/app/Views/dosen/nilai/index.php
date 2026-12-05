<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Input Nilai</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Mata Kuliah yang Anda Ampu</h6>
    </div>
    <div class="card-body">
        <?php if (empty($matakuliah)) : ?>
            <p class="text-muted mb-0">Anda belum ditugaskan mengampu mata kuliah. Hubungi admin.</p>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">Smt</th>
                            <th>Jadwal</th>
                            <th class="text-center">Peserta</th>
                            <th class="text-center">Status Nilai</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matakuliah as $mk) : ?>
                            <?php $lengkap = $mk['jml_peserta'] > 0 && $mk['jml_dinilai'] == $mk['jml_peserta']; ?>
                            <tr>
                                <td><?= esc($mk['kode']) ?></td>
                                <td><?= esc($mk['nama']) ?></td>
                                <td class="text-center"><?= $mk['sks'] ?></td>
                                <td class="text-center"><?= $mk['semester'] ?></td>
                                <td class="text-nowrap"><?= esc($mk['hari']) ?>, <?= substr($mk['jam_mulai'], 0, 5) ?>-<?= substr($mk['jam_selesai'], 0, 5) ?></td>
                                <td class="text-center"><?= $mk['jml_peserta'] ?></td>
                                <td class="text-center">
                                    <span class="badge badge-<?= $lengkap ? 'success' : 'warning' ?>">
                                        <?= $mk['jml_dinilai'] ?> / <?= $mk['jml_peserta'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('dosen/nilai/' . $mk['id']) ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit fa-sm mr-1"></i> Nilai
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
