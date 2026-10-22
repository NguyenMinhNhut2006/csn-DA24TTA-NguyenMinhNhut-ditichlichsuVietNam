<?php
/** Phân trang, giữ nguyên các tham số lọc hiện có trên URL. Biến cần có: $pager */
if ($pager['pages'] <= 1) {
    return;
}
$pageUrl = fn (int $page) => '?' . http_build_query(array_merge($_GET, ['page' => $page]));
?>
<nav class="mt-4" aria-label="Phân trang">
    <ul class="pagination justify-content-center flex-wrap">
        <?php for ($i = 1; $i <= $pager['pages']; $i++): ?>
            <li class="page-item <?= $i === $pager['page'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= e($pageUrl($i)) ?>" <?= $i === $pager['page'] ? 'aria-current="page"' : '' ?>><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
