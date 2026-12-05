<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php $edit = $dosen !== null; ?>

<h1 class="h3 mb-4 text-gray-800"><?= esc($title) ?></h1>

<div class="row">
    <div class="col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="<?= base_url($edit ? 'admin/dosen/update/' . $dosen['id'] : 'admin/dosen/simpan') ?>" method="post">
                    <?= csrf_field() ?>

                    <?php if ($edit) : ?>
                        <div class="form-group">
                            <label>NIDN</label>
                            <input type="text" class="form-control" value="<?= esc($dosen['nidn']) ?>" disabled>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="nama">Nama Lengkap (dengan gelar)</label>
                        <input type="text" name="nama" id="nama" class="form-control"
                            value="<?= esc(old('nama', $dosen['nama'] ?? '')) ?>" maxlength="100" required>
                        <div class="text-danger small"><?= validation_show_error('nama') ?></div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-7">
                            <label for="jurusan_id">Jurusan</label>
                            <select name="jurusan_id" id="jurusan_id" class="form-control" <?= $edit ? 'disabled' : 'required' ?>>
                                <option value="">-- Pilih jurusan --</option>
                                <?php foreach ($jurusan as $j) : ?>
                                    <option value="<?= $j['id'] ?>" <?= (string) old('jurusan_id', $dosen['jurusan_id'] ?? '') === (string) $j['id'] ? 'selected' : '' ?>>
                                        <?= esc($j['kode'] . ' - ' . $j['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="text-danger small"><?= validation_show_error('jurusan_id') ?></div>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                                value="<?= esc(old('tanggal_lahir', $dosen['tanggal_lahir'] ?? '')) ?>"
                                max="<?= date('Y-m-d', strtotime('-1 day')) ?>" <?= $edit ? 'disabled' : 'required' ?>>
                            <div class="text-danger small"><?= validation_show_error('tanggal_lahir') ?></div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-7">
                            <label for="email">Email <span class="text-muted small">(opsional)</span></label>
                            <input type="email" name="email" id="email" class="form-control"
                                value="<?= esc(old('email', $dosen['email'] ?? '')) ?>" maxlength="100">
                            <div class="text-danger small"><?= validation_show_error('email') ?></div>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="no_hp">No. HP <span class="text-muted small">(opsional)</span></label>
                            <input type="text" name="no_hp" id="no_hp" class="form-control" inputmode="numeric"
                                value="<?= esc(old('no_hp', $dosen['no_hp'] ?? '')) ?>" maxlength="15">
                            <div class="text-danger small"><?= validation_show_error('no_hp') ?></div>
                        </div>
                    </div>

                    <?php if ($edit) : ?>
                        <p class="small text-muted">Jurusan dan tanggal lahir tidak bisa diubah karena NIDN dibuat dari tanggal lahir.</p>
                    <?php else : ?>
                        <p class="small text-muted">
                            NIDN dibuat otomatis: kode <strong><?= esc(config('Siakad')->nidnKode) ?></strong> + tanggal lahir (DDMMYY) + nomor urut.
                            Username dan password awal sama dengan NIDN.
                        </p>
                    <?php endif; ?>

                    <a href="<?= base_url('admin/dosen') ?>" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
