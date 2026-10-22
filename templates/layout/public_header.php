<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($pageTitle) ? $pageTitle . ' | ' : '') ?>Di sản Việt Nam</title>
    <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-heritage">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(url('index.php')) ?>">Di sản Việt Nam</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= e(url('index.php')) ?>">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('sites.php')) ?>">Danh sách di tích</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('index.php#loai-di-tich')) ?>">Loại di tích</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('index.php#dia-phuong')) ?>">Địa phương</a></li>
                <?php if (current_user()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/index.php')) ?>">Quản trị</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="flex-grow-1">
<?php foreach (take_flashes() as $flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    </div>
<?php endforeach; ?>
