<?php
declare(strict_types=1);
session_start();

const DB_HOST = '127.0.0.1';
const DB_NAME = 'hospital_booking';
const DB_USER = 'root';
const DB_PASS = ''; // Set your XAMPP MySQL password here if you configured one.

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function logged_in(): bool { return isset($_SESSION['patient_id']); }
function admin_logged_in(): bool { return isset($_SESSION['admin_id']); }
function require_login(): void { if (!logged_in()) { header('Location: login.php'); exit; } }
function require_admin(): void { if (!admin_logged_in()) { header('Location: admin_login.php'); exit; } }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function take_flash(): string { $message = (string)($_SESSION['flash'] ?? ''); unset($_SESSION['flash']); return $message; }
function valid_patient_input(array $data, bool $withPassword = true): array {
    $errors = [];
    $name = trim((string)($data['name'] ?? ''));
    if (!preg_match('/^[A-Za-z ]{3,30}$/', $name)) $errors[] = 'Name must be 3–30 letters and spaces only.';
    $email = trim((string)($data['email'] ?? ''));
    if (!preg_match('/^[\w.-]+@[\w-]+\.[A-Za-z]{2,}$/', $email)) $errors[] = 'Enter a valid email address.';
    $phone = trim((string)($data['phone'] ?? ''));
    if (!preg_match('/^[6-9]\d{9}$/', $phone)) $errors[] = 'Phone must be 10 digits starting with 6–9.';
    $dob = trim((string)($data['dob'] ?? ''));
    $date = DateTime::createFromFormat('!Y-m-d', $dob);
    $dateErrors = DateTime::getLastErrors();
    $dateValid = $date && $date->format('Y-m-d') === $dob && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0));
    if (!$dateValid || $date > new DateTime('today') || $date->diff(new DateTime('today'))->y < 18) $errors[] = 'Date of birth must be valid and you must be at least 18.';
    if ($withPassword) {
        $password = (string)($data['password'] ?? '');
        if (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) $errors[] = 'Password needs 8+ characters, an uppercase letter, a digit, and a symbol.';
        if (!hash_equals($password, (string)($data['confirm_password'] ?? ''))) $errors[] = 'Passwords do not match.';
    }
    return $errors;
}
function page_start(string $title): void {
    $flash = take_flash();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . h($title) . ' | CarePoint</title><link rel="stylesheet" href="style.css"><script src="script.js" defer></script></head><body><header class="topbar"><a class="brand" href="' . (logged_in() ? 'dashboard.php' : 'login.php') . '"><span class="brand-mark">+</span> CarePoint</a>';
    if (logged_in()) echo '<nav><a href="dashboard.php">Dashboard</a><a href="doctors.php">Doctors</a><a href="appointments.php">My appointments</a><a href="profile.php">Profile</a><a class="nav-cta" href="logout.php">Sign out</a></nav>';
    elseif (admin_logged_in()) echo '<nav><a href="admin.php">Overview</a><a href="admin_doctors.php">Doctors</a><a href="admin_patients.php">Patients</a><a href="admin_appointments.php">Appointments</a><a class="nav-cta" href="admin_logout.php">Sign out</a></nav>';
    echo '</header><main class="container">';
    if ($flash !== '') echo '<div class="notice">' . h($flash) . '</div>';
}
function page_end(): void { echo '</main><footer>CarePoint Hospital · For emergencies, contact your local emergency service.</footer></body></html>'; }
