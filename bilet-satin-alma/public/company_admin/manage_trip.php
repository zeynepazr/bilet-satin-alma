<?php
require_once(__DIR__ . '/../../config/database.php');
include_once(__DIR__ . '/../../templates/header.php');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Firma Admin') {
    echo "<div class='container'><p class='error'>Bu sayfaya erişim yetkiniz yok.</p></div>";
    include_once(__DIR__ . '/../../templates/footer.php');
    exit();
}

$company_id = $_SESSION['company_id'];
$trip_id = $_GET['id'] ?? null;
$is_editing = !is_null($trip_id);

$departure_location = '';
$arrival_location = '';
$departure_time = '';
$arrival_time = '';
$price = '';
$seat_count = '';
$error = '';

if ($is_editing) {
    $stmt = $pdo->prepare("SELECT * FROM trips WHERE id = ? AND company_id = ?");
    $stmt->execute([$trip_id, $company_id]);
    $trip = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$trip) {
        echo "<div class='container'><p class='error'>Sefer bulunamadı veya bu seferi düzenleme yetkiniz yok.</p></div>";
        include_once(__DIR__ . '/../../templates/footer.php');
        exit();
    }

    $departure_location = $trip['departure_location'];
    $arrival_location = $trip['arrival_location'];
    $departure_time = date('Y-m-d\TH:i', strtotime($trip['departure_time'])); 
    $arrival_time = date('Y-m-d\TH:i', strtotime($trip['arrival_time']));
    $price = $trip['price'];
    $seat_count = $trip['seat_count'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $departure_location = $_POST['departure_location'];
    $arrival_location = $_POST['arrival_location'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $price = $_POST['price'];
    $seat_count = $_POST['seat_count'];

    if (empty($departure_location) || empty($arrival_location) || empty($departure_time) || empty($arrival_time) || empty($price) || empty($seat_count)) {
        $error = "Tüm alanların doldurulması zorunludur.";
    } else {
        if ($is_editing) {
            $stmt = $pdo->prepare("UPDATE trips SET departure_location = ?, arrival_location = ?, departure_time = ?, arrival_time = ?, price = ?, seat_count = ? WHERE id = ? AND company_id = ?");
            $stmt->execute([$departure_location, $arrival_location, $departure_time, $arrival_time, $price, $seat_count, $trip_id, $company_id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO trips (company_id, departure_location, arrival_location, departure_time, arrival_time, price, seat_count) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$company_id, $departure_location, $arrival_location, $departure_time, $arrival_time, $price, $seat_count]);
        }
        header("Location: index.php");
        exit();
    }
}
?>

<div class="container">
    <h2><?php echo $is_editing ? 'Seferi Düzenle' : 'Yeni Sefer Ekle'; ?></h2>
    
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form class="form-container" action="manage_trip.php<?php echo $is_editing ? '?id='.$trip_id : ''; ?>" method="post">
        <label for="departure_location">Kalkış Yeri:</label>
        <input type="text" id="departure_location" name="departure_location" value="<?php echo htmlspecialchars($departure_location); ?>" required>

        <label for="arrival_location">Varış Yeri:</label>
        <input type="text" id="arrival_location" name="arrival_location" value="<?php echo htmlspecialchars($arrival_location); ?>" required>

        <label for="departure_time">Kalkış Zamanı:</label>
        <input type="datetime-local" id="departure_time" name="departure_time" value="<?php echo htmlspecialchars($departure_time); ?>" required>

        <label for="arrival_time">Varış Zamanı:</label>
        <input type="datetime-local" id="arrival_time" name="arrival_time" value="<?php echo htmlspecialchars($arrival_time); ?>" required>

        <label for="price">Fiyat (TL):</label>
        <input type="number" step="0.01" id="price" name="price" value="<?php echo htmlspecialchars($price); ?>" required>

        <label for="seat_count">Koltuk Sayısı:</label>
        <input type="number" id="seat_count" name="seat_count" value="<?php echo htmlspecialchars($seat_count); ?>" required>

        <button type="submit"><?php echo $is_editing ? 'Güncelle' : 'Kaydet'; ?></button>
    </form>
</div>

<?php include_once(__DIR__ . '/../../templates/footer.php'); ?>