<?php
/**
 * Black March Records — catalog snapshot generator.
 *
 * Exports the live SQLite catalog (categories, products, product_media)
 * to database/snapshot.sql so the inventory can be backed up to git
 * and restored on another machine.
 *
 * Usage:
 *   php database/snapshot.php
 *
 * Restore:
 *   sqlite3 blackmarchshop < database/snapshot.sql
 */

$dbPath = __DIR__ . '/../blackmarchshop';

if (! file_exists($dbPath)) {
    fwrite(STDERR, "Database not found at {$dbPath}\n");
    exit(1);
}

$pdo = new PDO("sqlite:{$dbPath}");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$out  = "-- Black March Records catalog snapshot\n";
$out .= "-- Generated: " . gmdate('Y-m-d H:i:s') . " UTC\n";
$out .= "-- Restore: sqlite3 blackmarchshop < database/snapshot.sql\n\n";

foreach (['categories', 'products', 'product_media'] as $table) {
    $out .= "-- Table: {$table}\n";
    $rows = $pdo->query("SELECT * FROM {$table} ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $cols = array_map(fn ($c) => '"' . $c . '"', array_keys($row));
        $vals = array_map(
            fn ($v) => $v === null ? 'NULL' : $pdo->quote($v),
            array_values($row)
        );
        $out .= 'INSERT OR REPLACE INTO ' . $table
            . ' (' . implode(',', $cols) . ')'
            . ' VALUES (' . implode(',', $vals) . ");\n";
    }
    $out .= "\n";
}

$target = __DIR__ . '/snapshot.sql';
file_put_contents($target, $out);
echo 'Wrote ' . $target . ' (' . number_format(strlen($out)) . " bytes, "
    . substr_count($out, 'INSERT') . " inserts)\n";
