<?php
require_once __DIR__ . '/../config/database.php';

try {
    // Enable foreign keys
    $db->exec("PRAGMA foreign_keys = ON;");

    // 1. Admin Table
    $db->exec("CREATE TABLE IF NOT EXISTS admin (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. Employer Table
    $db->exec("CREATE TABLE IF NOT EXISTS employer (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        company_name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        phone TEXT,
        address TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // 3. Employee Table
    $db->exec("CREATE TABLE IF NOT EXISTS employee (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        full_name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        phone TEXT,
        age INTEGER,
        gender TEXT,
        place TEXT,
        photo_path TEXT,
        resume_link TEXT,
        skills TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // 4. Job Table
    $db->exec("CREATE TABLE IF NOT EXISTS job (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        employer_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        description TEXT NOT NULL,
        salary TEXT,
        status TEXT DEFAULT 'open', -- open, closed
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (employer_id) REFERENCES employer(id) ON DELETE CASCADE
    )");

    // 5. Job Request (Application) Table
    $db->exec("CREATE TABLE IF NOT EXISTS job_request (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        job_id INTEGER NOT NULL,
        employee_id INTEGER NOT NULL,
        status TEXT DEFAULT 'pending', -- pending, accepted, rejected
        applied_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (job_id) REFERENCES job(id) ON DELETE CASCADE,
        FOREIGN KEY (employee_id) REFERENCES employee(id) ON DELETE CASCADE
    )");

    // 6. Job History (Ideally could be derived from requests, but per requirements we make a table)
    // We can use this to store completed jobs or past employment records
    $db->exec("CREATE TABLE IF NOT EXISTS job_history (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        employee_id INTEGER NOT NULL,
        job_title TEXT NOT NULL,
        company_name TEXT NOT NULL,
        start_date DATE,
        end_date DATE,
        description TEXT,
        FOREIGN KEY (employee_id) REFERENCES employee(id) ON DELETE CASCADE
    )");

    // 7. Rating Table
    $db->exec("CREATE TABLE IF NOT EXISTS rating (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        job_id INTEGER,
        from_user_role TEXT NOT NULL, -- 'employer' or 'employee'
        from_user_id INTEGER NOT NULL,
        to_user_id INTEGER NOT NULL,
        score INTEGER CHECK(score >= 1 AND score <= 5),
        comment TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (job_id) REFERENCES job(id) ON DELETE SET NULL
    )");

    // Insert a default admin account
    // Password is 'admin123'
    $adminPwd = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT OR IGNORE INTO admin (username, password) VALUES ('admin', ?)");
    $stmt->execute([$adminPwd]);

    // Insert test employer account
    $empPwd = password_hash('testwork', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT OR IGNORE INTO employer (company_name, email, password) VALUES ('Test Company', 'testwork@gmail.com', ?)");
    $stmt->execute([$empPwd]);

    // Insert test employee account
    $userPwd = password_hash('test123', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT OR IGNORE INTO employee (full_name, email, password) VALUES ('Test User', 'test@gmail.com', ?)");
    $stmt->execute([$userPwd]);

    echo "Database initialized successfully with all tables and default test accounts.";

} catch (PDOException $e) {
    die("DB Init failed: " . $e->getMessage());
}
?>
