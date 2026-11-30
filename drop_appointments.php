<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = get_db_connection();
if (!$pdo) {
    echo json_encode(['ok' => false, 'error' => 'Database connection failed. Please check MySQL server.']);
    exit;
}

try {
    $pdo->exec("DROP TABLE IF EXISTS `appointments`");
    echo json_encode(['ok' => true, 'message' => 'appointments table successfully dropped from MySQL database!']);
} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
