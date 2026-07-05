<?php
require_once __DIR__ . '/config/database.php';

try {
    $stmt = $db->query("SELECT * FROM job_applications LIMIT 5");
    $apps = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($apps);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>