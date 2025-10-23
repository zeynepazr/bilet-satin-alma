<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../lib/fpdf.php'); 
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$ticket_id = $_GET['ticket_id'] ?? null;
if (!$ticket_id) { die("Bilet ID'si belirtilmedi."); }

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("
        SELECT t.seat_number, u.name as user_name, c.name as company_name,
               tr.departure_location, tr.arrival_location, tr.departure_time, tr.price
        FROM tickets t
        JOIN users u ON t.user_id = u.id
        JOIN trips tr ON t.trip_id = tr.id
        JOIN companies c ON tr.company_id = c.id
        WHERE t.id = ? AND t.user_id = ?
    ");
    $stmt->execute([$ticket_id, $user_id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ticket) { die("Bilet bulunamadı veya yetkiniz yok."); }

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);

    $company_name = iconv('UTF-8', 'Windows-1254', $ticket['company_name']);
    $title = iconv('UTF-8', 'Windows-1254', 'YOLCU BİLETİ');

    $pdf->Cell(0, 10, $company_name, 0, 1, 'C');
    $pdf->Cell(0, 10, $title, 0, 1, 'C');
    $pdf->Ln(10);

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(40, 10, iconv('UTF-8', 'Windows-1254', 'Yolcu Adı:'), 0, 0);
    $pdf->Cell(0, 10, iconv('UTF-8', 'Windows-1254', $ticket['user_name']), 0, 1);
    $pdf->Cell(40, 10, iconv('UTF-8', 'Windows-1254', 'Güzergah:'), 0, 0);
    $pdf->Cell(0, 10, iconv('UTF-8', 'Windows-1254', $ticket['departure_location'] . ' -> ' . $ticket['arrival_location']), 0, 1);
    $pdf->Cell(40, 10, iconv('UTF-8', 'Windows-1254', 'Kalkış Zamanı:'), 0, 0);
    $pdf->Cell(0, 10, date('d.m.Y H:i', strtotime($ticket['departure_time'])), 0, 1);
    $pdf->Cell(40, 10, iconv('UTF-8', 'Windows-1254', 'Koltuk No:'), 0, 0);
    $pdf->Cell(0, 10, $ticket['seat_number'], 0, 1);

    $pdf->Output('D', 'bilet-'.$ticket_id.'.pdf');
    exit;

} catch (Exception $e) {
    die("PDF oluşturulurken bir hata oluştu: " . $e->getMessage());
}