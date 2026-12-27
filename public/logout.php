<?php
require_once __DIR__ . '/../src/bootstrap.php';
logout_user();
session_start();
flash('info', 'Bạn đã đăng xuất. Hẹn gặp lại!');
redirect(base_url());
