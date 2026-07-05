<?php
require_once 'config/database.php';
$stmt = $db->query("SELECT salary FROM job LIMIT 10");
print_r($stmt->fetchAll(PDO::FETCH_COLUMN));
?>