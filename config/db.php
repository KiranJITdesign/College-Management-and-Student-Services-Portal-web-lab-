<?php
/**
 * Database Configuration & PDO Connection Helper
 *
 * Works seamlessly on:
 *  - Local XAMPP / MySQL (default: host=127.0.0.1, user=root, pass='')
 *  - Local overrides via config/db.local.php (optional)
 *  - Cloud hosting via environment variables (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS)
 */

declare(strict_types=1);

function getDbConfig(): array
{
    $config = [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'college_portal_db',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ];

    // Optional local override file (kept separate so deployment settings stay clean)
    $localFile = __DIR__ . '/db.local.php';
    if (is_file($localFile)) {
        $local = require $localFile;
        if (is_array($local)) {
            $config = array_merge($config, $local);
        }
    }

    return $config;
}

function getDbConnection(bool $withDatabase = true): PDO
{
    static $pdo = null;
    if ($withDatabase && $pdo instanceof PDO) {
        return $pdo;
    }

    $cfg = getDbConfig();
    $dsn = sprintf(
        'mysql:host=%s;port=%s;%scharset=utf8mb4',
        $cfg['host'],
        $cfg['port'],
        $withDatabase ? 'dbname=' . $cfg['name'] . ';' : ''
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $connection = new PDO($dsn, $cfg['user'], $cfg['pass'], $options);
    if ($withDatabase) {
        $pdo = $connection;
    }

    return $connection;
}
