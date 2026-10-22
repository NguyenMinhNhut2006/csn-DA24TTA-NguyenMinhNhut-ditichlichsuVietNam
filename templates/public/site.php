<?php
$photos = array_merge($site['thumbnail'] ? [$site['thumbnail']] : [], array_column($images, 'filename'));
$sections = [
    'Lịch sử hình thành' => $site['history'],
    'Giá trị lịch sử, văn hóa' => $site['significance'],
    'Mô tả chi tiết' => $site['description'],
    'Thông tin tham quan' => $site['visit_info'],
];
$hasCoords = $site['latitude'] !== null && $site['longitude'] !== null;
$mapQuery = $hasCoords ? $site['latitude'] . ',' . $site['longitude'] : $site['name'] . ', ' . $site['address'];
?>
<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="<?= e(url('sites.php?province_id=' . $site['province_id'])) ?>"><?= e($site['province_name']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= e($site['name']) ?></li>
        </ol>
    </nav>

    <h1 class="h2"><?= e($site['name']) ?></h1>
    <p class="text-muted">
        <a class="badge bg-heritage text-decoration-none" href="<?= e(url('sites.php?type_id=' . $site['type_id'])) ?>"><?= e($site['type_name']) ?></a>
        <?= e($site['address']) ?> ·
        <a href="<?= e(url('sites.php?province_id=' . $site['province_id'])) ?>"><?= e($site['province_name']) ?></a>
    </p>

    <div class="row g-4">
        <div class="col-lg-7">
            <?php if (!$photos): ?>
                <img class="img-fluid rounded w-100" src="<?= e(image_url(null)) ?>" alt="Chưa có ảnh">
            <?php else: ?>
                <div id="gallery" class="carousel slide rounded overflow-hidden" data-bs-ride="false">
                    <div class="carousel-inner">
                        <?php foreach ($photos as $i => $photo): ?>
                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                <img class="d-block w-100 gallery-img" src="<?= e(image_url($photo)) ?>"
                                     alt="<?= e($site['name'] . ' – ảnh ' . ($i + 1)) ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($photos) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#gallery" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Ảnh trước</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#gallery" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Ảnh sau</span>
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-lg-5">
            <p class="lead"><?= e($site['summary']) ?></p>
            <?php if ($hasCoords): ?>
                <div class="ratio ratio-4x3 mb-2">
                    <iframe src="<?= e('https://maps.google.com/maps?q=' . rawurlencode($mapQuery) . '&z=14&output=embed') ?>"
                            title="Bản đồ <?= e($site['name']) ?>" loading="lazy" referrerpolicy="no-referrer"></iframe>
                </div>
            <?php endif; ?>
            <a class="btn btn-outline-heritage" target="_blank" rel="noopener"
               href="<?= e('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($mapQuery)) ?>">Xem trên Google Maps</a>
        </div>
    </div>

    <?php foreach ($sections as $heading => $content): ?>
        <?php if ($content): ?>
            <section class="mt-4">
                <h2 class="h4 section-title"><?= e($heading) ?></h2>
                <p><?= nl2br(e($content)) ?></p>
            </section>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($site['source_url']): ?>
        <p class="small text-muted mt-4">Nguồn tham khảo:
            <a href="<?= e($site['source_url']) ?>" target="_blank" rel="noopener nofollow"><?= e($site['source_url']) ?></a>
        </p>
    <?php endif; ?>
</div>
