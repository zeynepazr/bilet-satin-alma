<?php
require_once __DIR__ . '/../config/database.php';
include __DIR__ . '/../templates/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$trip_id = $_GET['trip_id'] ?? null;
if (!$trip_id) {
    echo "<h1>Geçersiz Sefer</h1>";
    include __DIR__ . '/../templates/footer.php';
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM trips WHERE id = ?");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    echo "<h1>Sefer Bulunamadı</h1>";
    include __DIR__ . '/../templates/footer.php';
    exit();
}

$stmt_sold = $pdo->prepare("SELECT seat_number FROM tickets WHERE trip_id = ?");
$stmt_sold->execute([$trip_id]);
$sold_seats = $stmt_sold->fetchAll(PDO::FETCH_COLUMN); 

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_seat = $_POST['seat_number'] ?? null;

    if ($selected_seat) {
        $stmt_user = $pdo->prepare("SELECT credit FROM users WHERE id = ?");
        $stmt_user->execute([$_SESSION['user_id']]);
        $user_credit = $stmt_user->fetchColumn();

        if ($user_credit >= $trip['price']) {
            try {
                $pdo->beginTransaction();
                $new_credit = $user_credit - $trip['price'];
                $stmt_update = $pdo->prepare("UPDATE users SET credit = ? WHERE id = ?");
                $stmt_update->execute([$new_credit, $_SESSION['user_id']]);

                $stmt_insert = $pdo->prepare("INSERT INTO tickets (user_id, trip_id, seat_number) VALUES (?, ?, ?)");
                $stmt_insert->execute([$_SESSION['user_id'], $trip_id, $selected_seat]);
                
           
                $pdo->commit();
                $success = "Tebrikler! {$selected_seat} numaralı koltuk başarıyla satın alındı.";
                
                $sold_seats[] = $selected_seat;

            } catch (Exception $e) {
               
                $pdo->rollBack();
                $error = "Bilet alımı sırasında bir hata oluştu: " . $e->getMessage();
            }
        } else {
            $error = "Yetersiz bakiye!";
        }
    }
}

?>

<div class="container">
    <h2>Bilet Satın Al</h2>
    <h3><?php echo htmlspecialchars($trip['departure_location']); ?> &rarr; <?php echo htmlspecialchars($trip['arrival_location']); ?></h3>
    <p><strong>Tarih:</strong> <?php echo date('d.m.Y H:i', strtotime($trip['departure_time'])); ?></p>
    <p><strong>Fiyat:</strong> <?php echo htmlspecialchars($trip['price']); ?> TL</p>
    
    <?php if ($success): ?><p class="success"><?php echo $success; ?></p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>

    <h4>Koltuk Seçimi</h4>
    <div class="seat-selection">
        <form action="buy_ticket.php?trip_id=<?php echo $trip_id; ?>" method="post">
            <?php for ($i = 1; $i <= $trip['seat_count']; $i++): ?>
                <?php 
                $is_sold = in_array($i, $sold_seats);
                ?>
                <button type="submit" name="seat_number" value="<?php echo $i; ?>" 
                        class="seat <?php echo $is_sold ? 'sold' : 'available'; ?>" 
                        <?php echo $is_sold ? 'disabled' : ''; ?>>
                    <?php echo $i; ?>
                </button>
            <?php endfor; ?>
        </form>
    </div>
    <div class="seat-info">
        <span class="seat available"></span> Boş
        <span class="seat sold"></span> Dolu
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>