<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Daftar<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="kotak-login">
    <h1 class="h4 fw-bold text-center mb-1" style="color: var(--hutan)">Daftar Penyewa</h1>
    <p class="text-center text-muted small mb-4">Buat akun untuk mulai menyewa alat.</p>

    <form method="post" action="<?= site_url('daftar') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="nama">Nama lengkap</label>
            <input id="nama" type="text" name="nama" class="form-control" value="<?= esc(old('nama')) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="no_hp">No. HP <span class="text-muted">(opsional)</span></label>
            <input id="no_hp" type="text" name="no_hp" class="form-control" value="<?= esc(old('no_hp')) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" minlength="6" required>
            <div class="form-text">Minimal 6 karakter.</div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="konfirmasi">Ulangi password</label>
            <input id="konfirmasi" type="password" name="konfirmasi" class="form-control" required>
        </div>
        <button class="btn btn-pr w-100">Daftar</button>
    </form>

    <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
</div>
<?= $this->endSection() ?>
