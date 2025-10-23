<?php
require_once(__DIR__ . '/../../config/database.php');
include_once(__DIR__ . '/../../templates/header.php');


if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    
    exit('Erişim yetkiniz yok.');
}

$user_id_to_edit = $_GET['id'] ?? null;
if (!$user_id_to_edit) {
    exit('Kullanıcı ID\'si belirtilmedi.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $company_id = $_POST['company_id'];

    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ?, company_id = ? WHERE id = ? AND role = 'Firma Admin'");
        $stmt->execute([$name, $email, $hashed_password, $company_id, $user_id_to_edit]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, company_id = ? WHERE id = ? AND role = 'Firma Admin'");
        $stmt->execute([$name, $email, $company_id, $user_id_to_edit]);
    }
    header("Location: manage_company_admins.php?status=updated");
    exit();
}

$stmt_user = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'Firma Admin'");
$stmt_user->execute([$user_id_to_edit]);
$admin_user = $stmt_user->fetch(PDO::FETCH_ASSOC);

if (!$admin_user) {
    exit("Firma Admin bulunamadı.");
}

$companies = $pdo->query("SELECT * FROM companies ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container">
    <h2>Firma Admin Düzenle: <?php echo htmlspecialchars($admin_user['name']); ?></h2>
    <p><a href="manage_company_admins.php">&larr; Listeye Geri Dön</a></p>

    <form class="form-container" action="edit_company_admin.php?id=<?php echo $admin_user['id']; ?>" method="post">
        <label for="name">Ad Soyad:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($admin_user['name']); ?>" required>

        <label for="email">E-posta:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($admin_user['email']); ?>" required>

        <label for="password">Yeni Şifre (Değiştirmek istemiyorsanız boş bırakın):</label>
        <input type="password" id="password" name="password">

        <label for="company_id">Atanacak Firma:</label>
        <select id="company_id" name="company_id" required>
            <?php foreach ($companies as $company): ?>
                <option value="<?php echo $company['id']; ?>" <?php if ($company['id'] == $admin_user['company_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($company['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Güncelle</button>
    </form>
</div>

<?php include_once(__DIR__ . '/../../templates/footer.php'); ?>