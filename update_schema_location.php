<?php
require_once __DIR__ . '/../config/database.php';

try {
    // Add location column to job table if it doesn't exist
    $db->exec("ALTER TABLE job ADD COLUMN location TEXT;");
    echo "Successfully added 'location' column to 'job' table.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'duplicate column name') !== false) {
        echo "Column 'location' already exists in 'job' table.\n";
    } else {
        die("Error updating schema: " . $e->getMessage());
    }
}
?>
