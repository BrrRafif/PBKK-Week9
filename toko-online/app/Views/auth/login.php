<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Masuk<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="kotak-login">
    <h1 class="h4 fw-bold text-center mb-1" style="color: var(--hutan)">Masuk</h1>
    <p class="text-center text-muted small mb-4">Masuk untuk menyewa alat atau mengelola toko.</p>

    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-pr w-100">Masuk</button>
    </form>

    <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="<?= site_url('daftar') ?>">Daftar sebagai penyewa</a></p>
</div>
<?= $this->endSection() ?>
