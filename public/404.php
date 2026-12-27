<?php
require_once __DIR__ . '/../src/bootstrap.php';
http_response_code(404);
$pageTitle = 'Không tìm thấy trang';
require TEMPLATES . '/header.php';
?>
<section class="auth-wrap">
    <div class="text-center position-relative" style="max-width:560px">
        <img src="<?= base_url('assets/img/ngo-mon.svg') ?>" alt="" style="width:220px;opacity:.85">
        <h1 class="mt-3" style="color:var(--lacquer-dark);font-size:2.4rem">Lạc lối rồi!</h1>
        <p class="text-secondary mb-4">
            Trang bạn tìm không tồn tại hoặc đã được dời đi nơi khác,
            như kinh đô xưa từng dời từ Hoa Lư về Thăng Long.
        </p>
        <a href="<?= base_url() ?>" class="btn btn-bronze me-2"><i class="bi bi-house me-1"></i>Về trang chủ</a>
        <a href="<?= base_url('di-tich') ?>" class="btn btn-outline-bronze">Xem danh sách di tích</a>
    </div>
</section>
<?php require TEMPLATES . '/footer.php'; ?>
