<?php
require_once __DIR__ . '/config/database.php';

echo "--- TABLES ---\n";
$tables = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);
echo implode(", ", $tables) . "\n\n";

echo "--- EMPLOYEES ---\n";
$stmt = $db->query("SELECT id, full_name, email, created_at FROM employee");
while ($row = $stmt->fetch()) {
    echo "ID: {$row['id']} | Name: {$row['full_name']} | Email: {$row['email']} | Joined: {$row['created_at']}\n";
}

echo "\n--- EMPLOYERS ---\n";
$stmt = $db->query("SELECT id, company_name, email, created_at FROM employer");
while ($row = $stmt->fetch()) {
    echo "ID: {$row['id']} | Company: {$row['company_name']} | Email: {$row['email']} | Joined: {$row['created_at']}\n";
}
?>