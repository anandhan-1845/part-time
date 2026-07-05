<?php
require_once __DIR__ . '/../config/database.php';

try {
    // 1. Add approval_status to job table
    // Check if column exists first to avoid error
    $check = $db->query("PRAGMA table_info(job)");
    $columns = $check->fetchAll(PDO::FETCH_COLUMN, 1);

    if (!in_array('approval_status', $columns)) {
        $db->exec("ALTER TABLE job ADD COLUMN approval_status TEXT DEFAULT 'pending'");
        echo "Added 'approval_status' column to 'job' table.\n";

        // Backfill existing jobs as 'approved' so they don't disappear
        $db->exec("UPDATE job SET approval_status = 'approved'");
        echo "Backfilled existing jobs as 'approved'.\n";
    } else {
        echo "'approval_status' column already exists.\n";
    }

    // 2. Create notifications table
    $db->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        message TEXT NOT NULL,
        is_read INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES employer(id) ON DELETE CASCADE
    )");
    echo "Created 'notifications' table (if not exists).\n";

    // 3. Update job table schema in init_db.php (This script doesn't edit the file, just updates the active DB)
    // The user might re-run init_db.php later, so I should ideally update that too, but let's stick to the active DB first.

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
?>