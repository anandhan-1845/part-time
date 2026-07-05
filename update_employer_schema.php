<?php
$db = new PDO('sqlite:db/job_portal.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$columns = [
    'address' => 'TEXT',
    'about' => 'TEXT',
    'logo_path' => 'TEXT'
];

foreach ($columns as $col => $type) {
    try {
        $db->exec("ALTER TABLE employer ADD COLUMN $col $type");
        echo "Column $col added.\n";
    } catch (Exception $e) {
        echo "Column $col might already exist: " . $e->getMessage() . "\n";
    }
}
echo "Done.\n";
