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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $company_id = $_POST['company_id'];

    if (!empty($name) && !empty($email) && !empty($password) && !empty($company_id)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, company_id) VALUES (?, ?, ?, 'Firma Admin', ?)");
            $stmt->execute([$name, $email, $hashed_password, $company_id]);
            $success = "Firma Admin başarıyla eklendi.";
        } catch (PDOException $e) {
            $error = "Bu e-posta adresi zaten kullanılıyor veya bir hata oluştu.";
        }
    } else {
        $error = "Tüm alanların doldurulması zorunludur.";
    }
}

$stmt_admins = $pdo->query("
    SELECT users.id, users.name, users.email, companies.name as company_name
    FROM users
    JOIN companies ON users.company_id = companies.id
    WHERE users.role = 'Firma Admin'
    ORDER BY users.name ASC
");
$company_admins = $stmt_admins->fetchAll(PDO::FETCH_ASSOC);
$companies = $pdo->query("SELECT * FROM companies ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container">
    <h2>Firma Adminlerini Yönet</h2>
    <p><a href="index.php">&larr; Admin Paneline Geri Dön</a></p>

    <div class="form-container" style="margin-bottom: 30px;">
        <h3>Yeni Firma Admin Ekle</h3>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <?php if ($success): ?><p class="success"><?php echo $success; ?></p><?php endif; ?>
        <form action="manage_company_admins.php" method="post">
            <label for="name">Ad Soyad:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">E-posta:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Şifre:</label>
            <input type="password" id="password" name="password" required>

            <label for="company_id">Atanacak Firma:</label>
            <select id="company_id" name="company_id" required>
                <option value="">-- Firma Seçin --</option>
                <?php foreach ($companies as $company): ?>
                    <option value="<?php echo $company['id']; ?>"><?php echo htmlspecialchars($company['name']); ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" name="add_admin">Ekle</button>
        </form>
    </div>
    
    <?php
    $status = $_GET['status'] ?? '';
    if ($status === 'deleted') {
        echo '<p class="success">Firma Admin başarıyla silindi.</p>';
    } elseif ($status === 'updated') {
        echo '<p class="success">Firma Admin başarıyla güncellendi.</p>';
    }
    ?>

    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
    <?php if ($success): ?><p class="success"><?php echo $success; ?></p><?php endif; ?>


    <h3>Mevcut Firma Adminleri</h3>
    <table class="tickets-table">
        <thead>
            <tr>
                <th>Ad Soyad</th>
                <th>E-posta</th>
                <th>Atandığı Firma</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($company_admins as $admin): ?>
                <tr>
                    <td><?php echo htmlspecialchars($admin['name']); ?></td>
                    <td><?php echo htmlspecialchars($admin['email']); ?></td>
                    <td><?php echo htmlspecialchars($admin['company_name']); ?></td>
                    <td>
                        <a href="edit_company_admin.php?id=<?php echo $admin['id']; ?>">Düzenle</a>
                        <a href="delete_user.php?id=<?php echo $admin['id']; ?>" onclick="return confirm('Bu kullanıcıyı silmek istediğinizden emin misiniz?');" style="color: red;">Sil</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once(__DIR__ . '/../../templates/footer.php'); ?>