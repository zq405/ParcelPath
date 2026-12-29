<?php
$host = getenv('DB_HOST');
$port = getenv('DB_PORT') ?: '5432';
$dbname = getenv('DB_DATABASE') ?: 'postgres';
$user = getenv('DB_USERNAME');
$password = getenv('DB_PASSWORD');

$dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode=require";
$pdo = new PDO($dsn, $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);