<?php
/**
 * One-Click Database Setup & Seed Script
 * Visit /setup.php in browser (or run `php setup.php` via CLI) to create
 * the database tables and sample data if they do not exist yet.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/db.php';

function runDatabaseSetup(): array
{
    $cfg = getDbConfig();
    $dbName = preg_replace('/[^a-zA-Z0-9_]/', '', $cfg['name']);
    if ($dbName === '') {
        throw new RuntimeException('Invalid database name configured.');
    }

    // Attempt to create the database locally; cloud hosts with pre-created DBs may skip this step.
    try {
        $serverPdo = getDbConnection(false);
        $serverPdo->exec(
            "CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
    } catch (PDOException $e) {
        // Fall back to direct database connection if CREATE DATABASE is restricted on shared hosting.
    }

    $pdo = getDbConnection(true);
    $sqlPath = __DIR__ . '/sql/database.sql';
    if (!is_file($sqlPath)) {
        throw new RuntimeException('SQL schema file not found at sql/database.sql.');
    }

    $rawSql = file_get_contents($sqlPath);
    if ($rawSql === false) {
        throw new RuntimeException('Unable to read sql/database.sql.');
    }

    // Strip SQL line comments and CREATE DATABASE / USE lines so it executes safely on any target DB name.
    $lines = preg_split('/\R/', $rawSql);
    $cleanLines = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '--') === 0) {
            continue;
        }
        $cleanLines[] = $line;
    }
    $cleanSql = implode("\n", $cleanLines);
    $statements = array_filter(array_map('trim', explode(';', $cleanSql)));

    $executed = 0;
    foreach ($statements as $stmt) {
        if (preg_match('/^(CREATE\s+DATABASE|USE)\b/i', $stmt)) {
            continue;
        }
        $pdo->exec($stmt);
        $executed++;
    }

    return [
        'database' => $cfg['name'],
        'host' => $cfg['host'],
        'statements_executed' => $executed,
    ];
}

if (PHP_SAPI === 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    try {
        $result = runDatabaseSetup();
        echo "Setup complete: database '{$result['database']}' on '{$result['host']}' ({$result['statements_executed']} statements).\n";
        exit(0);
    } catch (Throwable $e) {
        fwrite(STDERR, 'Setup failed: ' . $e->getMessage() . "\n");
        exit(1);
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    $status = null;
    $error = null;
    try {
        $status = runDatabaseSetup();
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Database Setup - College Management Portal</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <main class="container" style="max-width: 680px; margin-top: 3rem;">
            <section class="card">
                <h2>Database Initialization</h2>
                <?php if ($status !== null): ?>
                    <div class="alert alert-success">
                        Database <strong><?php echo htmlspecialchars($status['database'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        on <strong><?php echo htmlspecialchars($status['host'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        is ready (<?php echo (int) $status['statements_executed']; ?> statements verified).
                    </div>
                    <p><a class="btn btn-primary" href="index.php">Open College Portal</a></p>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <strong>Connection / Setup Error:</strong>
                        <?php echo htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <p>Check your MySQL server status and credentials in <code>config/db.php</code> (or <code>config/db.local.php</code>), then refresh this page.</p>
                <?php endif; ?>
            </section>
        </main>
    </body>
    </html>
    <?php
}
