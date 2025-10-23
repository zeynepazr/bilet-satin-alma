<?php
require_once(__DIR__ . '/../config/database.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$ticket_id = $_GET['ticket_id'] ?? null;
if (!$ticket_id) {
    header('Location: my_tickets.php?status=error');
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("
        SELECT t.id, t.user_id, tr.departure_time, tr.price
        FROM tickets t
        JOIN trips tr ON t.trip_id = tr.id
        WHERE t.id = ? AND t.user_id = ?
    ");
    $stmt->execute([$ticket_id, $user_id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ticket) {
        header('Location: my_tickets.php?status=not_found');
        exit();
    }

    $time_diff_seconds = strtotime($ticket['departure_time']) - time();
    if ($time_diff_seconds < 3600) { // 3600 saniye = 1 saat
        header('Location: my_tickets.php?status=time_limit_exceeded');
        exit();
    }

    $pdo->beginTransaction();

    $stmt_refund = $pdo->prepare("UPDATE users SET credit = credit + ? WHERE id = ?");
    $stmt_refund->execute([$ticket['price'], $user_id]);

    $stmt_delete = $pdo->prepare("DELETE FROM tickets WHERE id = ?");
    $stmt_delete->execute([$ticket_id]);

    $pdo->commit();

    header('Location: my_tickets.php?status=success');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header('Location: my_tickets.php?status=error');
    exit();
}