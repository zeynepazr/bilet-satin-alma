<?php
require_once __DIR__ . '/../config/database.php';
include __DIR__ . '/../templates/header.php';

$stmt = $pdo->query("
    SELECT trips.*, companies.name as company_name 
    FROM trips 
    JOIN companies ON trips.company_id = companies.id
    ORDER BY departure_time ASC
");
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1>Aktif Seferler</h1>
    <div class="trip-list">
        <?php if (empty($trips)): ?>
            <p>Şu anda aktif sefer bulunmamaktadır.</p>
        <?php else: ?>
            <?php foreach ($trips as $trip): ?>
                <div class="trip-card">
                    <h3><?php echo htmlspecialchars($trip['departure_location']); ?> &rarr; <?php echo htmlspecialchars($trip['arrival_location']); ?></h3>
                    <p><strong>Firma:</strong> <?php echo htmlspecialchars($trip['company_name']); ?></p>
                    <p><strong>Kalkış:</strong> <?php echo date('d.m.Y H:i', strtotime($trip['departure_time'])); ?></p>
                    <p class="price"><?php echo htmlspecialchars($trip['price']); ?> TL</p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="buy_ticket.php?trip_id=<?php echo $trip['id']; ?>" class="btn">Bilet Al</a>
                    <?php else: ?>
                         <a href="login.php" class="btn">Bilet Almak İçin Giriş Yapın</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>