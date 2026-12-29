<?php
// 从 Render 环境变量读取配置
$host     = getenv('DB_HOST') ?: '127.0.0.1';
$port     = getenv('DB_PORT') ?: '5432';
$dbname   = getenv('DB_DATABASE') ?: 'postgres';
$user     = getenv('DB_USERNAME') ?: 'postgres';
$password = getenv('DB_PASSWORD') ?: '';

// 拼接 DSN 连接字符串（注意这里定义了 $dsn）
$dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode=require";

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 5,
    ]);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    // 测试阶段如果依然失败，可临时取消下面一行的注释查看具体原因
    // die('数据库连接失败: ' . $e->getMessage());
    die('数据库连接失败，请稍后再试。');
}
