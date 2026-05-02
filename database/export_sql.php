<?php
$db = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$tables = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
              ->fetchAll(PDO::FETCH_COLUMN);

$sql  = "-- KIU Task Manager Database Export\n";
$sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
$sql .= "-- Laravel 12 / SQLite\n\n";

foreach ($tables as $table) {
    $sql .= "-- Table: $table\n";
    $create = $db->query("SELECT sql FROM sqlite_master WHERE type='table' AND name=" . $db->quote($table))
                 ->fetchColumn();
    $sql .= $create . ";\n\n";

    $rows = $db->query("SELECT * FROM \"$table\"")->fetchAll(PDO::FETCH_ASSOC);
    if (count($rows) > 0) {
        $cols    = implode(', ', array_keys($rows[0]));
        $inserts = [];
        foreach ($rows as $row) {
            $vals      = implode(', ', array_map(fn($v) => $v === null ? 'NULL' : $db->quote($v), $row));
            $inserts[] = "($vals)";
        }
        $sql .= "INSERT INTO \"$table\" ($cols) VALUES\n" . implode(",\n", $inserts) . ";\n\n";
    }
}

$outFile = __DIR__ . '/kiu_task_manager.sql';
file_put_contents($outFile, $sql);
echo "SQL exported to: $outFile\n";
echo "Tables: " . implode(', ', $tables) . "\n";
