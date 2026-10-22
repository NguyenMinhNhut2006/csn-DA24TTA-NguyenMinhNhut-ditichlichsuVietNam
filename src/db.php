<?php
declare(strict_types=1);

/** Trả về kết nối PDO dùng chung (chỉ tạo 1 lần cho mỗi request). */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config('db');
        $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // lỗi SQL ném exception, không im lặng
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,               // dùng prepared statement thật của MySQL
        ]);
    }
    return $pdo;
}

/**
 * Chạy câu SQL với tham số đặt tên (:ten). Giá trị luôn được bind riêng,
 * không bao giờ nối chuỗi vào SQL => chống SQL Injection.
 */
function query(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    foreach ($params as $name => $value) {
        $type = match (true) {
            is_int($value) => PDO::PARAM_INT,
            $value === null => PDO::PARAM_NULL,
            default => PDO::PARAM_STR,
        };
        $stmt->bindValue(':' . $name, $value, $type);
    }
    $stmt->execute();
    return $stmt;
}
