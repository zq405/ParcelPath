<?php
// 开启错误显示，方便在部署初期排查问题（正式上线后建议关闭）
ini_set('display_errors', '1');
error_reporting(E_ALL);

echo "<h2>🚀 Render + Supabase 连接测试</h2>";

// 1. 检查 pdo_pgsql 扩展是否已安装
if (!extension_loaded('pdo_pgsql')) {
    die("<p style='color:red;'>❌ 错误：PHP 未安装 pdo_pgsql 扩展，请检查 Dockerfile。</p>");
}
echo "<p style='color:green;'>✅ pdo_pgsql 扩展已加载</p>";

// 2. 检查 Render 环境变量是否读取成功（脱敏显示）
$dbHost = getenv('DB_HOST');
if (!$dbHost) {
    die("<p style='color:red;'>❌ 错误：未检测到 DB_HOST 环境变量，请检查 Render 的 Environment 配置。</p>");
}
echo "<p style='color:green;'>✅ 环境变量已读取 (Host: " . htmlspecialchars($dbHost) . ")</p>";

// 3. 引入 config.php 并执行探测查询
require_once __DIR__ . '/config.php';

try {
    $stmt = $pdo->query("SELECT current_database() AS db, current_user AS usr, version() AS ver, NOW() AS server_time");
    $info = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<div style='background:#f0fdf4; border:1px solid #86efac; padding:15px; border-radius:6px;'>";
    echo "<h3 style='color:#166534; margin-top:0;'>🎉 数据库连接成功！</h3>";
    echo "<ul>";
    echo "<li><strong>当前数据库：</strong>" . htmlspecialchars($info['db']) . "</li>";
    echo "<li><strong>登录用户：</strong>" . htmlspecialchars($info['usr']) . "</li>";
    echo "<li><strong>服务器时间：</strong>" . htmlspecialchars($info['server_time']) . "</li>";
    echo "<li><strong>PostgreSQL 版本：</strong>" . htmlspecialchars($info['ver']) . "</li>";
    echo "</ul>";
    echo "</div>";
} catch (Exception $e) {
    echo "<p style='color:red;'>❌ 查询执行失败：" . htmlspecialchars($e->getMessage()) . "</p>";
}
