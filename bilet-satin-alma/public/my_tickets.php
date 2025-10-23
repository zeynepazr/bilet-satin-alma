<?php
require_once(__DIR__ . '/../config/database.php');
include(__DIR__ . '/../templates/header.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// t: tickets, tr: trips, c: companies
$stmt = $pdo->prepare("
    SELECT
        t.id as ticket_id,
        t.seat_number,
        t.purchase_date,
        tr.departure_location,
        tr.arrival_location,
        tr.departure_time,
        tr.price,
        c.name as company_name
    FROM tickets t
    JOIN trips tr ON t.trip_id = tr.id
    JOIN companies c ON tr.company_id = c.id
    WHERE t.user_id = ?
    ORDER BY tr.departure_time DESC
");
$stmt->execute([$user_id]);
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container">
    <h2>Biletlerim</h2>

    <?php
    $status = $_GET['status'] ?? '';
    if ($status === 'success'):
        echo '<p class="success">Biletiniz başarıyla iptal edildi ve ücreti hesabınıza iade edildi.</p>';
    elseif ($status === 'time_limit_exceeded'):
        echo '<p class="error">Seferin kalkış saatine 1 saatten az kaldığı için biletiniz iptal edilemez.</p>';
    elseif ($status === 'error' || $status === 'not_found'):
        echo '<p class="error">İşlem sırasında bir hata oluştu veya bilet bulunamadı.</p>';
    endif;
    ?>

    <?php if (empty($tickets)): ?>
        <p>Henüz satın alınmış biletiniz bulunmamaktadır.</p>
    <?php else: ?>
        <table class="tickets-table">
            <thead>
                <tr>
                    <th>Firma</th>
                    <th>Güzergah</th>
                    <th>Kalkış Zamanı</th>
                    <th>Koltuk No</th>
                    <th>Fiyat</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($ticket['company_name']); ?></td>
                        <td><?php echo htmlspecialchars($ticket['departure_location']); ?> &rarr; <?php echo htmlspecialchars($ticket['arrival_location']); ?></td>
                        <td><?php echo date('d.m.Y H:i', strtotime($ticket['departure_time'])); ?></td>
                        <td><?php echo htmlspecialchars($ticket['seat_number']); ?></td>
                        <td><?php echo htmlspecialchars($ticket['price']); ?> TL</td>
                        <td>
                            <a href="cancel_ticket.php?ticket_id=<?php echo $ticket['ticket_id']; ?>" class="btn-cancel">İptal Et</a>
                            <a href="download_pdf.php?ticket_id=<?php echo $ticket['ticket_id']; ?>" class="btn-pdf">PDF İndir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include(__DIR__ . '/../templates/footer.php'); ?>