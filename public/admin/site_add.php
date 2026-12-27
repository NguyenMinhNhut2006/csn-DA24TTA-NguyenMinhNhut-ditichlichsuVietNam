<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_once __DIR__ . '/../../src/site_form.php';
require_admin();

$site = null;
$images = [];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = save_site_from_post($pdo, null);
}

$provinces = all_provinces($pdo);
$types = $pdo->query('SELECT * FROM heritage_types ORDER BY name')->fetchAll();

$pageTitle = 'Thêm di tích mới';
$activeMenu = 'sites';
$topAction = '<a href="' . base_url('quan-tri/di-tich') . '" class="btn btn-outline-bronze btn-sm"><i class="bi bi-arrow-left me-1"></i>Danh sách</a>';
require TEMPLATES . '/admin_header.php';
require TEMPLATES . '/admin_site_form.php';
require TEMPLATES . '/admin_footer.php';
