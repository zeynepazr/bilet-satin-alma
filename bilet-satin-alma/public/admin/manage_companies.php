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

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'deleted') $success = "Firma başarıyla silindi.";
    if ($_GET['status'] === 'updated') $success = "Firma başarıyla güncellendi.";
    if ($_GET['status'] === 'delete_error') $error = $_GET['msg'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_company'])) {
    $company_name = trim($_POST['company_name']);
    if (!empty($company_name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO companies (name) VALUES (?)");
            $stmt->execute([$company_name]);
            $success = "Firma başarıyla eklendi.";
        } catch (PDOException $e) {
            $error = "Bu firma adı zaten mevcut veya bir hata oluştu.";
        }
    } else {
        $error = "Firma adı boş bırakılamaz.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_company'])) {
    $company_name = trim($_POST['company_name']);
    $company_id = $_POST['company_id'];
    if (!empty($company_name) && !empty($company_id)) {
        try {
            $stmt = $pdo->prepare("UPDATE companies SET name = ? WHERE id = ?");
            $stmt->execute([$company_name, $company_id]);
            header("Location: manage_companies.php?status=updated");
            exit();
        } catch (PDOException $e) {
            $error = "Bu firma adı zaten mevcut veya bir hata oluştu.";
        }
    } else {
        $error = "Firma adı boş bırakılamaz.";
    }
}

$edit_company = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM companies WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $edit_company = $stmt->fetch(PDO::FETCH_ASSOC);
}

$companies = $pdo->query("SELECT * FROM companies ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h2>Firmaları Yönet</h2>
    <p><a href="index.php">&larr; Admin Paneline Geri Dön</a></p>

    <?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <?php if ($success): ?><p class="success"><?php echo htmlspecialchars($success); ?></p><?php endif; ?>

    <?php if ($edit_company): ?>
        <div class="form-container" style="margin-bottom: 30px; border: 1px solid #007bff;">
            <h3>"<?php echo htmlspecialchars($edit_company['name']); ?>" Firmasını Düzenle</h3>
            <form action="manage_companies.php" method="post">
                <input type="hidden" name="company_id" value="<?php echo $edit_company['id']; ?>">
                <label for="company_name">Yeni Firma Adı:</label>
                <input type="text" id="company_name" name="company_name" value="<?php echo htmlspecialchars($edit_company['name']); ?>" required>
                <button type="submit" name="update_company">Güncelle</button>
                <a href="manage_companies.php" style="margin-left: 10px;">İptal</a>
            </form>
        </div>
    <?php else: ?>
        <div class="form-container" style="margin-bottom: 30px;">
            <h3>Yeni Firma Ekle</h3>
            <form action="manage_companies.php" method="post">
                <label for="company_name">Firma Adı:</label>
                <input type="text" id="company_name" name="company_name" required>
                <button type="submit" name="add_company">Ekle</button>
            </form>
        </div>
    <?php endif; ?>

    <h3>Mevcut Firmalar</h3>
    <table class="tickets-table">
        <thead> <tr> <th>ID</th> <th>Firma Adı</th> <th>İşlemler</th> </tr> </thead>
        <tbody>
            <?php foreach ($companies as $company): ?>
                <tr>
                    <td><?php echo $company['id']; ?></td>
                    <td><?php echo htmlspecialchars($company['name']); ?></td>
                    <td>
                        <a href="manage_companies.php?action=edit&id=<?php echo $company['id']; ?>">Düzenle</a>
                        <a href="delete_company.php?id=<?php echo $company['id']; ?>" onclick="return confirm('Bu firmayı silmek istediğinizden emin misiniz? Dikkat: Firmaya ait sefer veya admin varsa silinemez!');" style="color: red;">Sil</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once(__DIR__ . '/../../templates/footer.php'); ?>