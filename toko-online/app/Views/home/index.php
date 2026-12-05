<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Katalog<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$bg        = config('PasakRimba')->bgGunung;
$heroStyle = $bg !== ''
    ? "background-image: linear-gradient(rgba(20,40,30,.55), rgba(20,40,30,.55)), url('" . esc($bg, 'attr') . "');"
    : '';
$role = session()->get('role');
$qsTanggal = http_build_query(array_filter(['ambil' => $ambil, 'kembali' => $kembali]));
?>

<section class="pr-hero" style="<?= $heroStyle ?>">
    <h1 class="display-6">Sewa alat camping &amp; pendakian</h1>
    <p class="lead mb-0">Tenda, sleeping bag, carrier, hingga headlamp. Cek ketersediaan sesuai tanggal pendakianmu.</p>
</section>

<form class="card card-body border-0 shadow-sm mb-4" method="get" action="<?= site_url('/') ?>">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label small">Cari alat</label>
            <input type="text" name="q" class="form-control" value="<?= esc($q) ?>" placeholder="tenda, carrier">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Tanggal ambil</label>
            <input type="date" name="ambil" class="form-control" value="<?= esc($ambil) ?>" min="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Tanggal kembali</label>
            <input type="date" name="kembali" class="form-control" value="<?= esc($kembali) ?>" min="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-pr w-100">Cari</button>
        </div>
    </div>
    <div class="form-text">Isi kedua tanggal untuk melihat stok yang benar-benar tersedia.</div>
</form>

<?php if ($tersedia !== null): ?>
    <div class="alert alert-info small py-2">Menampilkan ketersediaan untuk <?= esc($ambil) ?> sampai <?= esc($kembali) ?>.</div>
<?php elseif ($ambil !== '' || $kembali !== ''): ?>
    <div class="alert alert-warning small py-2">Lengkapi kedua tanggal dengan benar untuk melihat ketersediaan.</div>
<?php endif ?>

<?php if ($alat === []): ?>
    <p class="text-muted">Tidak ada alat yang cocok dengan pencarian.</p>
<?php endif ?>

<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
    <?php foreach ($alat as $a): ?>
        <?php
        $id    = (int) $a['id'];
        $sisa  = $tersedia[$id] ?? null;
        $habis = (int) $a['stok'] === 0 || $sisa === 0;
        $link  = site_url('alat/' . $id) . ($qsTanggal !== '' ? '?' . $qsTanggal : '');
        ?>
        <div class="col">
            <div class="kartu-alat d-flex flex-column">
                <a href="<?= $link ?>">
                    <?php if (! empty($a['foto'])): ?>
                        <img src="<?= foto_alat($a['foto']) ?>" class="foto" alt="<?= esc($a['nama']) ?>">                    <?php else: ?>
                        <div class="foto-kosong"><i class="bi bi-tree"></i></div>
                    <?php endif ?>
                </a>

                <div class="p-3 d-flex flex-column flex-grow-1">
                    <span class="badge badge-kategori align-self-start mb-2"><?= esc($a['kategori']) ?></span>
                    <h2 class="h6 fw-bold mb-1">
                        <a class="text-decoration-none text-dark" href="<?= $link ?>"><?= esc($a['nama']) ?></a>
                    </h2>
                    <div class="text-muted small mb-2"><?= rupiah($a['harga_per_hari']) ?> / hari</div>

                    <div class="small mt-auto mb-2">
                        <?php if ($sisa !== null): ?>
                            <?php if ($sisa > 0): ?>
                                <span class="stok-ada">Tersisa <?= $sisa ?> unit</span>
                            <?php else: ?>
                                <span class="stok-habis">Habis pada tanggal ini</span>
                            <?php endif ?>
                        <?php else: ?>
                            <?= (int) $a['stok'] > 0 ? 'Stok total ' . (int) $a['stok'] . ' unit' : '<span class="stok-habis">Habis</span>' ?>
                        <?php endif ?>
                    </div>

                    <?php if ($role === 'penyewa'): ?>
                        <form method="post" action="<?= site_url('keranjang/tambah') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="alat_id" value="<?= $id ?>">
                            <input type="hidden" name="qty" value="1">
                            <button class="btn btn-sm btn-pr w-100" <?= $habis ? 'disabled' : '' ?>>
                                <i class="bi bi-bag-plus"></i> Tambah ke keranjang
                            </button>
                        </form>
                    <?php elseif ($role === null): ?>
                        <a class="btn btn-sm btn-outline-secondary w-100" href="<?= site_url('login') ?>">Masuk untuk menyewa</a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
