<?php
require_once(__DIR__ . '/../../config/database.php');
include_once(__DIR__ . '/../../templates/header.php');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Firma Admin') {
    echo "<div class='container'><p class='error'>Bu sayfaya erişim yetkiniz yok.</p></div>";
    include_once(__DIR__ . '/../../templates/footer.php');
    exit();
}

$company_id = $_SESSION['company_id'];
if (!$company_id) {
    echo "<div class='container'><p class='error'>Hesabınız herhangi bir firmaya atanmamış.</p></div>";
    include_once(__DIR__ . '/../../templates/footer.php');
    exit();
}

$stmt_trips = $pdo->prepare("SELECT * FROM trips WHERE company_id = ? ORDER BY departure_time DESC");
$stmt_trips->execute([$company_id]);
$trips = $stmt_trips->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2>Firma Sefer Yönetimi</h2>
    <?php
    $status = $_GET['status'] ?? '';
    if ($status === 'deleted'):
        echo '<p class="success">Sefer başarıyla silindi.</p>';
    endif;
?>
    <a href="manage_trip.php" class="btn">Yeni Sefer Ekle</a>
    
    <table class="tickets-table" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Güzergah</th>
                <th>Kalkış Zamanı</th>
                <th>Fiyat</th>
                <th>Koltuk Sayısı</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($trips)): ?>
                <tr>
                    <td colspan="5">Bu firmaya ait henüz sefer bulunmamaktadır.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($trips as $trip): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($trip['departure_location']); ?> &rarr; <?php echo htmlspecialchars($trip['arrival_location']); ?></td>
                        <td><?php echo date('d.m.Y H:i', strtotime($trip['departure_time'])); ?></td>
                        <td><?php echo htmlspecialchars($trip['price']); ?> TL</td>
                        <td><?php echo htmlspecialchars($trip['seat_count']); ?></td>
                        <td>
                            <a href="manage_trip.php?id=<?php echo $trip['id']; ?>">Düzenle</a>
                            <a href="delete_trip.php?id=<?php echo $trip['id']; ?>" onclick="return confirm('Bu seferi silmek istediğinizden emin misiniz?');" style="color: red;">Sil</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once(__DIR__ . '/../../templates/footer.php'); ?>