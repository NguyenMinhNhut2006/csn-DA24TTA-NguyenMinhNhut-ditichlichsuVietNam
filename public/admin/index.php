<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_admin();

$stats = $pdo->query('SELECT
    (SELECT COUNT(*) FROM heritage_sites) AS sites,
    (SELECT COUNT(*) FROM heritage_sites WHERE is_featured = 1) AS featured,
    (SELECT COUNT(*) FROM users WHERE role = "user") AS users,
    (SELECT COUNT(*) FROM comments) AS comments,
    (SELECT COALESCE(SUM(views), 0) FROM heritage_sites) AS views,
    (SELECT COUNT(*) FROM provinces) AS provinces')->fetch();

$byType = $pdo->query('SELECT t.name, COUNT(s.id) AS total FROM heritage_types t
                       LEFT JOIN heritage_sites s ON s.type_id = t.id GROUP BY t.id ORDER BY total DESC')->fetchAll();
$byProvince = $pdo->query('SELECT p.name, COUNT(s.id) AS total FROM provinces p
                           JOIN heritage_sites s ON s.province_id = p.id GROUP BY p.id ORDER BY total DESC LIMIT 6')->fetchAll();
$topViewed = $pdo->query(site_query('1', 's.views DESC', '5'))->fetchAll();
$topRated = $pdo->query(site_query(
    'EXISTS (SELECT 1 FROM comments c WHERE c.site_id = s.id AND c.is_hidden = 0 AND c.rating IS NOT NULL)',
    'avg_rating DESC, rating_count DESC, s.views DESC', '5'))->fetchAll();
$recentComments = $pdo->query('SELECT c.*, u.username, u.full_name, s.name AS site_name FROM comments c
                               JOIN users u ON u.id = c.user_id JOIN heritage_sites s ON s.id = c.site_id
                               ORDER BY c.created_at DESC LIMIT 5')->fetchAll();
$newUsers = $pdo->query('SELECT * FROM users ORDER BY created_at DESC LIMIT 5')->fetchAll();

$maxType = max(1, ...array_map(fn($r) => (int)$r['total'], $byType ?: [['total' => 1]]));
$maxProv = max(1, ...array_map(fn($r) => (int)$r['total'], $byProvince ?: [['total' => 1]]));

$hour = (int)date('G');
$greeting = $hour < 11 ? 'Chào buổi sáng' : ($hour < 14 ? 'Chào buổi trưa' : ($hour < 18 ? 'Chào buổi chiều' : 'Chào buổi tối'));

$pageTitle = 'Bảng điều khiển';
$activeMenu = 'dashboard';
$topAction = '<a href="' . base_url('quan-tri/them-di-tich') . '" class="btn btn-bronze btn-sm"><i class="bi bi-plus-lg me-1"></i>Thêm di tích</a>';
require TEMPLATES . '/admin_header.php';
?>

<p class="text-secondary mb-4"><?= $greeting ?>, <b class="text-dark"><?= e(current_user()['full_name']) ?></b>. Dưới đây là tình hình trang web hôm nay.</p>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card"><i class="bi bi-bank2"></i><b><?= (int)$stats['sites'] ?></b><span>Di tích · <?= (int)$stats['featured'] ?> nổi bật</span></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card c2"><i class="bi bi-eye"></i><b><?= number_format((int)$stats['views'], 0, ',', '.') ?></b><span>Tổng lượt xem</span></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card c3"><i class="bi bi-people"></i><b><?= (int)$stats['users'] ?></b><span>Người dùng đăng ký</span></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card c4"><i class="bi bi-chat-square-text"></i><b><?= (int)$stats['comments'] ?></b><span>Bình luận</span></div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="box mb-4">
            <div class="box-head">
                <h2>Xem nhiều nhất</h2>
                <a href="<?= base_url('quan-tri/di-tich') ?>" class="small">Tất cả di tích <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="box-body py-2">
                <?php foreach ($topViewed as $i => $s): ?>
                    <div class="list-row">
                        <span class="serif fs-5 text-secondary" style="width:22px"><?= $i + 1 ?></span>
                        <div class="thumb-sm"><?= site_cover($s) ?></div>
                        <div class="flex-fill">
                            <a class="fw-semibold text-dark" href="<?= base_url('quan-tri/sua-di-tich?id=' . $s['id']) ?>"><?= e($s['name']) ?></a>
                            <div class="small text-secondary"><?= e($s['province_name']) ?> · <?= e($s['type_name']) ?></div>
                        </div>
                        <span class="pill pill-gold"><i class="bi bi-eye me-1"></i><?= number_format((int)$s['views'], 0, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (!$topViewed): ?><p class="text-secondary my-3">Chưa có di tích nào.</p><?php endif; ?>
            </div>
        </div>
        <div class="box">
            <div class="box-head">
                <h2>Đánh giá tốt nhất</h2>
                <a href="<?= base_url('quan-tri/binh-luan') ?>" class="small">Bình luận <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="box-body py-2">
                <?php foreach ($topRated as $i => $s): ?>
                    <div class="list-row">
                        <span class="serif fs-5 text-secondary" style="width:22px"><?= $i + 1 ?></span>
                        <div class="thumb-sm"><?= site_cover($s) ?></div>
                        <div class="flex-fill">
                            <a class="fw-semibold text-dark" href="<?= base_url('quan-tri/sua-di-tich?id=' . $s['id']) ?>"><?= e($s['name']) ?></a>
                            <div class="small text-secondary"><?= e($s['province_name']) ?> · <?= (int)$s['rating_count'] ?> lượt đánh giá</div>
                        </div>
                        <span class="pill pill-gold"><?= stars((float)$s['avg_rating']) ?> <?= number_format((float)$s['avg_rating'], 1, ',', '') ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (!$topRated): ?><p class="text-secondary my-3">Chưa có di tích nào được đánh giá.</p><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="box mb-4">
            <div class="box-head"><h2>Theo loại hình</h2></div>
            <div class="box-body">
                <?php foreach ($byType as $r): ?>
                    <div class="bar-row">
                        <span class="label"><?= e($r['name']) ?></span>
                        <span class="track"><span class="fill d-block" style="width:<?= round($r['total'] / $maxType * 100) ?>%"></span></span>
                        <b><?= (int)$r['total'] ?></b>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="box">
            <div class="box-head"><h2>Theo tỉnh thành</h2></div>
            <div class="box-body">
                <?php foreach ($byProvince as $r): ?>
                    <div class="bar-row">
                        <span class="label"><?= e($r['name']) ?></span>
                        <span class="track"><span class="fill d-block" style="width:<?= round($r['total'] / $maxProv * 100) ?>%"></span></span>
                        <b><?= (int)$r['total'] ?></b>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="box h-100">
            <div class="box-head">
                <h2>Bình luận mới</h2>
                <a href="<?= base_url('quan-tri/binh-luan') ?>" class="small">Quản lý bình luận <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="box-body py-2">
                <?php foreach ($recentComments as $c): ?>
                    <div class="comment">
                        <div class="avatar"><?= e(initials($c['full_name'] ?: $c['username'])) ?></div>
                        <div class="flex-fill">
                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <span><b><?= e($c['full_name'] ?: $c['username']) ?></b> <span class="text-secondary small">về</span>
                                    <a href="<?= site_url(['id' => $c['site_id'], 'name' => $c['site_name']]) ?>" target="_blank"><?= e($c['site_name']) ?></a></span>
                                <span class="time"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></span>
                            </div>
                            <?php if ($c['rating']): ?><?= stars((float)$c['rating']) ?><?php endif; ?>
                            <?php if ($c['is_hidden']): ?><span class="pill pill-gray ms-1">Đang ẩn</span><?php endif; ?>
                            <p class="small"><?= e(excerpt($c['content'], 160)) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$recentComments): ?><p class="text-secondary my-3">Chưa có bình luận nào.</p><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="box h-100">
            <div class="box-head">
                <h2>Thành viên mới</h2>
                <a href="<?= base_url('quan-tri/nguoi-dung') ?>" class="small">Tất cả <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="box-body py-2">
                <?php foreach ($newUsers as $u): ?>
                    <div class="list-row">
                        <span class="nav-avatar"><?= e(initials($u['full_name'] ?: $u['username'])) ?></span>
                        <div class="flex-fill lh-sm">
                            <b><?= e($u['full_name'] ?: $u['username']) ?></b><br>
                            <small class="text-secondary">@<?= e($u['username']) ?> · <?= format_date($u['created_at']) ?></small>
                        </div>
                        <span class="pill <?= $u['role'] === 'admin' ? 'pill-red' : 'pill-green' ?>"><?= $u['role'] === 'admin' ? 'Quản trị' : 'Thành viên' ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require TEMPLATES . '/admin_footer.php'; ?>
