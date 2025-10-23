<?php
require_once(__DIR__ . '/../../config/database.php');
include_once(__DIR__ . '/../../templates/header.php');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    echo "<div class='container'><p class='error'>Bu sayfaya erişim yetkiniz yok.</p></div>";
    include_once(__DIR__ . '/../../templates/footer.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_coupon'])) {
    $code = trim(strtoupper($_POST['code']));
    $discount_rate = filter_var($_POST['discount_rate'], FILTER_VALIDATE_INT);
    $usage_limit = filter_var($_POST['usage_limit'], FILTER_VALIDATE_INT);
    $expires_at = $_POST['expires_at'];

    if (!empty($code) && $discount_rate > 0 && $discount_rate <= 100 && $usage_limit > 0 && !empty($expires_at)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO coupons (code, discount_rate, usage_limit, expires_at) VALUES (?, ?, ?, ?)");
            $stmt->execute([$code, $discount_rate, $usage_limit, $expires_at]);
            $success = "Kupon başarıyla eklendi.";
        } catch (PDOException $e) {
            $error = "Bu kupon kodu zaten mevcut veya bir hata oluştu.";
        }
    } else {
        $error = "Tüm alanlar doğru bir şekilde doldurulmalıdır (İndirim Oranı 1-100 arası olmalı).";
    }
}

$coupons = $pdo->query("SELECT * FROM coupons ORDER BY expires_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2>İndirim Kuponlarını Yönet</h2>
    <p><a href="index.php">&larr; Admin Paneline Geri Dön</a></p>

    <div class="form-container" style="margin-bottom: 30px;">

    <?php
    $status = $_GET['status'] ?? '';
    if ($status === 'deleted') {
        echo '<p class="success">Kupon başarıyla silindi.</p>';
    } elseif ($status === 'updated') {
        echo '<p class="success">Kupon başarıyla güncellendi.</p>';
    }
    ?>

    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
    <?php if ($success): ?><p class="success"><?php echo $success; ?></p><?php endif; ?>




        <h3>Yeni Kupon Ekle</h3>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <?php if ($success): ?><p class="success"><?php echo $success; ?></p><?php endif; ?>
        <form action="manage_coupons.php" method="post">
            <label for="code">Kupon Kodu:</label>
            <input type="text" id="code" name="code" required>

            <label for="discount_rate">İndirim Oranı (%):</label>
            <input type="number" id="discount_rate" name="discount_rate" min="1" max="100" required>

            <label for="usage_limit">Kullanım Limiti:</label>
            <input type="number" id="usage_limit" name="usage_limit" min="1" required>

            <label for="expires_at">Son Kullanma Tarihi:</label>
            <input type="datetime-local" id="expires_at" name="expires_at" required>
            
            <button type="submit" name="add_coupon">Ekle</button>
        </form>
    </div>

    <h3>Mevcut Kuponlar</h3>
    <table class="tickets-table">
        <thead>
            <tr>
                <th>Kod</th>
                <th>İndirim Oranı</th>
                <th>Kullanım (Kullanılan/Limit)</th>
                <th>Son Kullanma Tarihi</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($coupons as $coupon): ?>
                <tr>
                    <td><?php echo htmlspecialchars($coupon['code']); ?></td>
                    <td>%<?php echo htmlspecialchars($coupon['discount_rate']); ?></td>
                    <td><?php echo $coupon['times_used']; ?> / <?php echo $coupon['usage_limit']; ?></td>
                    <td><?php echo date('d.m.Y H:i', strtotime($coupon['expires_at'])); ?></td>
                    <td>
                        <a href="edit_coupon.php?id=<?php echo $coupon['id']; ?>">Düzenle</a>
                        <a href="delete_coupon.php?id=<?php echo $coupon['id']; ?>" onclick="return confirm('Bu kuponu silmek istediğinizden emin misiniz?');" style="color: red;">Sil</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once(__DIR__ . '/../../templates/footer.php'); ?>