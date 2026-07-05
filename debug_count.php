<?php
require_once __DIR__ . '/config/database.php';

try {
    $stmt = $db->query("SELECT COUNT(*) FROM job_request");
    echo "job_request count: " . $stmt->fetchColumn() . "\n";

    $stmt = $db->query("SELECT COUNT(*) FROM job_applications");
    echo "job_applications count: " . $stmt->fetchColumn() . "\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>