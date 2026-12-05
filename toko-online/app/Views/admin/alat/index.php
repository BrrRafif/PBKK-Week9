<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Kelola Alat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kelola alat</h1>
    <a class="btn btn-sm btn-primary shadow-sm" href="<?= site_url('admin/alat/tambah') ?>">
        <i class="fas fa-plus fa-sm"></i> Tambah alat
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th class="text-right">Harga / hari</th>
                        <th class="text-right">Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($alat as $a): ?>
                    <tr>
                        <td><?= esc($a['kode']) ?></td>
                        <td class="font-weight-bold text-gray-900"><?= esc($a['nama']) ?></td>
                        <td><span class="badge badge-kategori"><?= esc($a['kategori']) ?></span></td>
                        <td class="text-right" data-order="<?= (int) $a['harga_per_hari'] ?>"><?= rupiah($a['harga_per_hari']) ?></td>
                        <td class="text-right"><?= (int) $a['stok'] ?></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/alat/' . $a['id'] . '/ubah') ?>">
                                <i class="fas fa-edit"></i> Ubah
                            </a>
                            <form method="post" action="<?= site_url('admin/alat/' . $a['id'] . '/hapus') ?>" class="d-inline"
                                  onsubmit="return confirm('Hapus alat ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
