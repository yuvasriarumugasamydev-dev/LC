<?php
require_once __DIR__ . '/db.php';

$pdo = get_db_connection();
if (!$pdo) {
    die("Database connection failed. Please ensure MySQL is running in XAMPP.");
}

$queries = [
    "submissions" => "CREATE TABLE IF NOT EXISTS `submissions` (
        `id` VARCHAR(64) NOT NULL PRIMARY KEY,
        `type` VARCHAR(50) NOT NULL,
        `name` VARCHAR(255) NULL,
        `email` VARCHAR(255) NULL,
        `phone` VARCHAR(50) NULL,
        `fields` LONGTEXT NOT NULL,
        `submitted_at` DATETIME NOT NULL,
        INDEX (`type`),
        INDEX (`submitted_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

    "contact_enquiries" => "CREATE TABLE IF NOT EXISTS `contact_enquiries` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `submission_id` VARCHAR(64) NULL,
        `name` VARCHAR(255) NOT NULL,
        `email` VARCHAR(255) NULL,
        `phone` VARCHAR(50) NULL,
        `service` VARCHAR(255) NULL,
        `subject` VARCHAR(255) NULL,
        `message` TEXT NULL,
        `created_at` DATETIME NOT NULL,
        INDEX (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

    "job_applications" => "CREATE TABLE IF NOT EXISTS `job_applications` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `submission_id` VARCHAR(64) NULL,
        `name` VARCHAR(255) NOT NULL,
        `dob` VARCHAR(50) NULL,
        `email` VARCHAR(255) NULL,
        `phone` VARCHAR(50) NULL,
        `address` TEXT NULL,
        `position` VARCHAR(255) NULL,
        `qualification` VARCHAR(255) NULL,
        `skills` TEXT NULL,
        `availability` VARCHAR(100) NULL,
        `applied_as` VARCHAR(100) NULL,
        `resume_file` VARCHAR(500) NULL,
        `photo_file` VARCHAR(500) NULL,
        `created_at` DATETIME NOT NULL,
        INDEX (`position`),
        INDEX (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

    "internship_applications" => "CREATE TABLE IF NOT EXISTS `internship_applications` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `submission_id` VARCHAR(64) NULL,
        `name` VARCHAR(255) NOT NULL,
        `email` VARCHAR(255) NULL,
        `phone` VARCHAR(50) NULL,
        `address` TEXT NULL,
        `education` VARCHAR(255) NULL,
        `college` VARCHAR(255) NULL,
        `domain` VARCHAR(255) NULL,
        `about` TEXT NULL,
        `resume_file` VARCHAR(500) NULL,
        `photo_file` VARCHAR(500) NULL,
        `created_at` DATETIME NOT NULL,
        INDEX (`domain`),
        INDEX (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
];

// Ensure appointments table is dropped if it exists
try {
    $pdo->exec("DROP TABLE IF EXISTS `appointments`");
} catch (PDOException $e) {
    // Ignore if already dropped
}

$results = [];
foreach ($queries as $tableName => $sql) {
    try {
        $pdo->exec($sql);
        $results[$tableName] = "Table created / exists successfully!";
    } catch (PDOException $e) {
        $results[$tableName] = "Error: " . $e->getMessage();
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'ok' => true,
    'database' => DB_NAME,
    'tables' => $results
], JSON_PRETTY_PRINT);
