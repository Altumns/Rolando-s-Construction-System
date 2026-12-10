<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/app/db.php';

$pdo = db();
$database = (string) $pdo->query('SELECT DATABASE()')->fetchColumn();
$columnCheck = $pdo->prepare(
    'SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = :database AND TABLE_NAME = "products" AND COLUMN_NAME = "image_path"'
);
$columnCheck->execute(['database' => $database]);
$columnCount = (int) $columnCheck->fetchColumn();

if ($columnCount === 1) {
    echo "Product image migration is already applied. No changes made.\n";
    exit(0);
}
if ($columnCount !== 0) {
    fwrite(STDERR, "Product image migration is partially applied. Inspect the products table before continuing.\n");
    exit(1);
}

$migration = file_get_contents(dirname(__DIR__) . '/sql/migrations/007_product_images.sql');
if ($migration === false) {
    throw new RuntimeException('Could not read the product image migration.');
}
$migration = preg_replace('/^\s*--.*(?:\R|$)/m', '', $migration) ?? $migration;
foreach (preg_split('/;\s*(?:\R|$)/', trim($migration)) ?: [] as $statement) {
    if (trim($statement) !== '') {
        $pdo->exec($statement);
    }
}

echo "Product image migration applied.\n";
