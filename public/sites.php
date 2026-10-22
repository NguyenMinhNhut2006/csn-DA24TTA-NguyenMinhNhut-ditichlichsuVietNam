<?php
require __DIR__ . '/../../src/bootstrap.php';
require_admin();

$filters = ['q' => input_str($_GET, 'q')];
$total = site_count($filters);
$pager = paginate($total, 20, input_int($_GET, 'page'));

render('admin/sites', [
    'pageTitle' => 'Quản lý di tích',
    'filters' => $filters,
    'total' => $total,
    'pager' => $pager,
    'sites' => site_search($filters, $pager['per_page'], $pager['offset']),
], 'admin');
