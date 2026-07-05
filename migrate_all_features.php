<?php
// db/migrate_all_features.php - Run all feature migrations
require_once __DIR__ . '/../config/database.php';

$results = [];

// 1. Notifications table (with user_role for both employees and employers)
try {
    $db->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        user_role TEXT NOT NULL DEFAULT 'employee',
        message TEXT NOT NULL,
        link TEXT,
        is_read INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    $results[] = "✅ notifications table ready";
} catch (PDOException $e) {
    $results[] = "❌ notifications: " . $e->getMessage();
}

// 2. Reviews table
try {
    $db->exec("CREATE TABLE IF NOT EXISTS reviews (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        job_application_id INTEGER NOT NULL,
        from_role TEXT NOT NULL,
        from_id INTEGER NOT NULL,
        to_role TEXT NOT NULL,
        to_id INTEGER NOT NULL,
        score INTEGER NOT NULL CHECK(score >= 1 AND score <= 5),
        comment TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(job_application_id, from_role)
    )");
    $results[] = "✅ reviews table ready";
} catch (PDOException $e) {
    $results[] = "❌ reviews: " . $e->getMessage();
}

// 3. Ensure job_applications has the needed columns
$cols = $db->query("PRAGMA table_info(job_applications)")->fetchAll(PDO::FETCH_COLUMN, 1);
if (!in_array('status', $cols)) {
    try { $db->exec("ALTER TABLE job_applications ADD COLUMN status TEXT DEFAULT 'pending'"); $results[] = "✅ job_applications.status added"; }
    catch(PDOException $e) { $results[] = "⚠️ status: " . $e->getMessage(); }
}

foreach ($results as $r) echo $r . "\n";
echo "\nMigration complete!\n";
?>
