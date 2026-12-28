<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/functions.php';
startSecureSession();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $pdo = getPDO();
    $stmt = $pdo->prepare(
        'SELECT id, name, email, password_hash, role, ref_id
FROM app_users
WHERE email = :email
LIMIT 1'
    );
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['ref_id'] = $user['ref_id'];
        header('Location: /keamanan_kursus/dashboard.php');
        exit;
    }
    $error = 'Email atau password salah.';
}
?>

<h2>Login</h2>
<?php if ($error !== ''): ?>
    <p style="color:red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password"
        required><br><br>
    <button type="submit">Login</button>
    <p>Belum punya akun ? Daftar <a href="register.php">disini</a></p>
</form>