<?php /** Thẻ hiển thị 1 di tích. Biến cần có: $site */ ?>
<div class="col">
    <article class="card h-100 shadow-sm site-card">
        <img src="<?= e(image_url($site['thumbnail'])) ?>" class="card-img-top" alt="<?= e($site['name']) ?>" loading="lazy">
        <div class="card-body d-flex flex-column">
            <span class="badge bg-heritage-soft text-heritage align-self-start mb-2"><?= e($site['type_name']) ?></span>
            <h3 class="h5 card-title">
                <a class="stretched-link text-decoration-none text-dark" href="<?= e(url('site.php?id=' . $site['id'])) ?>"><?= e($site['name']) ?></a>
            </h3>
            <p class="text-muted small mb-2"><?= e($site['address']) ?> · <?= e($site['province_name']) ?></p>
            <p class="card-text small mb-0"><?= e($site['summary']) ?></p>
        </div>
    </article>
</div>
