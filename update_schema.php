<?php
$db = new PDO('sqlite:db/job_portal.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
try {
    $db->exec('ALTER TABLE employer ADD COLUMN is_approved INTEGER DEFAULT 0');
    echo "Column added.\n";
} catch (Exception $e) {
    echo "Column might already exist: " . $e->getMessage() . "\n";
}
$db->exec('UPDATE employer SET is_approved = 1');
echo "Existing employers approved.\n";
