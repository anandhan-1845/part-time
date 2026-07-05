<?php
require_once __DIR__ . '/../config/database.php';

try {
    // Add job_date column to job table if it doesn't exist
    $db->exec("ALTER TABLE job ADD COLUMN job_date DATETIME");
    echo "Added job_date to job table\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'duplicate column name') !== false) {
        echo "job_date already exists in job table\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
?>
