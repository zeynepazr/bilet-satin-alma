<?php
require_once(__DIR__ . '/../../config/database.php');
include_once(__DIR__ . '/../../templates/header.php');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    echo "<div class='container'><p class='error'>Bu sayfaya erişim yetkiniz yok.</p></div>";
    include_once(__DIR__ . '/../../templates/footer.php');
    exit();
}
?>

<div class="container">
    <h2>Admin Kontrol Paneli</h2>
    <p>Aşağıdaki menüden yönetmek istediğiniz bölümü seçebilirsiniz.</p>
    <ul class="admin-menu">
        <li><a href="manage_companies.php">Firmaları Yönet</a></li>
        <li><a href="manage_company_admins.php">Firma Adminlerini Yönet</a></li>
        <li><a href="manage_coupons.php">İndirim Kuponlarını Yönet</a></li>
    </ul>
</div>

<?php include_once(__DIR__ . '/../../templates/footer.php'); ?>