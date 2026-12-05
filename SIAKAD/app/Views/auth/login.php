<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | SIAKAD</title>

    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="<?= base_url('css/siakad.css') ?>" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">

                            <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-center panel-login p-5">
                                <i class="fas fa-graduation-cap fa-4x mb-4"></i>
                                <h3 class="font-weight-bold">SIAKAD FTEIC</h3>
                                <p class="mb-4">Sistem Informasi Akademik untuk admin, dosen, dan mahasiswa.</p>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-2"><i class="fas fa-check mr-2"></i>Pengisian KRS online</li>
                                    <li class="mb-2"><i class="fas fa-check mr-2"></i>Input nilai oleh dosen</li>
                                    <li><i class="fas fa-check mr-2"></i>Transkrip dan IPK otomatis</li>
                                </ul>
                            </div>

                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-1">Selamat Datang</h1>
                                        <p class="small text-gray-600 mb-4">Masuk menggunakan NRP, NIDN, atau username admin.</p>
                                    </div>

                                    <?php if (session()->getFlashdata('error')) : ?>
                                        <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
                                    <?php endif; ?>
                                    <?php if (session()->getFlashdata('success')) : ?>
                                        <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
                                    <?php endif; ?>

                                    <form class="user" action="<?= base_url('login') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="form-group">
                                            <input type="text" name="username" class="form-control form-control-user"
                                                placeholder="NRP / NIDN / Username" value="<?= esc(old('username')) ?>" autofocus>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control form-control-user"
                                                placeholder="Password">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Masuk
                                        </button>
                                    </form>

                                    <hr>
                                    <p class="small text-gray-600 text-center mb-0">
                                        Password awal mahasiswa dan dosen sama dengan NRP / NIDN.
                                    </p>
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
