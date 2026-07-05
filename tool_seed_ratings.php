<?php
// tool_seed_ratings.php
require_once 'config/database.php';

try {
    // Get all employees
    $stmt = $db->query("SELECT id FROM employee");
    $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($ids as $id) {
        $rating = number_format(3.0 + (mt_rand() / mt_getrandmax()) * 2.0, 1);
        $update = $db->prepare("UPDATE employee SET rating = ? WHERE id = ?");
        $update->execute([$rating, $id]);
        echo "Updated Employee $id with rating $rating\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>