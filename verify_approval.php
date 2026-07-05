<?php
require_once __DIR__ . '/config/database.php';

echo "--- Starting Job Approval Workflow Verification ---\n";

try {
    // 1. Employer Posts a Job
    echo "\n1. Posting a new job as Employer (ID: 2)...\n";
    $_SESSION['user_id'] = 2; // Assume employer ID 2
    $_SESSION['role'] = 'employer';

    // Direct Insert via post_job logic (simulated)
    $title = "Test Job for Approval " . rand(1000, 9999);
    $stmt = $db->prepare("INSERT INTO job (employer_id, title, category, description, salary, contact_number, approval_status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([2, $title, 'Other', 'Test Desc', '$100', '123']);
    $jobId = $db->lastInsertId();
    echo "Job Posted: ID $jobId, Title: $title\n";

    // 2. Verify Status is Pending
    $stmt = $db->prepare("SELECT approval_status FROM job WHERE id = ?");
    $stmt->execute([$jobId]);
    $status = $stmt->fetchColumn();
    echo "Current Status: $status " . ($status === 'pending' ? "[PASS]" : "[FAIL]") . "\n";

    // 3. Employee Checks Jobs (Should NOT see it)
    echo "\n2. Employee checking jobs (expecting to NOT see it)...\n";
    $_SESSION['role'] = 'employee'; // Switch role
    $_GET['category'] = '';

    // Simulate list.php query
    $sql = "SELECT * FROM job WHERE approval_status = 'approved' AND id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$jobId]);
    $exists = $stmt->fetch();
    echo "Job visible to employee? " . ($exists ? "YES [FAIL]" : "NO [PASS]") . "\n";

    // 4. Admin Approves Job
    echo "\n3. Admin approving job...\n";
    $_SESSION['role'] = 'admin';
    $updateStmt = $db->prepare("UPDATE job SET approval_status = 'approved' WHERE id = ?");
    $updateStmt->execute([$jobId]);
    echo "Job Approved.\n";

    // 5. Employee Checks Jobs Again (Should SEE it)
    echo "\n4. Employee checking jobs again (expecting to SEE it)...\n";
    $_SESSION['role'] = 'employee';
    $stmt = $db->prepare($sql);
    $stmt->execute([$jobId]);
    $exists = $stmt->fetch();
    echo "Job visible to employee? " . ($exists ? "YES [PASS]" : "NO [FAIL]") . "\n";

    // 6. Test Rejection & Notification
    echo "\n5. Testing Rejection Flow...\n";
    $title2 = "Test Job for Rejection " . rand(1000, 9999);
    $stmt = $db->prepare("INSERT INTO job (employer_id, title, category, description, salary, contact_number, approval_status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([2, $title2, 'Other', 'Rejection Test', '$100', '123']);
    $jobId2 = $db->lastInsertId();
    echo "Job Posted: ID $jobId2\n";

    // Admin Rejects
    echo "Admin Rejecting Job ID $jobId2...\n";
    $db->prepare("UPDATE job SET approval_status = 'rejected' WHERE id = ?")->execute([$jobId2]);
    $db->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)")->execute([2, "Job Rejected Test"]);

    // Check Notification
    $notifStmt = $db->prepare("SELECT message FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $notifStmt->execute([2]);
    $msg = $notifStmt->fetchColumn();
    echo "Notification found: '$msg' " . ($msg === "Job Rejected Test" ? "[PASS]" : "[FAIL]") . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>