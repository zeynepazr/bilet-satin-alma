<?php
require_once(__DIR__ . '/../../config/database.php');
include_once(__DIR__ . '/../../templates/header.php');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    exit('Erişim yetkiniz yok.');
}

$coupon_id = $_GET['id'] ?? null;
if (!$coupon_id) {
    exit('Kupon ID\'si belirtilmedi.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim(strtoupper($_POST['code']));
    $discount_rate = filter_var($_POST['discount_rate'], FILTER_VALIDATE_INT);
    $usage_limit = filter_var($_POST['usage_limit'], FILTER_VALIDATE_INT);
    $expires_at = $_POST['expires_at'];

    $stmt = $pdo->prepare("UPDATE coupons SET code = ?, discount_rate = ?, usage_limit = ?, expires_at = ? WHERE id = ?");
    $stmt->execute([$code, $discount_rate, $usage_limit, $expires_at, $coupon_id]);

    header("Location: manage_coupons.php?status=updated");
    exit();
}

$stmt_coupon = $pdo->prepare("SELECT * FROM coupons WHERE id = ?");
$stmt_coupon->execute([$coupon_id]);
$coupon = $stmt_coupon->fetch(PDO::FETCH_ASSOC);

if (!$coupon) {
    exit("Kupon bulunamadı.");
}
?>

<div class="container">
    <h2>Kuponu Düzenle: <?php echo htmlspecialchars($coupon['code']); ?></h2>
    <p><a href="manage_coupons.php">&larr; Listeye Geri Dön</a></p>

    <form class="form-container" action="edit_coupon.php?id=<?php echo $coupon['id']; ?>" method="post">
        <label for="code">Kupon Kodu:</label>
        <input type="text" id="code" name="code" value="<?php echo htmlspecialchars($coupon['code']); ?>" required>

        <label for="discount_rate">İndirim Oranı (%):</label>
        <input type="number" id="discount_rate" name="discount_rate" min="1" max="100" value="<?php echo htmlspecialchars($coupon['discount_rate']); ?>" required>

        <label for="usage_limit">Kullanım Limiti:</label>
        <input type="number" id="usage_limit" name="usage_limit" min="1" value="<?php echo htmlspecialchars($coupon['usage_limit']); ?>" required>

        <label for="expires_at">Son Kullanma Tarihi:</label>
        <input type="datetime-local" id="expires_at" name="expires_at" value="<?php echo date('Y-m-d\TH:i', strtotime($coupon['expires_at'])); ?>" required>

        <button type="submit">Güncelle</button>
    </form>
</div>

<?php include_once(__DIR__ . '/../../templates/footer.php'); ?>