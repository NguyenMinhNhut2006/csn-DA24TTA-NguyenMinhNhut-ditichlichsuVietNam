<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($pageTitle ?? 'Quản trị') ?> | Quản trị Di sản Việt Nam</title>
    <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-md navbar-dark bg-heritage">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= e(url('admin/index.php')) ?>">Quản trị</a>
        <?php if (current_user()): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
                    aria-controls="adminNav" aria-expanded="false" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/sites.php')) ?>">Di tích</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/provinces.php')) ?>">Địa phương</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/types.php')) ?>">Loại di tích</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('index.php')) ?>" target="_blank">Xem website</a></li>
                </ul>
                <form class="d-flex align-items-center gap-2" method="post" action="<?= e(url('admin/logout.php')) ?>">
                    <?= csrf_field() ?>
                    <span class="navbar-text small">Xin chào, <?= e(current_user()['username']) ?></span>
                    <button class="btn btn-sm btn-outline-light" type="submit">Đăng xuất</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container py-4">
<?php foreach (take_flashes() as $flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endforeach; ?>
