<?php
require_once(__DIR__ . '/../../config/database.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Firma Admin') {
    header('Location: /bilet-satin-alma/public/index.php');
    exit();
}

$company_id = $_SESSION['company_id'];
$trip_id = $_GET['id'] ?? null;

if (!$trip_id) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare("DELETE FROM trips WHERE id = ? AND company_id = ?");
$stmt->execute([$trip_id, $company_id]);

header('Location: index.php?status=deleted');
exit();
?>