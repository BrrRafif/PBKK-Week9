<?php
$foto = session()->get('foto')
    ? base_url('uploads/foto/' . session()->get('foto'))
    : 'https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/img/undraw_profile.svg';
?>
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <span class="text-gray-600 small d-none d-sm-inline">
        <i class="far fa-calendar-alt mr-1"></i> <?= date('d-m-Y') ?>
    </span>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-flex flex-column align-items-end text-right" style="line-height: 1.2;">
                    <span class="badge badge-primary text-capitalize mb-1"><?= esc(session()->get('role')) ?></span>
                    <span class="text-gray-600 small"><?= esc(session()->get('nama')) ?></span>
                </span>
                <img class="img-profile rounded-circle" src="<?= esc($foto) ?>" alt="foto profil" style="object-fit: cover;">
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="<?= base_url('profil') ?>">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profil
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Keluar
                </a>
            </div>
        </li>
    </ul>
</nav>
