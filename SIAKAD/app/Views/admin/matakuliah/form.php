<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$edit = $mk !== null;
// Nilai lama (setelah gagal validasi) atau nilai dari database
$v = static fn (string $field, $default = '') => old($field, $mk[$field] ?? $default);
?>

<h1 class="h3 mb-4 text-gray-800"><?= esc($title) ?></h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="<?= base_url($edit ? 'admin/matakuliah/update/' . $mk['id'] : 'admin/matakuliah/simpan') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="jurusan_id">Jurusan</label>
                        <select name="jurusan_id" id="jurusan_id" class="form-control" required>
                            <option value="">-- Pilih jurusan --</option>
                            <?php foreach ($jurusan as $j) : ?>
                                <option value="<?= $j['id'] ?>" <?= (string) $v('jurusan_id') === (string) $j['id'] ? 'selected' : '' ?>>
                                    <?= esc($j['kode'] . ' - ' . $j['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="text-danger small"><?= validation_show_error('jurusan_id') ?></div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="kode">Kode</label>
                            <input type="text" name="kode" id="kode" class="form-control text-uppercase"
                                value="<?= esc($v('kode')) ?>" maxlength="10" required>
                            <div class="text-danger small"><?= validation_show_error('kode') ?></div>
                        </div>
                        <div class="form-group col-md-8">
                            <label for="nama">Nama Mata Kuliah</label>
                            <input type="text" name="nama" id="nama" class="form-control"
                                value="<?= esc($v('nama')) ?>" maxlength="100" required>
                            <div class="text-danger small"><?= validation_show_error('nama') ?></div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="sks">SKS</label>
                            <input type="number" name="sks" id="sks" class="form-control" min="1" max="6"
                                value="<?= esc($v('sks', 3)) ?>" required>
                            <div class="text-danger small"><?= validation_show_error('sks') ?></div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="semester">Semester</label>
                            <input type="number" name="semester" id="semester" class="form-control" min="1" max="8"
                                value="<?= esc($v('semester', 1)) ?>" required>
                            <div class="text-danger small"><?= validation_show_error('semester') ?></div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="dosen_id">Dosen Pengampu</label>
                            <select name="dosen_id" id="dosen_id" class="form-control">
                                <option value="">-- Belum ditentukan --</option>
                                <?php foreach ($dosen as $d) : ?>
                                    <option value="<?= $d['id'] ?>" <?= (string) $v('dosen_id') === (string) $d['id'] ? 'selected' : '' ?>>
                                        [<?= esc($d['singkatan']) ?>] <?= esc($d['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Pilih dosen dari jurusan yang sama dengan mata kuliah.</small>
                            <div class="text-danger small"><?= validation_show_error('dosen_id') ?></div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="hari">Hari</label>
                            <select name="hari" id="hari" class="form-control" required>
                                <?php foreach ($hari as $h) : ?>
                                    <option value="<?= $h ?>" <?= $v('hari') === $h ? 'selected' : '' ?>><?= $h ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="text-danger small"><?= validation_show_error('hari') ?></div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="jam_mulai">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control"
                                value="<?= esc(substr((string) $v('jam_mulai'), 0, 5)) ?>" required>
                            <div class="text-danger small"><?= validation_show_error('jam_mulai') ?></div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="jam_selesai">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control"
                                value="<?= esc(substr((string) $v('jam_selesai'), 0, 5)) ?>" required>
                            <div class="text-danger small"><?= validation_show_error('jam_selesai') ?></div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="ruang">Ruang</label>
                            <input type="text" name="ruang" id="ruang" class="form-control"
                                value="<?= esc($v('ruang')) ?>" maxlength="20" required>
                            <div class="text-danger small"><?= validation_show_error('ruang') ?></div>
                        </div>
                    </div>

                    <a href="<?= base_url('admin/matakuliah') ?>" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

