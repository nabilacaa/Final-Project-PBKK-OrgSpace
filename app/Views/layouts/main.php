<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'OrgSpace') ?> · OrgSpace</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<?php
$menu = [
    ['dashboard', 'speedometer2', 'Dashboard', ['admin', 'pengurus', 'anggota']],
    ['anggota', 'people', 'Anggota', ['admin', 'pengurus']],
    ['departemen', 'diagram-3', 'Departemen', ['admin']],
    ['proker', 'kanban', 'Program Kerja', ['admin', 'pengurus', 'anggota']],
    ['rapat', 'calendar-check', 'Rapat & Presensi', ['admin', 'pengurus', 'anggota']],
    ['anggaran', 'wallet2', 'Anggaran', ['admin', 'pengurus']],
    ['laporan', 'file-earmark-pdf', 'Laporan PDF', ['admin', 'pengurus']],
    ['profil', 'person-circle', 'Profil Saya', ['admin', 'pengurus', 'anggota']],
];
$segment = service('uri')->getSegment(1);
?>
<!-- Topbar (mobile) -->
<nav class="navbar navbar-dark bg-brand d-lg-none sticky-top">
    <div class="container-fluid">
        <button class="btn btn-link text-white p-0" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Menu">
            <i class="bi bi-list fs-3"></i>
        </button>
        <span class="navbar-brand mb-0 fw-bold">OrgSpace</span>
        <span></span>
    </div>
</nav>

<div class="d-flex">
    <!-- Sidebar: offcanvas di mobile, statis di desktop -->
    <aside class="offcanvas-lg offcanvas-start sidebar bg-brand text-white" tabindex="-1" id="sidebar">
        <div class="offcanvas-header d-lg-none">
            <h5 class="offcanvas-title fw-bold">OrgSpace</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3">
            <a href="<?= site_url('dashboard') ?>" class="d-none d-lg-flex align-items-center gap-2 mb-4 text-white text-decoration-none">
                <i class="bi bi-buildings fs-3"></i><span class="fs-4 fw-bold">OrgSpace</span>
            </a>
            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <?php foreach ($menu as [$url, $icon, $label, $roles]) : ?>
                    <?php if (has_role(...$roles)) : ?>
                        <li class="nav-item">
                            <a href="<?= site_url($url) ?>" class="nav-link text-white <?= $segment === $url ? 'active' : '' ?>">
                                <i class="bi bi-<?= $icon ?> me-2"></i><?= $label ?>
                            </a>
                        </li>
                    <?php endif ?>
                <?php endforeach ?>
            </ul>
            <hr class="border-light">
            <div class="small mb-2">
                <div class="fw-semibold"><?= esc(auth_user('nama')) ?></div>
                <div class="opacity-75"><?= ucfirst(esc(auth_user('role'))) ?></div>
            </div>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
            </form>
        </div>
    </aside>

    <main class="flex-grow-1 p-3 p-md-4 min-vw-0">
        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>

<script src="<?= base_url('assets/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script>
    // Konfirmasi sebelum menghapus data
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
        if (!confirm(f.dataset.confirm)) e.preventDefault();
    }));
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
