<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';

function db(): PDO
{
    static $conn = null;
    if ($conn instanceof PDO) 
        {
            return $conn;
        }
    $config = parcelConfig();
    if ($config['configError'] !== '') 
        {
            throw new DomainException($config['configError']);
        }
    if (!extension_loaded('pdo_pgsql')) 
        {
            throw new DomainException('PostgreSQL driver missing. Enable pdo_pgsql for this PHP installation.');
        }
    $pdo = new PDO($config['dsn'], $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    $pdo->exec("SET TIME ZONE ".$pdo->quote($config['timezone']));
    return $conn = $pdo;
}

function rows(string $sql,array $args=[]):array 
{
    $stmt=db()->prepare($sql);
    $stmt->execute($args);
    return $stmt->columnCount() ? $stmt->fetchAll() : [];
}
function one(string $sql,array $args=[]):?array {return rows($sql,$args)[0]??null;}
function requireValue(bool $ok,string $message):void 
{
    if (!$ok) throw new DomainException($message);
}
