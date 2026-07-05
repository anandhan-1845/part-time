<?php
// debug_api_call.php
require_once __DIR__ . '/public/../config/database.php';
session_start();

// Mock logging in as Employer 2 (babs@gmail.com) who has Job 1
$_SESSION['user_id'] = 2;
$_SESSION['role'] = 'employer';

echo "Simulating API call for Employer ID: " . $_SESSION['user_id'] . "\n";

try {
    $sql = "SELECT 
                ja.id as application_id,
                ja.status,
                ja.created_at as applied_at,
                j.title as job_title,
                j.id as job_id,
                e.id as employee_id,
                e.full_name,
                e.email,
                e.phone,
                e.bio,
                e.rating,
                e.profile_photo
            FROM job_applications ja
            JOIN job j ON ja.job_id = j.id
            JOIN employee e ON ja.employee_id = e.id
            WHERE j.employer_id = ?
            ORDER BY ja.created_at DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute([$_SESSION['user_id']]);
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Found " . count($applications) . " applications.\n";
    print_r($applications);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>