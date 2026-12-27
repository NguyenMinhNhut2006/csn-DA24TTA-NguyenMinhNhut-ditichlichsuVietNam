<?php
require_once __DIR__ . '/../src/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare(site_query('s.id = ?'));
$st->execute([$id]);
$site = $st->fetch();

if (!$site) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy';
    require TEMPLATES . '/header.php';
    echo '<div class="container"><div class="empty-state"><img src="' . base_url('assets/img/chua-mot-cot.svg') . '" alt="">'
       . '<h3 class="serif">Không tìm thấy di tích</h3><p>Di tích này không tồn tại hoặc đã bị gỡ bỏ.</p>'
       . '<a class="btn btn-bronze" href="' . base_url('di-tich') . '">Quay lại danh sách</a></div></div>';
    require TEMPLATES . '/footer.php';
    exit;
}

$self = site_url($site);

/* ---------- Xử lý hành động của người dùng ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    require_login();
    $uid = current_user()['id'];
    $action = $_POST['action'] ?? '';

    if ($action === 'favorite') {
        $del = $pdo->prepare('DELETE FROM favorites WHERE user_id = ? AND site_id = ?');
        $del->execute([$uid, $id]);
        if ($del->rowCount() === 0) {
            $pdo->prepare('INSERT INTO favorites (user_id, site_id) VALUES (?, ?)')->execute([$uid, $id]);
            flash('success', 'Đã thêm vào danh sách yêu thích.');
        } else {
            flash('info', 'Đã bỏ khỏi danh sách yêu thích.');
        }
    } elseif ($action === 'comment') {
        $content = trim($_POST['content'] ?? '');
        $rating = (int)($_POST['rating'] ?? 0);
        if (mb_strlen($content) < 5) {
            flash('danger', 'Cảm nhận cần ít nhất 5 ký tự.');
        } else {
            $pdo->prepare('INSERT INTO comments (site_id, user_id, rating, content) VALUES (?, ?, ?, ?)')
                ->execute([$id, $uid, ($rating >= 1 && $rating <= 5) ? $rating : null, mb_substr($content, 0, 2000)]);
            flash('success', 'Cảm ơn bạn đã chia sẻ cảm nhận!');
        }
        redirect($self . '#binh-luan');
    } elseif ($action === 'delete_comment') {
        $pdo->prepare('DELETE FROM comments WHERE id = ? AND user_id = ?')->execute([(int)$_POST['comment_id'], $uid]);
        flash('info', 'Đã xóa bình luận.');
        redirect($self . '#binh-luan');
    }
    redirect($self);
}

/* ---------- Tăng lượt xem (mỗi phiên tính 1 lần) ---------- */
if (empty($_SESSION['viewed'][$id])) {
    $pdo->prepare('UPDATE heritage_sites SET views = views + 1 WHERE id = ?')->execute([$id]);
    $_SESSION['viewed'][$id] = true;
    $site['views']++;
}

$images = $pdo->prepare('SELECT * FROM heritage_images WHERE site_id = ? ORDER BY id');
$images->execute([$id]);
$images = $images->fetchAll();

$comments = $pdo->prepare('SELECT c.*, u.username, u.full_name FROM comments c JOIN users u ON u.id = c.user_id
                           WHERE c.site_id = ? AND c.is_hidden = 0 ORDER BY c.created_at DESC');
$comments->execute([$id]);
$comments = $comments->fetchAll();

$related = $pdo->prepare(site_query('s.id <> ? AND (s.province_id = ? OR s.type_id = ?)', 's.province_id = ' . (int)$site['province_id'] . ' DESC, s.views DESC', '3'));
$related->execute([$id, $site['province_id'], $site['type_id']]);
$related = $related->fetchAll();

$isFav = in_array($id, user_favorite_ids($pdo), true);
$hasMap = $site['latitude'] !== null && $site['longitude'] !== null;

$sections = [
    ['history', 'Lịch sử hình thành'],
    ['significance', 'Giá trị và ý nghĩa'],
    ['description', 'Kiến trúc và cảnh quan'],
];

$pageTitle = $site['name'];
$activeNav = 'sites';
require TEMPLATES . '/header.php';
?>

<section class="detail-hero">
    <div class="bg"><?= site_cover($site) ?></div>
    <?php if (!empty($site['thumbnail']) && !empty($site['thumbnail_credit'])): ?>
        <div class="hero-credit">
            <?php if (!empty($site['thumbnail_credit_url'])): ?>
                <a href="<?= e($site['thumbnail_credit_url']) ?>" target="_blank" rel="noopener"><?= e($site['thumbnail_credit']) ?></a>
            <?php else: ?><?= e($site['thumbnail_credit']) ?><?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="container">
        <div class="crumbs mb-2">
            <a href="<?= base_url() ?>">Trang chủ</a> <span>/</span>
            <a href="<?= base_url('di-tich') ?>">Di tích</a> <span>/ <?= e($site['province_name']) ?></span>
        </div>
        <div class="tags">
            <span><i class="bi <?= type_icon($site['type_name']) ?>"></i><?= e($site['type_name']) ?></span>
            <span><i class="bi bi-geo-alt-fill"></i><?= e($site['province_name']) ?></span>
            <?php if ($site['is_featured']): ?><span><i class="bi bi-star-fill"></i>Nổi bật</span><?php endif; ?>
        </div>
        <h1><?= e($site['name']) ?></h1>
        <div class="d-flex flex-wrap align-items-center gap-3" style="color:#e2cfa6">
            <?php if ($site['avg_rating']): ?>
                <span><?= stars((float)$site['avg_rating']) ?> <?= e($site['avg_rating']) ?>/5</span>
            <?php endif; ?>
            <span><i class="bi bi-eye me-1"></i><?= number_format((int)$site['views'], 0, ',', '.') ?> lượt xem</span>
            <span><i class="bi bi-chat-square-text me-1"></i><?= count($comments) ?> cảm nhận</span>
        </div>
    </div>
</section>
<div class="band-zigzag band-dark"></div>

<section class="section pt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <article class="article reveal">
                    <p class="lead-summary"><?= e($site['summary']) ?></p>

                    <?php foreach ($sections as [$field, $label]): ?>
                        <?php if (!empty($site[$field])): ?>
                            <h2><?= $label ?></h2>
                            <p><?= e($site[$field]) ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if ($images): ?>
                        <h2>Hình ảnh</h2>
                        <div class="gallery">
                            <?php foreach ($images as $img):
                                $cap = trim(($img['caption'] ?? '') . (!empty($img['credit']) ? ' — ' . $img['credit'] : '')); ?>
                                <figure>
                                    <a href="<?= e(base_url('uploads/' . $img['filename'])) ?>" data-lightbox data-caption="<?= e($cap) ?>">
                                        <img src="<?= e(base_url('uploads/' . $img['filename'])) ?>" alt="<?= e($img['caption'] ?: $site['name']) ?>" loading="lazy">
                                    </a>
                                    <?php if (!empty($img['caption']) || !empty($img['credit'])): ?>
                                        <figcaption>
                                            <?= e($img['caption'] ?? '') ?>
                                            <?php if (!empty($img['credit'])): ?>
                                                <span class="credit">
                                                    <?php if (!empty($img['credit_url'])): ?>
                                                        <a href="<?= e($img['credit_url']) ?>" target="_blank" rel="noopener"><?= e($img['credit']) ?></a>
                                                    <?php else: ?><?= e($img['credit']) ?><?php endif; ?>
                                                </span>
                                            <?php endif; ?>
                                        </figcaption>
                                    <?php endif; ?>
                                </figure>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($site['source_url'])): ?>
                        <p class="mt-4 mb-0 small text-secondary">
                            Nguồn tham khảo: <a href="<?= e($site['source_url']) ?>" target="_blank" rel="noopener"><?= e(parse_url($site['source_url'], PHP_URL_HOST) ?: $site['source_url']) ?></a>
                        </p>
                    <?php endif; ?>
                </article>

                <!-- Bình luận -->
                <div class="article mt-4 reveal" id="binh-luan">
                    <h2>Cảm nhận của du khách</h2>
                    <?php if (is_logged_in()): ?>
                        <form method="post" class="mb-4">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="comment">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <span class="form-label mb-0">Đánh giá của bạn:</span>
                                <div class="rating-input">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" name="rating" id="r<?= $i ?>" value="<?= $i ?>">
                                        <label for="r<?= $i ?>" title="<?= $i ?> sao"><i class="bi bi-star-fill"></i></label>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <textarea name="content" class="form-control mb-2" rows="3" required minlength="5" maxlength="2000"
                                      placeholder="Chia sẻ trải nghiệm hoặc hiểu biết của bạn về di tích này…"></textarea>
                            <button class="btn btn-bronze"><i class="bi bi-send me-1"></i>Gửi cảm nhận</button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-warning d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle"></i>
                            <span><a href="<?= base_url('dang-nhap?next=' . urlencode($self . '#binh-luan')) ?>">Đăng nhập</a> để chia sẻ cảm nhận và đánh giá di tích.</span>
                        </div>
                    <?php endif; ?>

                    <?php if ($comments): ?>
                        <?php foreach ($comments as $c): ?>
                            <div class="comment">
                                <div class="avatar"><?= e(initials($c['full_name'] ?: $c['username'])) ?></div>
                                <div class="flex-fill">
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <div>
                                            <span class="name"><?= e($c['full_name'] ?: $c['username']) ?></span>
                                            <?php if ($c['rating']): ?><span class="ms-2"><?= stars((float)$c['rating']) ?></span><?php endif; ?>
                                        </div>
                                        <span class="time"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></span>
                                    </div>
                                    <p><?= e($c['content']) ?></p>
                                    <?php if (is_logged_in() && (int)$c['user_id'] === current_user()['id']): ?>
                                        <form method="post" class="mt-1" onsubmit="return confirm('Xóa cảm nhận này?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete_comment">
                                            <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                                            <button class="btn btn-link btn-sm p-0 text-danger">Xóa</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-secondary mb-0">Chưa có cảm nhận nào. Hãy là người đầu tiên chia sẻ!</p>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="col-lg-4">
                <div class="info-card mb-4 reveal">
                    <div class="head"><i class="bi bi-info-circle me-2"></i>Thông tin di tích</div>
                    <ul>
                        <li><i class="bi bi-geo-alt"></i><div><small>Địa chỉ</small><?= e($site['address']) ?></div></li>
                        <li><i class="bi <?= type_icon($site['type_name']) ?>"></i><div><small>Loại hình</small><?= e($site['type_name']) ?></div></li>
                        <li><i class="bi bi-map"></i><div><small>Tỉnh / Thành</small><a href="<?= url('di-tich', ['tinh' => $site['province_id']]) ?>"><?= e(str_starts_with($site['province_name'], 'TP.') ? 'Thành phố ' . trim(substr($site['province_name'], 3)) : $site['province_kind'] . ' ' . $site['province_name']) ?></a>
                            <?php if ($site['province_merged']): ?><br><span class="text-secondary small">Hợp nhất từ: <?= e($site['province_merged']) ?></span><?php endif; ?></div></li>
                        <?php if (!empty($site['visit_info'])): ?>
                            <li><i class="bi bi-clock-history"></i><div><small>Tham quan</small><?= nl2br(e($site['visit_info'])) ?></div></li>
                        <?php endif; ?>
                    </ul>
                    <div class="px-3 pb-3">
                        <?php if (is_logged_in()): ?>
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="favorite">
                                <button class="btn btn-outline-bronze w-100 fav-btn <?= $isFav ? 'active' : '' ?>">
                                    <i class="bi <?= $isFav ? 'bi-heart-fill' : 'bi-heart' ?> me-1"></i>
                                    <?= $isFav ? 'Đã yêu thích' : 'Thêm vào yêu thích' ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <a class="btn btn-outline-bronze w-100" href="<?= base_url('dang-nhap?next=' . urlencode($self)) ?>">
                                <i class="bi bi-heart me-1"></i>Đăng nhập để lưu di tích
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($hasMap): ?>
                    <div class="info-card mb-4 reveal">
                        <div class="head"><i class="bi bi-pin-map me-2"></i>Vị trí trên bản đồ</div>
                        <iframe class="map-frame" loading="lazy" title="Bản đồ"
                                src="https://maps.google.com/maps?q=<?= (float)$site['latitude'] ?>,<?= (float)$site['longitude'] ?>&z=14&output=embed"></iframe>
                        <div class="p-3">
                            <a class="btn btn-sm btn-bronze w-100" target="_blank" rel="noopener"
                               href="https://www.google.com/maps/dir/?api=1&destination=<?= (float)$site['latitude'] ?>,<?= (float)$site['longitude'] ?>">
                                <i class="bi bi-sign-turn-right me-1"></i>Chỉ đường
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($related): ?>
                    <div class="info-card reveal">
                        <div class="head"><i class="bi bi-compass me-2"></i>Di tích liên quan</div>
                        <ul>
                            <?php foreach ($related as $r): ?>
                                <li>
                                    <div style="width:64px;height:48px;flex:none;border-radius:8px;overflow:hidden"><?= site_cover($r, 'w-100 h-100') ?></div>
                                    <div>
                                        <a class="fw-semibold" href="<?= site_url($r) ?>"><?= e($r['name']) ?></a>
                                        <small><?= e($r['province_name']) ?></small>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<?php require TEMPLATES . '/footer.php'; ?>
