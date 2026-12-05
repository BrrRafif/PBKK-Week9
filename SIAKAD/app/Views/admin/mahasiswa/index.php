<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Mahasiswa</h1>
    <a href="<?= base_url('admin/mahasiswa/tambah') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Mahasiswa
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Mahasiswa</h6>
        <?= $this->include('partials/filter_jurusan') ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm datatable" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th>NRP</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th class="text-center">Angkatan</th>
                        <th class="text-center" data-orderable="false" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mahasiswa as $m) : ?>
                        <tr>
                            <td><?= esc($m['nrp']) ?></td>
                            <td><?= esc($m['nama']) ?></td>
                            <td><span class="badge badge-info"><?= esc($m['singkatan']) ?></span> <?= esc($m['nama_jurusan']) ?></td>
                            <td class="text-center"><?= esc($m['angkatan']) ?></td>
                            <td class="text-center text-nowrap">
                                <a href="<?= base_url('admin/mahasiswa/edit/' . $m['id']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?= base_url('admin/mahasiswa/hapus/' . $m['id']) ?>" method="post" class="d-inline"
                                    onsubmit="return confirm('Hapus <?= esc($m['nama'], 'js') ?>? Akun dan KRS-nya juga akan terhapus.')">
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
