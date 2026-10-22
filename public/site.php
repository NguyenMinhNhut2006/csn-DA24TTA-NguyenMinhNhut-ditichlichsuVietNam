<?php
require __DIR__ . '/../src/bootstrap.php';

$site = site_find(input_int($_GET, 'id'));
if ($site === null) {
    not_found();
}

render('public/site', [
    'pageTitle' => $site['name'],
    'site' => $site,
    'images' => image_list($site['id']),
]);
