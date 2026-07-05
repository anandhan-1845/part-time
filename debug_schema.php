<?php
require_once __DIR__ . '/config/database.php';

try {
    $tables = ['job', 'employee'];
    foreach ($tables as $table) {
        $stmt = $db->query("PRAGMA table_info($table)");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "Columns in $table:\n";
        foreach ($columns as $col) {
            echo "- " . $col['name'] . " (" . $col['type'] . ")\n";
        }
        echo "\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>