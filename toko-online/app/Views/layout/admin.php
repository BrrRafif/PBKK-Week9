<?php
// Layout panel admin (SB Admin 2). Halaman toko memakai layout/main.php.
$session = session();
$role    = $session->get('role');
$cfg     = config('PasakRimba');

// Penanda menu aktif berdasarkan URL sekarang
$path  = trim(uri_string(), '/');
$aktif = static function (string $menu, bool $persis = false) use ($path): string {
    if ($persis) {
        return $path === $menu ? 'active' : '';
    }

    return ($path === $menu || str_starts_with($path, $menu . '/')) ? 'active' : '';
};
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $this->renderSection('title') ?> · Admin <?= esc($cfg->nama) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="<?= base_url('css/pasakrimba.css') ?>" rel="stylesheet">
</head>
<body id="page-top" class="pr-admin">
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center"
           href="<?= site_url('admin') ?>">
            <div class="sidebar-brand-icon"><i class="fas fa-tree"></i></div>
            <div class="sidebar-brand-text mx-3"><?= esc($cfg->nama) ?></div>
        </a>

        <hr class="sidebar-divider my-0">

        <li class="nav-item <?= $aktif('admin', true) ?>">
            <a class="nav-link" href="<?= site_url('admin') ?>"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
        </li>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Kelola</div>
        <li class="nav-item <?= $aktif('admin/alat') ?>">
            <a class="nav-link" href="<?= site_url('admin/alat') ?>"><i class="fas fa-fw fa-toolbox"></i><span>Alat</span></a>
        </li>
        <li class="nav-item <?= $aktif('admin/sewa') ?>">
            <a class="nav-link" href="<?= site_url('admin/sewa') ?>"><i class="fas fa-fw fa-receipt"></i><span>Pesanan Sewa</span></a>
        </li>
        <hr class="sidebar-divider">
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/') ?>" target="_blank"><i class="fas fa-fw fa-store"></i><span>Lihat Toko</span></a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle" aria-label="Ciutkan sidebar"></button>
        </div>
    </ul>
    <script>
        // Kembalikan status sidebar (diciutkan/dibuka) dari kunjungan sebelumnya
        try {
            if (localStorage.getItem('pr-sidebar') === '1') {
                document.body.classList.add('sidebar-toggled');
                document.getElementById('accordionSidebar').classList.add('toggled');
            }
        } catch (e) {}
    </script>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" aria-label="Menu">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ml-auto">
                    <?php if ($session->get('logged_in')): ?>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-flex flex-column align-items-end" style="line-height:1.2">
                                    <span class="badge badge-primary text-capitalize mb-1"><?= esc($role) ?></span>
                                    <span class="text-gray-600 small"><?= esc($session->get('nama')) ?></span>
                                </span>
                                <i class="fas fa-user-circle fa-2x text-gray-400"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <span class="dropdown-item-text d-lg-none small">
                                    <?= esc($session->get('nama')) ?> (<?= esc(ucfirst($role)) ?>)
                                </span>
                                <div class="dropdown-divider d-lg-none"></div>
                                <a class="dropdown-item" href="<?= site_url('logout') ?>">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Keluar
                                </a>
                            </div>
                        </li>
                    <?php endif ?>
                </ul>
            </nav>

            <div class="container-fluid">
                <?php if ($pesan = $session->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show"><?= esc($pesan) ?>
                        <button type="button" class="close" data-dismiss="alert">&times;</button></div>
                <?php endif ?>
                <?php if ($pesan = $session->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show"><?= esc($pesan) ?>
                        <button type="button" class="close" data-dismiss="alert">&times;</button></div>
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
            </div>
        </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span><?= esc($cfg->nama) ?> · <?= esc($cfg->tagline) ?></span>
                </div>
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery.easing@1.4.1/jquery.easing.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
<script>
    // Simpan status sidebar setiap kali tombol ciutkan diklik
    $('#sidebarToggle, #sidebarToggleTop').on('click', function () {
        try {
            localStorage.setItem('pr-sidebar', $('#accordionSidebar').hasClass('toggled') ? '1' : '0');
        } catch (e) {}
    });

    // Tabel dengan class .datatable bisa dicari dan diurutkan
    $('.datatable').DataTable({
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' },
        order: []
    });
</script>
</body>
</html>
