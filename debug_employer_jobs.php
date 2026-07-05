<?php
// debug_employer_jobs.php
require_once __DIR__ . '/public/../config/database.php';

echo "Checking Job Ownership...\n";

// List all jobs and their employer_ids
$jobs = $db->query("SELECT id, title, employer_id FROM job")->fetchAll(PDO::FETCH_ASSOC);
print_r($jobs);

// List all employers
$employers = $db->query("SELECT id, email, company_name FROM employer")->fetchAll(PDO::FETCH_ASSOC);
print_r($employers);
?>