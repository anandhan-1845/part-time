<?php
// debug_job_flow.php
require_once __DIR__ . '/public/../config/database.php';
session_start();

// 1. Pick an Employer (or create one if none exist)
$employer = $db->query("SELECT * FROM employer LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$employer) {
    echo "No employers found. Creating one...\n";
    $db->exec("INSERT INTO employer (company_name, email, password, phone, address) VALUES ('Debug Corp', 'debug@test.com', '123', '555-0100', '123 Test St')");
    $employer = $db->query("SELECT * FROM employer WHERE email='debug@test.com'")->fetch(PDO::FETCH_ASSOC);
}
echo "Using Employer: " . $employer['company_name'] . " (ID: " . $employer['id'] . ")\n";

// 2. Simulate Post Job
$title = "Debug Job " . time();
echo "Posting new job: '$title'...\n";
try {
    $stmt = $db->prepare("INSERT INTO job (employer_id, title, category, description, salary, contact_number) VALUES (?, ?, 'Other', 'Debug desc', '100', '555-0100')");
    $stmt->execute([$employer['id'], $title]);
    $jobId = $db->lastInsertId();
    echo "Job Posted! ID: $jobId\n";
} catch (PDOException $e) {
    die("Post Job Failed: " . $e->getMessage() . "\n");
}

// 3. Verify in DB directly
$check = $db->query("SELECT id, title, employer_id FROM job WHERE id = $jobId")->fetch(PDO::FETCH_ASSOC);
if ($check) {
    echo "DB Verification: Found job ID " . $check['id'] . "\n";
} else {
    echo "DB Verification: Job NOT found!\n";
}

// 4. Simulate 'My Jobs' API Query (Employer Dashboard)
echo "\nChecking 'My Jobs' Query:\n";
$stmt = $db->prepare("SELECT * FROM job WHERE employer_id = ? ORDER BY created_at DESC");
$stmt->execute([$employer['id']]);
$myJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
$foundMyJob = false;
foreach ($myJobs as $j) {
    if ($j['id'] == $jobId)
        $foundMyJob = true;
}
if ($foundMyJob) {
    echo "SUCCESS: Job found in 'My Jobs' query.\n";
} else {
    echo "FAILURE: Job MISSING from 'My Jobs' query.\n";
}

// 5. Simulate 'All Jobs' API Query (Employee/Employer "All" Section)
echo "\nChecking 'All Jobs' Query:\n";
$sql = "SELECT j.*, e.company_name, e.email as company_email 
        FROM job j 
        JOIN employer e ON j.employer_id = e.id 
        WHERE 1=1 ORDER BY j.created_at DESC";
$allJobs = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$foundAllJob = false;
foreach ($allJobs as $j) {
    if ($j['id'] == $jobId)
        $foundAllJob = true;
}
if ($foundAllJob) {
    echo "SUCCESS: Job found in 'All Jobs' query.\n";
} else {
    echo "FAILURE: Job MISSING from 'All Jobs' query.\n";
    // Debug why
    echo "Debug: Checking if JOIN fails...\n";
    $testJoin = $db->query("SELECT * FROM employer WHERE id = " . $employer['id'])->fetch();
    print_r($testJoin);
}
?>