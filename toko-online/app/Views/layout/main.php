<?php
$session = session();
$role    = $session->get('role');
$nama    = config('PasakRimba')->nama;
$jumlahKeranjang = array_sum($session->get('keranjang') ?? []);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> · <?= esc($nama) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/pasakrimba.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg pr-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">
            <i class="bi bi-tree-fill"></i> <?= esc($nama) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto">
                <?php if ($role === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/alat') ?>">Kelola Alat</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/sewa') ?>">Pesanan</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Katalog</a></li>
                    <?php if ($role === 'penyewa'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('keranjang') ?>">
                                <i class="bi bi-bag"></i> Keranjang
                                <?php if ($jumlahKeranjang > 0): ?>
                                    <span class="badge bg-warning text-dark"><?= (int) $jumlahKeranjang ?></span>
                                <?php endif ?>
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="<?= site_url('sewa') ?>">Sewa Saya</a></li>
                    <?php endif ?>
                <?php endif ?>
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                <?php if ($session->get('logged_in')): ?>
                    <li class="nav-item me-lg-3 d-flex flex-column align-items-lg-end small lh-sm">
                        <span class="badge bg-light text-success align-self-lg-end mb-1"><?= esc(ucfirst($role)) ?></span>
                        <span class="text-white-50"><?= esc($session->get('nama')) ?></span>
                    </li>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-light" href="<?= site_url('logout') ?>">Keluar</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('login') ?>">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-warning" href="<?= site_url('daftar') ?>">Daftar</a></li>
                <?php endif ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 pr-main">
    <?php if ($pesan = $session->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= esc($pesan) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif ?>
    <?php if ($pesan = $session->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?= esc($pesan) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif ?>
    <?php if ($daftarError = $session->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ((array) $daftarError as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="pr-footer text-center small py-4 mt-5">
    <?= esc($nama) ?> · <?= esc(config('PasakRimba')->tagline) ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
