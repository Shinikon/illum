<?php
// === Обработка POST-запроса ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    session_start();
    require_once 'config.php';

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        header('Location: login.php?error=' . urlencode('Заполните все поля'));
        exit;
    }

    $stmt = mysqli_prepare($connection, "SELECT id, username, email, password FROM users WHERE username = ?");
    if (!$stmt) {
        die('Ошибка подготовки запроса: ' . mysqli_error($connection));
    }

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user || !password_verify($password, $user['password'])) {
        header('Location: login.php?error=' . urlencode('Неверный логин или пароль.'));
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];

    if ($username === 'admin' && $password === 'education') {
        $_SESSION['is_admin'] = true;
    }

    header('Location: index.php');
    exit;
}

// === Показ HTML-формы (если не POST) ===
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Illuminos</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="modal-overlay">
        <div class="modal-content">
            <div class="modal-text-content">
                <h2>Sign In To <span>Illuminos</span></h2>

                <?php if (!empty($_GET['error'])): ?>
                    <div class="error"><?= htmlspecialchars($_GET['error']) ?></div>
                <?php endif; ?>

                <?php if (!empty($_GET['success'])): ?>
                    <div class="success"><?= htmlspecialchars($_GET['success']) ?></div>
                <?php endif; ?>

                <form action="/login.php" method="POST">
                    <input type="text" name="username" placeholder="USERNAME" required />
                    <input type="password" name="password" placeholder="PASSWORD" required />
                    <button type="submit">SIGN IN</button>
                </form>

                <div class="copy">
                    <p>Privacy Policy</p>
                    <p>Copyright 2025</p>
                </div>

                <p style="text-align: center; margin-top: 24px;">
                    <a href="register.php" style="color: #ca529a; text-decoration: none;">Регистрация</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>