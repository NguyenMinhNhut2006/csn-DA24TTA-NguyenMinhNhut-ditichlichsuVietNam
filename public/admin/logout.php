<?php
require_once __DIR__ . '/../../src/bootstrap.php';
logout_user();
redirect(base_url('quan-tri/dang-nhap'));
