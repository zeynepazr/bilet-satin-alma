<?php
require_once __DIR__ . '/../config/database.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Tüm alanlar zorunludur.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Bu e-posta adresi zaten kayıtlı.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashed_password])) {
                header("Location: login.php");
                exit();
            } else {
                $error = 'Kayıt sırasında bir hata oluştu.';
            }
        }
    }
}

include __DIR__ . '/../templates/header.php';
?>

<div class="form-container">
    <h2>Kayıt Ol</h2>
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form action="register.php" method="post">
        <label for="name">Ad Soyad:</label>
        <input type="text" id="name" name="name" required>
        
        <label for="email">E-posta:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="password">Şifre:</label>
        <input type="password" id="password" name="password" required>
        
        <button type="submit">Kayıt Ol</button>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>