<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($title ?? 'SIAKAD') ?> | SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="<?= base_url('css/siakad.css') ?>" rel="stylesheet">

    <?= $this->renderSection('css') ?>
</head>

<body id="page-top">

    <div id="wrapper">

        <?= $this->include('layout/sidebar') ?>
            <script>
                try {
                    if (localStorage.getItem('sidebarKecil') === '1') {
                        document.body.classList.add('sidebar-toggled');
                        document.getElementById('accordionSidebar').classList.add('toggled');
                    }
                } catch (e) {}
            </script>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <?= $this->include('layout/topbar') ?>

                <div class="container-fluid">
                    <?= $this->include('layout/alert') ?>
                    <?= $this->renderSection('content') ?>
                </div>

            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>&copy; <?= date('Y') ?> SIAKAD Kampus</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Keluar dari aplikasi?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Keluar" jika Anda ingin mengakhiri sesi ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="<?= base_url('logout') ?>">Keluar</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery.easing@1.4.1/jquery.easing.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
    
    <script>
        $('#sidebarToggle, #sidebarToggleTop').on('click', function () {
            try {
                localStorage.setItem('sidebarKecil', $('#accordionSidebar').hasClass('toggled') ? '1' : '0');
            } catch (e) {}
        });
    </script>

    <script>
        $(function () {
            $('.datatable').DataTable({
                pageLength: 10,
                language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
            });
        });
    </script>

    <?= $this->renderSection('js') ?>
</body>

</html>
