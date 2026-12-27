<?php
/** Phần đầu trang người dùng. Biến dùng: $pageTitle, $activeNav */
$pageTitle = $pageTitle ?? 'Di Sản Việt';
$activeNav = $activeNav ?? '';
$user = current_user();
$nav = [
    'home'  => ['', 'Trang chủ'],
    'sites' => ['di-tich', 'Di tích'],
    'provinces' => ['tinh-thanh', 'Tỉnh thành'],
    'time'  => ['#dong-lich-su', 'Dòng lịch sử'],
    'about' => ['gioi-thieu', 'Giới thiệu'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · Di Sản Việt</title>
    <meta name="description" content="Tra cứu di tích lịch sử, văn hóa và danh lam thắng cảnh Việt Nam.">
    <link rel="icon" href="<?= base_url('assets/img/logo.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap&subset=vietnamese" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<header class="site-nav">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand brand" href="<?= base_url() ?>">
                <img src="<?= base_url('assets/img/logo.svg') ?>" alt="">
                <span><b>Di Sản Việt</b><small>Hồn thiêng sông núi</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Mở danh mục">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto">
                    <?php foreach ($nav as $key => [$href, $label]): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $activeNav === $key ? 'active' : '' ?>" href="<?= base_url($href) ?>"><?= $label ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <?php if ($user): ?>
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle" style="color:#f1e3c4" data-bs-toggle="dropdown">
                                <span class="nav-avatar"><?= e(initials($user['full_name'])) ?></span>
                                <span class="d-none d-xl-inline"><?= e($user['full_name']) ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= base_url('tai-khoan') ?>"><i class="bi bi-person-circle me-2"></i>Trang cá nhân</a></li>
                                <li><a class="dropdown-item" href="<?= url('tai-khoan', ['muc' => 'yeu-thich']) ?>"><i class="bi bi-heart me-2"></i>Di tích yêu thích</a></li>
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item" href="<?= base_url('quan-tri') ?>"><i class="bi bi-speedometer2 me-2"></i>Trang quản trị</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= base_url('dang-xuat') ?>"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('dang-nhap') ?>" class="btn btn-sm btn-ghost-gold">Đăng nhập</a>
                        <a href="<?= base_url('dang-ky') ?>" class="btn btn-sm btn-gold">Đăng ký</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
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
<main>
