<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$role = $user['role'];
$foto = $user['foto']
    ? base_url(\App\Models\UserModel::FOLDER_FOTO . $user['foto'])
    : 'https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/img/undraw_profile.svg';
?>

<h1 class="h3 mb-4 text-gray-800">Profil Saya</h1>

<div class="row">
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Foto Profil</h6>
            </div>
            <div class="card-body text-center">
                <img id="pratinjau" src="<?= esc($foto) ?>" alt="Foto profil" class="rounded-circle mb-3 border"
                    style="width: 150px; height: 150px; object-fit: cover;">
                <form action="<?= base_url('profil/foto') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="custom-file mb-2 text-left">
                        <input type="file" name="foto" id="foto" class="custom-file-input" accept="image/jpeg,image/png" required>
                        <label class="custom-file-label" for="foto">Pilih foto...</label>
                    </div>
                    <p class="small text-muted">Format JPG/PNG, maksimal 2 MB.</p>
                    <button type="submit" class="btn btn-primary btn-sm btn-block">Unggah Foto</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Diri</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th style="width: 35%;">Nama</th><td><?= esc($user['nama']) ?></td></tr>
                    <tr><th>Peran</th><td class="text-capitalize"><?= esc($role) ?></td></tr>
                    <tr><th>Username</th><td><?= esc($user['username']) ?></td></tr>
                    <?php if ($role === 'mahasiswa' && $detail) : ?>
                        <tr><th>NRP</th><td><?= esc($detail['nrp']) ?></td></tr>
                        <tr><th>Jurusan</th><td><?= esc($detail['nama_jurusan']) ?> (<?= esc($detail['singkatan']) ?>)</td></tr>
                        <tr><th>Angkatan</th><td><?= esc($detail['angkatan']) ?></td></tr>
                    <?php elseif ($role === 'dosen' && $detail) : ?>
                        <tr><th>NIDN</th><td><?= esc($detail['nidn']) ?></td></tr>
                        <tr><th>Jurusan</th><td><?= esc($detail['nama_jurusan']) ?> (<?= esc($detail['singkatan']) ?>)</td></tr>
                        <tr><th>Tanggal Lahir</th><td><?= date('d-m-Y', strtotime($detail['tanggal_lahir'])) ?></td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <?php if ($role === 'dosen' && $detail) : ?>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kontak</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('profil/kontak') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-row">
                            <div class="form-group col-md-7">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control"
                                    value="<?= esc(old('email', $detail['email'] ?? '')) ?>" maxlength="100">
                                <div class="text-danger small"><?= validation_show_error('email') ?></div>
                            </div>
                            <div class="form-group col-md-5">
                                <label for="no_hp">No. HP</label>
                                <input type="text" name="no_hp" id="no_hp" class="form-control" inputmode="numeric"
                                    value="<?= esc(old('no_hp', $detail['no_hp'] ?? '')) ?>" maxlength="15">
                                <div class="text-danger small"><?= validation_show_error('no_hp') ?></div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Kontak</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ganti Password</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('profil/password') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="password_lama">Password Lama</label>
                        <input type="password" name="password_lama" id="password_lama" class="form-control" required>
                        <div class="text-danger small"><?= validation_show_error('password_lama') ?></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="password_baru">Password Baru</label>
                            <input type="password" name="password_baru" id="password_baru" class="form-control" minlength="6" required>
                            <div class="text-danger small"><?= validation_show_error('password_baru') ?></div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="konfirmasi">Ulangi Password Baru</label>
                            <input type="password" name="konfirmasi" id="konfirmasi" class="form-control" minlength="6" required>
                            <div class="text-danger small"><?= validation_show_error('konfirmasi') ?></div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Ganti Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    $('#foto').on('change', function () {
        var file = this.files[0];
        if (!file) return;
        $(this).next('.custom-file-label').text(file.name);
        $('#pratinjau').attr('src', URL.createObjectURL(file));
    });
</script>
<?= $this->endSection() ?>
