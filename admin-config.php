<?php
if (!function_exists('str_ends_with')) {
    function str_ends_with(string $haystack, string $needle): bool {
        return $needle === '' || substr_compare($haystack, $needle, -strlen($needle)) === 0;
    }
}
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}
date_default_timezone_set('Asia/Kolkata');

function start_admin_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('lc_admin_session');
    $sessionDirectory = __DIR__ . DIRECTORY_SEPARATOR . '.sessions';
    if (!is_dir($sessionDirectory)) {
        @mkdir($sessionDirectory, 0700, true);
    }
    if (is_dir($sessionDirectory) && is_writable($sessionDirectory)) {
        @session_save_path($sessionDirectory);
    }
    $isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Strict',
            'secure' => $isSecure,
        ]);
    } else {
        session_set_cookie_params(0, '/; samesite=Strict', '', $isSecure, true);
    }
    @session_start();
}

const ADMIN_USERNAME = 'life';
const ADMIN_PASSWORD_SHA256 = 'a4a773065453a48019a9da68aee886f56514a6352a876c4550d2f002b48de5bd';

function is_admin_logged_in(): bool {
    start_admin_session();
    return isset($_SESSION['admin_authenticated'], $_SESSION['admin_username'])
        && $_SESSION['admin_authenticated'] === true
        && $_SESSION['admin_username'] === ADMIN_USERNAME;
}

function require_admin_login(): void {
    start_admin_session();
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

require_once __DIR__ . '/db.php';

function submission_store_path(): string {
    $directory = __DIR__ . DIRECTORY_SEPARATOR . '.data';
    if (!is_dir($directory)) @mkdir($directory, 0755, true);
    return $directory . DIRECTORY_SEPARATOR . 'submissions.json';
}

function read_submissions(): array {
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT `id`, `type`, `name`, `email`, `phone`, `fields`, `submitted_at` FROM `submissions` ORDER BY `submitted_at` DESC");
            $rows = $stmt->fetchAll();
            if (!empty($rows)) {
                $items = [];
                foreach ($rows as $row) {
                    $fields = json_decode((string)($row['fields'] ?? '{}'), true);
                    if (!is_array($fields)) $fields = [];
                    $items[] = [
                        'id'           => (string)$row['id'],
                        'type'         => (string)$row['type'],
                        'submitted_at' => (string)$row['submitted_at'],
                        'fields'       => $fields
                    ];
                }
                return $items;
            }
        } catch (Exception $e) {
            error_log('Database read_submissions error: ' . $e->getMessage());
        }
    }

    $file = submission_store_path();
    if (!is_file($file)) return [];
    $raw = @file_get_contents($file);
    if (!$raw) return [];
    $items = json_decode($raw, true);
    return is_array($items) ? $items : [];
}

function save_submission(array $submission): bool {
    $id = (string)($submission['id'] ?? '');
    $type = (string)($submission['type'] ?? 'contact');
    $submittedAt = (string)($submission['submitted_at'] ?? date('c'));
    $fields = (array)($submission['fields'] ?? []);

    $name = (string)($fields['name'] ?? '');
    $email = (string)($fields['email'] ?? '');
    $phone = (string)($fields['phone'] ?? '');

    $dbDateTime = date('Y-m-d H:i:s', strtotime($submittedAt) ?: time());

    // 1. Save directly into MySQL database
    $pdo = get_db_connection();
    if ($pdo) {
        try {
            // Unified table for Admin Dashboard
            $stmt = $pdo->prepare("INSERT INTO `submissions` (`id`, `type`, `name`, `email`, `phone`, `fields`, `submitted_at`) VALUES (:id, :type, :name, :email, :phone, :fields, :submitted_at) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `email`=VALUES(`email`), `phone`=VALUES(`phone`), `fields`=VALUES(`fields`)");
            $stmt->execute([
                ':id'           => $id,
                ':type'         => $type,
                ':name'         => $name,
                ':email'        => $email,
                ':phone'        => $phone,
                ':fields'       => json_encode($fields, JSON_UNESCAPED_UNICODE),
                ':submitted_at' => $dbDateTime
            ]);

            // Typed table for easy viewing in phpMyAdmin
            if ($type === 'contact') {
                $cStmt = $pdo->prepare("INSERT INTO `contact_enquiries` (`submission_id`, `name`, `email`, `phone`, `service`, `subject`, `message`, `created_at`) VALUES (:sub_id, :name, :email, :phone, :service, :subject, :message, :created_at)");
                $cStmt->execute([
                    ':sub_id'     => $id,
                    ':name'       => $name,
                    ':email'      => $email,
                    ':phone'      => $phone,
                    ':service'    => (string)($fields['service'] ?? ''),
                    ':subject'    => (string)($fields['subject'] ?? ''),
                    ':message'    => (string)($fields['message'] ?? ''),
                    ':created_at' => $dbDateTime
                ]);
            } elseif ($type === 'job') {
                $jStmt = $pdo->prepare("INSERT INTO `job_applications` (`submission_id`, `name`, `dob`, `email`, `phone`, `address`, `position`, `qualification`, `skills`, `availability`, `applied_as`, `resume_file`, `photo_file`, `created_at`) VALUES (:sub_id, :name, :dob, :email, :phone, :address, :position, :qualification, :skills, :availability, :applied_as, :resume_file, :photo_file, :created_at)");
                $jStmt->execute([
                    ':sub_id'        => $id,
                    ':name'          => $name,
                    ':dob'           => (string)($fields['dob'] ?? ''),
                    ':email'         => $email,
                    ':phone'         => $phone,
                    ':address'       => (string)($fields['address'] ?? ''),
                    ':position'      => (string)($fields['position'] ?? ''),
                    ':qualification' => (string)($fields['qualification'] ?? ''),
                    ':skills'        => (string)($fields['skills'] ?? ''),
                    ':availability'  => (string)($fields['availability'] ?? ''),
                    ':applied_as'    => (string)($fields['applied_as'] ?? ''),
                    ':resume_file'   => (string)($fields['resume_file'] ?? ''),
                    ':photo_file'    => (string)($fields['photo_file'] ?? ''),
                    ':created_at'    => $dbDateTime
                ]);
            } elseif ($type === 'internship') {
                $iStmt = $pdo->prepare("INSERT INTO `internship_applications` (`submission_id`, `name`, `email`, `phone`, `address`, `education`, `college`, `domain`, `about`, `resume_file`, `photo_file`, `created_at`) VALUES (:sub_id, :name, :email, :phone, :address, :education, :college, :domain, :about, :resume_file, :photo_file, :created_at)");
                $iStmt->execute([
                    ':sub_id'      => $id,
                    ':name'        => $name,
                    ':email'       => $email,
                    ':phone'       => $phone,
                    ':address'     => (string)($fields['address'] ?? ''),
                    ':education'   => (string)($fields['education'] ?? ''),
                    ':college'     => (string)($fields['college'] ?? ''),
                    ':domain'      => (string)($fields['domain'] ?? ''),
                    ':about'       => (string)($fields['about'] ?? ''),
                    ':resume_file' => (string)($fields['resume_file'] ?? ''),
                    ':photo_file'  => (string)($fields['photo_file'] ?? ''),
                    ':created_at'  => $dbDateTime
                ]);
            }
        } catch (Exception $e) {
            error_log('Database save_submission error: ' . $e->getMessage());
        }
    }

    // 2. Also keep in JSON as a redundant backup
    $file = submission_store_path();
    $handle = @fopen($file, 'c+');
    if (!$handle || !@flock($handle, LOCK_EX)) {
        $raw = @file_get_contents($file);
        $items = json_decode($raw ?: '[]', true);
        if (!is_array($items)) $items = [];
        array_unshift($items, $submission);
        @file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        return true;
    }
    $content = stream_get_contents($handle);
    $items = json_decode($content ?: '[]', true);
    if (!is_array($items)) $items = [];
    array_unshift($items, $submission);
    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
    return true;
}