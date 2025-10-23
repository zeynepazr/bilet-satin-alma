<?php
require_once(__DIR__ . '/../../config/database.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    header('Location: /bilet-satin-alma/public/index.php');
    exit();
}

$coupon_id = $_GET['id'] ?? null;
if (!$coupon_id) {
    header('Location: manage_coupons.php');
    exit();
}

$stmt = $pdo->prepare("DELETE FROM coupons WHERE id = ?");
$stmt->execute([$coupon_id]);

header('Location: manage_coupons.php?status=deleted');
exit();
?>