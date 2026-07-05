<?php
// db/migrate_notifications.php
// Adds missing columns to the notifications table
require_once __DIR__ . '/../config/database.php';

$migrations = [
    "ALTER TABLE notifications ADD COLUMN user_role TEXT NOT NULL DEFAULT 'employee'",
    "ALTER TABLE notifications ADD COLUMN link TEXT",
];

foreach ($migrations as $sql) {
    try {
        $db->exec($sql);
        // Extract column name for display
        preg_match('/ADD COLUMN (\w+)/', $sql, $m);
        echo "✓ Added column '{$m[1]}' to notifications table.\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'duplicate column name') !== false) {
            preg_match('/ADD COLUMN (\w+)/', $sql, $m);
            echo "→ Column '{$m[1]}' already exists (skipped).\n";
        } else {
            echo "✗ Error: " . $e->getMessage() . "\n";
        }
    }
}

// Verify final schema
echo "\nFinal notifications schema:\n";
$cols = $db->query("PRAGMA table_info(notifications)")->fetchAll(PDO::FETCH_ASSOC);
foreach ($cols as $c) {
    echo "  - {$c['name']} ({$c['type']})\n";
}
echo "\nMigration complete.\n";
?>
