<?php
// 优先读取 Render 环境变量；如果本地没配环境变量，则使用后面的默认值（注意：别把真实线上密码写进默认值推送到公开仓库）
$host = getenv('DB_HOST') ?: 
$port = getenv('DB_PORT') ?: 
$dbname = getenv('DB_DATABASE') ?: 
$user = getenv('DB_USERNAME') ?: 
$password = getenv('DB_PASSWORD')?:

$dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode=require";

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);
} catch (PDOException $e) {
    // 线上环境建议记录日志而不是直接把详细报错输出给用户
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('数据库连接失败，请稍后再试。');
}
