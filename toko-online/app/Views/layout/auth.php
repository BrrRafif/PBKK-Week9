<?php
$cfg = config('PasakRimba');
$panelStyle = $cfg->bgGunung !== ''
    ? "background-image: linear-gradient(rgba(20,45,33,.55), rgba(20,45,33,.55)), url('" . esc($cfg->bgGunung, 'attr') . "');"
    : '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $this->renderSection('title') ?> · <?= esc($cfg->nama) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="<?= base_url('css/pasakrimba.css') ?>" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-flex panel-gunung" style="<?= $panelStyle ?>">
                            <div class="mt-auto p-5 text-white">
                                <div class="h3 font-weight-bold mb-2"><i class="fas fa-campground"></i> <?= esc($cfg->nama) ?></div>
                                <p class="mb-0"><?= esc($cfg->tagline) ?>. Cek ketersediaan alat sesuai tanggal pendakianmu.</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <?php if ($pesan = session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success small"><?= esc($pesan) ?></div>
                                <?php endif ?>
                                <?php if ($pesan = session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger small"><?= esc($pesan) ?></div>
                                <?php endif ?>
                                <?php if ($daftarError = session()->getFlashdata('errors')): ?>
                                    <div class="alert alert-danger small">
                                        <ul class="mb-0 pl-3">
                                            <?php foreach ((array) $daftarError as $e): ?>
                                                <li><?= esc($e) ?></li>
                                            <?php endforeach ?>
                                        </ul>
                                    </div>
                                <?php endif ?>

                                <?= $this->renderSection('content') ?>

                                <hr>
                                <div class="text-center">
                                    <a class="small" href="<?= site_url('/') ?>"><i class="fas fa-arrow-left"></i> Kembali ke katalog</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
