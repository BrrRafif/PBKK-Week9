<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?><?= $alat ? 'Ubah alat' : 'Tambah alat' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$isEdit = $alat !== null;
$action = $isEdit ? site_url('admin/alat/' . $alat['id']) : site_url('admin/alat');
$nilai  = fn (string $field, $default = '') => old($field, $isEdit ? ($alat[$field] ?? $default) : $default);
?>
<h1 class="h3 mb-4 text-gray-800"><?= $isEdit ? 'Ubah alat' : 'Tambah alat' ?></h1>

<div class="card shadow mb-4" style="max-width: 820px">
    <div class="card-body">
        <form method="post" action="<?= $action ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="kode">Kode</label>
                    <input id="kode" type="text" name="kode" class="form-control text-uppercase" maxlength="20" value="<?= esc($nilai('kode')) ?>" required>
                </div>
                <div class="form-group col-md-8">
                    <label for="nama">Nama alat</label>
                    <input id="nama" type="text" name="nama" class="form-control" minlength="3" maxlength="120" value="<?= esc($nilai('nama')) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="form-control" required>
                        <?php foreach (\App\Models\AlatModel::KATEGORI as $k): ?>
                            <option value="<?= $k ?>" <?= $nilai('kategori', 'lainnya') === $k ? 'selected' : '' ?>><?= ucfirst($k) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label for="harga_per_hari">Harga sewa / hari (Rp)</label>
                    <input id="harga_per_hari" type="number" name="harga_per_hari" class="form-control" min="1" value="<?= esc($nilai('harga_per_hari')) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="stok">Stok (unit)</label>
                    <input id="stok" type="number" name="stok" class="form-control" min="0" value="<?= esc($nilai('stok', 0)) ?>" required>
                </div>
                <div class="form-group col-12">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"><?= esc($nilai('deskripsi')) ?></textarea>
                </div>
                <div class="form-group col-12">
                    <label for="foto">Foto <span class="text-gray-600 small">(JPG/PNG, maks. 2 MB)</span></label>
                    <?php if ($isEdit && ! empty($alat['foto'])): ?>
                        <div class="mb-2">
                            <img src="<?= foto_alat($alat['foto']) ?>" alt="" style="width:120px;aspect-ratio:4/3;object-fit:cover" class="rounded">
                            <small class="form-text text-gray-600">Kosongkan jika tidak ingin mengganti foto.</small>
                        </div>
                    <?php endif ?>
                    <input id="foto" type="file" name="foto" class="form-control-file" accept=".jpg,.jpeg,.png">
                </div>

                <div class="form-group col-12">
                    <label for="foto_url">Atau link gambar (hotlink) <span class="text-gray-600 small">(dipakai jika tidak upload file)</span></label>
                    <?php $fotoLama = $isEdit ? (string) ($alat['foto'] ?? '') : ''; ?>
                    <input id="foto_url" type="url" name="foto_url" class="form-control" maxlength="255"
                        placeholder="https://images.unsplash.com/photo-...?w=600&h=450&fit=crop"
                        value="<?= esc(old('foto_url', preg_match('#^https?://#i', $fotoLama) ? $fotoLama : '')) ?>">
                </div>
            </div>

            <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a class="btn btn-outline-secondary ml-2" href="<?= site_url('admin/alat') ?>">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
