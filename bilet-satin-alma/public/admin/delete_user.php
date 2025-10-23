<?php
require_once(__DIR__ . '/../../config/database.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    header('Location: /bilet-satin-alma/public/index.php');
    exit();
}

$user_id_to_delete = $_GET['id'] ?? null;
if (!$user_id_to_delete) {
    header('Location: manage_company_admins.php');
    exit();
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'Firma Admin'");
$stmt->execute([$user_id_to_delete]);

header('Location: manage_company_admins.php?status=deleted');
exit();
?>