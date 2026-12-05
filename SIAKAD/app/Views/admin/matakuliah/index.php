<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Mata Kuliah & Jadwal</h1>
    <a href="<?= base_url('admin/matakuliah/tambah') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Mata Kuliah
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Kuliah</h6>
        <?= $this->include('partials/filter_jurusan') ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm datatable" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th>Kode</th>
                        <th>Mata Kuliah</th>
                        <th>Jurusan</th>
                        <th class="text-center">SKS</th>
                        <th class="text-center">Smt</th>
                        <th>Dosen Pengampu</th>
                        <th>Jadwal</th>
                        <th>Ruang</th>
                        <th class="text-center">Peserta</th>
                        <th class="text-center" data-orderable="false" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($matakuliah as $mk) : ?>
                        <tr>
                            <td><?= esc($mk['kode']) ?></td>
                            <td><?= esc($mk['nama']) ?></td>
                            <td><span class="badge badge-info"><?= esc($mk['singkatan']) ?></span></td>
                            <td class="text-center"><?= $mk['sks'] ?></td>
                            <td class="text-center"><?= $mk['semester'] ?></td>
                            <td><?= $mk['nama_dosen'] ? esc($mk['nama_dosen']) : '<span class="badge badge-danger">Belum ada</span>' ?></td>
                            <td class="text-nowrap"><?= esc($mk['hari']) ?>, <?= substr($mk['jam_mulai'], 0, 5) ?>-<?= substr($mk['jam_selesai'], 0, 5) ?></td>
                            <td><?= esc($mk['ruang']) ?></td>
                            <td class="text-center"><?= $mk['jml_peserta'] ?></td>
                            <td class="text-center text-nowrap">
                                <a href="<?= base_url('admin/matakuliah/edit/' . $mk['id']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?= base_url('admin/matakuliah/hapus/' . $mk['id']) ?>" method="post" class="d-inline"
                                    onsubmit="return confirm('Hapus <?= esc($mk['nama'], 'js') ?>? <?= $mk['jml_peserta'] ?> data KRS untuk mata kuliah ini juga akan terhapus.')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
