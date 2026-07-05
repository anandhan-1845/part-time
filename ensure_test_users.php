<?php
// ensure_test_users.php
require_once __DIR__ . '/config/database.php';

echo "--- Seeding Test Users ---\n";

function createUser($db, $table, $identifierCol, $identifierVal, $password, $extraCols = [])
{
    try {
        // Check if exists
        $stmt = $db->prepare("SELECT id FROM $table WHERE $identifierCol = ?");
        $stmt->execute([$identifierVal]);
        if ($stmt->fetch()) {
            echo ucfirst($table) . " user '$identifierVal' already exists.\n";
            // Optional: Update password to ensure it matches requirement
            $pwdHash = password_hash($password, PASSWORD_DEFAULT);
            $update = $db->prepare("UPDATE $table SET password = ? WHERE $identifierCol = ?");
            $update->execute([$pwdHash, $identifierVal]);
            echo "Password updated for '$identifierVal'.\n";
            return;
        }

        // Insert
        $cols = array_keys($extraCols);
        $cols[] = $identifierCol;
        $cols[] = 'password';

        $placeholders = implode(',', array_fill(0, count($cols), '?'));
        $colNames = implode(',', $cols);

        $values = array_values($extraCols);
        $values[] = $identifierVal;
        $values[] = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare("INSERT INTO $table ($colNames) VALUES ($placeholders)");
        $stmt->execute($values);
        echo "Created " . ucfirst($table) . " user '$identifierVal'.\n";

    } catch (PDOException $e) {
        echo "Error creating $identifierVal: " . $e->getMessage() . "\n";
    }
}

// 1. Employee: test@gmail.com / test123
createUser($db, 'employee', 'email', 'test@gmail.com', 'test123', [
    'full_name' => 'Test Employee',
    'resume_link' => 'https://example.com/resume.pdf'
]);

// 2. Employer: testwork@gmail.com / testwork
createUser($db, 'employer', 'email', 'testwork@gmail.com', 'testwork', [
    'company_name' => 'Test Company',
    'phone' => '1234567890'
]);

// 3. Admin: admin / admin123
createUser($db, 'admin', 'username', 'admin', 'admin123', []);

echo "\n--- Seeding Complete ---\n";
?>