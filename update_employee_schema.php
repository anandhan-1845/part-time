<?php
$db = new PDO('sqlite:db/job_portal.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$columns = [
    'age' => 'INTEGER',
    'gender' => 'TEXT',
    'place' => 'TEXT',
    'photo_path' => 'TEXT'
];

foreach ($columns as $col => $type) {
    try {
        $db->exec("ALTER TABLE employee ADD COLUMN $col $type");
        echo "Column $col added.\n";
    } catch (Exception $e) {
        echo "Column $col might already exist: " . $e->getMessage() . "\n";
    }
}
echo "Done.\n";
