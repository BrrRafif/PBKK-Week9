<?php $role = session()->get('role'); ?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard') ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="sidebar-brand-text mx-3">SIAKAD</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= url_is('dashboard') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <?php if ($role === 'admin') : ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Data Master</div>

        <li class="nav-item <?= url_is('admin/mahasiswa*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('admin/mahasiswa') ?>">
                <i class="fas fa-fw fa-user-graduate"></i>
                <span>Mahasiswa</span>
            </a>
        </li>
        <li class="nav-item <?= url_is('admin/dosen*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('admin/dosen') ?>">
                <i class="fas fa-fw fa-chalkboard-teacher"></i>
                <span>Dosen</span>
            </a>
        </li>
        <li class="nav-item <?= url_is('admin/matakuliah*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('admin/matakuliah') ?>">
                <i class="fas fa-fw fa-book"></i>
                <span>Mata Kuliah & Jadwal</span>
            </a>
        </li>
    <?php endif; ?>

    <?php if ($role === 'dosen') : ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Perkuliahan</div>

        <li class="nav-item <?= url_is('dosen/nilai*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('dosen/nilai') ?>">
                <i class="fas fa-fw fa-edit"></i>
                <span>Input Nilai</span>
            </a>
        </li>
    <?php endif; ?>

    <?php if ($role === 'mahasiswa') : ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Akademik</div>

        <li class="nav-item <?= url_is('mahasiswa/krs*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('mahasiswa/krs') ?>">
                <i class="fas fa-fw fa-clipboard-list"></i>
                <span>KRS</span>
            </a>
        </li>
        <li class="nav-item <?= url_is('mahasiswa/transkrip*') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('mahasiswa/transkrip') ?>">
                <i class="fas fa-fw fa-file-alt"></i>
                <span>Transkrip Mata Kuliah</span>
            </a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Akun</div>

    <li class="nav-item <?= url_is('profil*') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('profil') ?>">
            <i class="fas fa-fw fa-user"></i>
            <span>Profil</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Keluar</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
