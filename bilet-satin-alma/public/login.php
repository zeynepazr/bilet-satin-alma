<?php
require_once __DIR__ . '/../config/database.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Tüm alanlar zorunludur.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['company_id'] = $user['company_id'];
            header("Location: index.php");
            exit();
        } else {
            $error = 'Geçersiz e-posta veya şifre.';
        }
    }
}

include __DIR__ . '/../templates/header.php';
?>

<div class="form-container">
    <h2>Giriş Yap</h2>
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form action="login.php" method="post">
        <label for="email">E-posta:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="password">Şifre:</label>
        <input type="password" id="password" name="password" required>
        
        <button type="submit">Giriş Yap</button>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>