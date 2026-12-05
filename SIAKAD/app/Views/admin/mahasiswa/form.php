<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php $edit = $mhs !== null; ?>

<h1 class="h3 mb-4 text-gray-800"><?= esc($title) ?></h1>

<div class="row">
    <div class="col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="<?= base_url($edit ? 'admin/mahasiswa/update/' . $mhs['id'] : 'admin/mahasiswa/simpan') ?>" method="post">
                    <?= csrf_field() ?>

                    <?php if ($edit) : ?>
                        <div class="form-group">
                            <label>NRP</label>
                            <input type="text" class="form-control" value="<?= esc($mhs['nrp']) ?>" disabled>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control"
                            value="<?= esc(old('nama', $mhs['nama'] ?? '')) ?>" maxlength="100" required>
                        <div class="text-danger small"><?= validation_show_error('nama') ?></div>
                    </div>

                    <div class="form-group">
                        <label for="jurusan_id">Jurusan</label>
                        <select name="jurusan_id" id="jurusan_id" class="form-control" <?= $edit ? 'disabled' : 'required' ?>>
                            <option value="">-- Pilih jurusan --</option>
                            <?php foreach ($jurusan as $j) : ?>
                                <option value="<?= $j['id'] ?>" <?= (string) old('jurusan_id', $mhs['jurusan_id'] ?? '') === (string) $j['id'] ? 'selected' : '' ?>>
                                    <?= esc($j['kode'] . ' - ' . $j['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="text-danger small"><?= validation_show_error('jurusan_id') ?></div>
                    </div>

                    <div class="form-group">
                        <label for="angkatan">Angkatan</label>
                        <input type="number" name="angkatan" id="angkatan" class="form-control"
                            value="<?= esc(old('angkatan', $mhs['angkatan'] ?? date('Y'))) ?>"
                            min="2000" max="<?= date('Y') + 1 ?>" <?= $edit ? 'disabled' : 'required' ?>>
                        <div class="text-danger small"><?= validation_show_error('angkatan') ?></div>
                    </div>

                    <?php if ($edit) : ?>
                        <p class="small text-muted">Jurusan dan angkatan tidak bisa diubah karena sudah menjadi bagian dari NRP.</p>
                    <?php else : ?>
                        <p class="small text-muted">
                            NRP dibuat otomatis: <strong>50</strong> + kode jurusan + 2 digit angkatan + <strong>1</strong> + nomor urut.
                            Username dan password awal sama dengan NRP.
                        </p>
                    <?php endif; ?>

                    <a href="<?= base_url('admin/mahasiswa') ?>" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
