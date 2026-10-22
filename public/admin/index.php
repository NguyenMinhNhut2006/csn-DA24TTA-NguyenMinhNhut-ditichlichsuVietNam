<?php
require __DIR__ . '/../../src/bootstrap.php';
require_admin();

render('admin/dashboard', [
    'pageTitle' => 'Tổng quan',
    'siteCount' => site_count(),
    'provinceCount' => count(province_all()),
    'types' => type_all(),
], 'admin');
