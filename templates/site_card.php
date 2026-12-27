<?php /** Thẻ di tích. Biến dùng: $s (một dòng di tích từ site_query) */ ?>
<article class="site-card reveal">
    <div class="cover">
        <?= site_cover($s) ?>
    </div>
    <span class="badge-type"><i class="bi <?= type_icon($s['type_name']) ?> me-1"></i><?= e($s['type_name']) ?></span>
    <?php if ($s['is_featured']): ?>
        <span class="featured-mark" title="Di tích nổi bật"><i class="bi bi-star-fill"></i></span>
    <?php endif; ?>
    <div class="body">
        <div class="meta"><i class="bi bi-geo-alt-fill me-1"></i><?= e($s['province_name']) ?></div>
        <h3><a href="<?= site_url($s) ?>"><?= e($s['name']) ?></a></h3>
        <p><?= e(excerpt($s['summary'], 120)) ?></p>
        <div class="foot">
            <span>
                <?php if ($s['avg_rating']): ?>
                    <?= stars((float)$s['avg_rating']) ?> <small>(<?= (int)$s['comment_count'] ?>)</small>
                <?php else: ?>
                    <i class="bi bi-eye me-1"></i><?= number_format((int)$s['views'], 0, ',', '.') ?> lượt xem
                <?php endif; ?>
            </span>
            <span class="more">Khám phá <i class="bi bi-arrow-right"></i></span>
        </div>
    </div>
</article>
