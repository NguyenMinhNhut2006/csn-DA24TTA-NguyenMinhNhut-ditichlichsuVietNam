<?php
/** Khung trang quản trị. Biến dùng: $pageTitle, $activeMenu */
$pageTitle  = $pageTitle ?? 'Quản trị';
$activeMenu = $activeMenu ?? '';
$adminUser  = current_user();
$newComments = (int)$pdo->query('SELECT COUNT(*) FROM comments WHERE created_at >= NOW() - INTERVAL 7 DAY')->fetchColumn();

$menu = [
    'Tổng quan' => [
        'dashboard' => ['', 'bi-speedometer2', 'Bảng điều khiển'],
    ],
    'Nội dung' => [
        'sites'     => ['/di-tich', 'bi-bank2', 'Di tích'],
        'provinces' => ['/tinh-thanh', 'bi-map', 'Tỉnh / Thành'],
        'types'     => ['/loai-di-tich', 'bi-tags', 'Loại di tích'],
    ],
    'Cộng đồng' => [
        'users'     => ['/nguoi-dung', 'bi-people', 'Người dùng'],
        'comments'  => ['/binh-luan', 'bi-chat-square-text', 'Bình luận'],
    ],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · Quản trị Di Sản Việt</title>
    <link rel="icon" href="<?= base_url('assets/img/logo.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap&subset=vietnamese" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body class="admin">
<aside class="admin-sidebar" id="sidebar">
    <a class="brand" href="<?= base_url('quan-tri') ?>">
        <img src="<?= base_url('assets/img/logo.svg') ?>" alt="">
        <span><b>Di Sản Việt</b><small>Khu quản trị</small></span>
    </a>
    <nav class="menu">
        <?php foreach ($menu as $group => $items): ?>
            <small><?= $group ?></small>
            <?php foreach ($items as $key => [$href, $icon, $label]): ?>
                <a href="<?= base_url('quan-tri' . $href) ?>" class="<?= $activeMenu === $key ? 'active' : '' ?>">
                    <i class="bi <?= $icon ?>"></i><?= $label ?>
                    <?php if ($key === 'comments' && $newComments): ?><span class="badge rounded-pill" title="Bình luận mới trong 7 ngày"><?= $newComments ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <small>Khác</small>
        <a href="<?= base_url() ?>" target="_blank"><i class="bi bi-globe2"></i>Xem trang web</a>
    </nav>
    <div class="who">
        <span class="nav-avatar"><?= e(initials($adminUser['full_name'])) ?></span>
        <div class="lh-sm"><b><?= e($adminUser['full_name']) ?></b><br><small style="color:#c9b48a">Quản trị viên</small></div>
        <a href="<?= base_url('quan-tri/dang-xuat') ?>" title="Đăng xuất"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</aside>

<div class="admin-main">
    <header class="admin-top">
        <button class="toggle" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')" aria-label="Mở danh mục"><i class="bi bi-list"></i></button>
        <div class="flex-fill">
            <div class="crumb">Quản trị / <?= e($pageTitle) ?></div>
            <h1><?= e($pageTitle) ?></h1>
        </div>
        <?php if (!empty($topAction)): ?><?= $topAction ?><?php endif; ?>
    </header>

    <?php if ($flashes = get_flashes()): ?>
        <div class="flash-stack">
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show mb-0" role="alert">
                    <?= e($f['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="admin-content">
