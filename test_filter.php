<?php
require_once __DIR__ . '/config/database.php';

echo "Testing Jobs Category filter:\n";

try {
    $category = 'Catering';
    $sql = "SELECT j.*, e.company_name, e.email as company_email 
            FROM job j 
            JOIN employer e ON j.employer_id = e.id 
            WHERE 1=1 AND j.approval_status = 'approved' AND j.category = ?";

    $stmt = $db->prepare($sql);
    $stmt->execute([$category]);
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Found " . count($jobs) . " jobs for $category.\n";
    print_r($jobs);
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
