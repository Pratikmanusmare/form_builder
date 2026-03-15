<?php

require_once __DIR__ . '/src/Database.php';

use App\Database;

function getMigrationFiles(string $dir): array
{
    $files = array_filter(scandir($dir), fn($f) => preg_match('/^\d+_.*\.sql$/', $f));
    sort($files);
    return $files;
}

function ensureMigrationsTable(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS `migrations` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `migration` VARCHAR(255) NOT NULL,
        `applied_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `migration_unique` (`migration`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
}

function getAppliedMigrations(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT migration FROM migrations');
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function applyMigration(PDO $pdo, string $path, string $migration): void
{
    echo "Applying migration: {$migration}\n";
    $sql = file_get_contents($path);
    $pdo->exec($sql);

    $stmt = $pdo->prepare('INSERT INTO migrations (migration) VALUES (:migration)');
    $stmt->execute(['migration' => $migration]);
}

try {
    $pdo = Database::getConnection();
    ensureMigrationsTable($pdo);

    $migrationDir = __DIR__ . '/migrations';
    $files = getMigrationFiles($migrationDir);
    $applied = getAppliedMigrations($pdo);

    $pending = array_filter($files, fn($f) => !in_array($f, $applied, true));

    if (empty($pending)) {
        echo "All migrations are already applied.\n";
        exit(0);
    }

    foreach ($pending as $migration) {
        $path = $migrationDir . '/' . $migration;
        applyMigration($pdo, $path, $migration);
    }

    echo "Done. Applied " . count($pending) . " migration(s).\n";
} catch (Throwable $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
