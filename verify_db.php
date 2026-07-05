<?php
// verify_db.php
require_once __DIR__ . '/public/../config/database.php';

echo "Checking Database...\n";

// 1. Check Tables
$tables = $db->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
echo "Tables found: " . implode(", ", $tables) . "\n";

// 2. Check job_applications structure
if (in_array('job_applications', $tables)) {
    echo "job_applications columns:\n";
    $cols = $db->query("PRAGMA table_info(job_applications)")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $col) {
        echo " - " . $col['name'] . " (" . $col['type'] . ")\n";
    }

    // 3. Check data count
    $count = $db->query("SELECT count(*) FROM job_applications")->fetchColumn();
    echo "Total applications: $count\n";

    if ($count > 0) {
        // 4. Dump first few
        $rows = $db->query("SELECT * FROM job_applications LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
        print_r($rows);
    }

} else {
    echo "ERROR: job_applications table MISSING!\n";
}

// 5. Check employer specific query (Mock a user if possible, or just dump basic join)
echo "Checking join query validity...\n";
try {
    $sql = "SELECT ja.id, j.title, e.full_name 
            FROM job_applications ja
            JOIN job j ON ja.job_id = j.id
            JOIN employee e ON ja.employee_id = e.id
            LIMIT 5";
    $stmt = $db->query($sql);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($results);
} catch (Exception $e) {
    echo "Join Query Failed: " . $e->getMessage() . "\n";
}
?>