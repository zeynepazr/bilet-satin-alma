<?php
require_once(__DIR__ . '/../../config/database.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    header('Location: /bilet-satin-alma/public/index.php');
    exit();
}

$company_id = $_GET['id'] ?? null;
if (!$company_id) {
    header('Location: manage_companies.php');
    exit();
}

$stmt_trips = $pdo->prepare("SELECT COUNT(*) FROM trips WHERE company_id = ?");
$stmt_trips->execute([$company_id]);
$trip_count = $stmt_trips->fetchColumn();

$stmt_users = $pdo->prepare("SELECT COUNT(*) FROM users WHERE company_id = ? AND role = 'Firma Admin'");
$stmt_users->execute([$company_id]);
$user_count = $stmt_users->fetchColumn();

if ($trip_count > 0 || $user_count > 0) {
    $error_msg = "Bu firma, üzerine kayıtlı seferler veya kullanıcılar olduğu için silinemez!";
    header('Location: manage_companies.php?status=delete_error&msg=' . urlencode($error_msg));
    exit();
}

$stmt_delete = $pdo->prepare("DELETE FROM companies WHERE id = ?");
$stmt_delete->execute([$company_id]);

header('Location: manage_companies.php?status=deleted');
exit();
?>