<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/site_form.php';
require_admin();

$st = $pdo->prepare('SELECT * FROM heritage_sites WHERE id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$site = $st->fetch();
if (!$site) {
    flash('danger', 'Không tìm thấy di tích cần sửa.');
    redirect(base_url('quan-tri/di-tich'));
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = save_site_from_post($pdo, $site);
}

$images = $pdo->prepare('SELECT * FROM heritage_images WHERE site_id = ? ORDER BY id');
$images->execute([$site['id']]);
$images = $images->fetchAll();
$provinces = all_provinces($pdo);
$types = $pdo->query('SELECT * FROM heritage_types ORDER BY name')->fetchAll();

$pageTitle = 'Sửa: ' . $site['name'];
$activeMenu = 'sites';
$topAction = '<a href="' . base_url('quan-tri/di-tich') . '" class="btn btn-outline-bronze btn-sm"><i class="bi bi-arrow-left me-1"></i>Danh sách</a>';
require TEMPLATES . '/admin_header.php';
require TEMPLATES . '/admin_site_form.php';
require TEMPLATES . '/admin_footer.php';
