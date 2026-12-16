<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · OrgSpace</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="login-bg d-flex align-items-center justify-content-center p-3">
    <div class="card p-4 w-100" style="max-width: 420px;">
        <div class="text-center mb-4">
            <i class="bi bi-buildings text-primary" style="font-size: 2.5rem;"></i>
            <h1 class="h4 fw-bold mb-0">OrgSpace</h1>
            <p class="text-muted small">Student Organization Management</p>
        </div>
        <?= $this->include('partials/flash') ?>
        <form action="<?= site_url('login') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control<?= invalid('email') ?>" value="<?= oldv('email') ?>" autofocus>
                <?= field_error('email') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control<?= invalid('password') ?>">
                <?= field_error('password') ?>
            </div>
            <button class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Login</button>
        </form>
    </div>
</div>
<script src="<?= base_url('assets/bootstrap/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
