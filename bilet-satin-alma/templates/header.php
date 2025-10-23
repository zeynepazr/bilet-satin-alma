<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilet Satın Alma Platformu</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">Bilet Platformu</a>
            <ul>
                <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="/bilet-satin-alma/public/my_tickets.php">Hesabım</a></li>

            <?php if ($_SESSION['user_role'] === 'Firma Admin'): ?>
                <li><a href="/bilet-satin-alma/public/company_admin/index.php">Firma Paneli</a></li>
            <?php endif; ?>
            
            <?php if ($_SESSION['user_role'] === 'Firma Admin'): ?>
                <li><a href="/bilet-satin-alma/public/company_admin/index.php">Firma Paneli</a></li>
            <?php elseif ($_SESSION['user_role'] === 'Admin'): ?>
                <li><a href="/bilet-satin-alma/public/admin/index.php">Admin Paneli</a></li>
            <?php endif; ?>

            <li><a href="/bilet-satin-alma/public/logout.php">Çıkış Yap</a></li>
        <?php else: ?> 
            <li><a href="login.php">Giriş Yap</a></li>
            <li><a href="register.php">Kayıt Ol</a></li>
        <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main>