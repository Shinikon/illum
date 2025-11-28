<?php
// === Обработка POST-запроса ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    require_once 'config.php';

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$email || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        header('Location: register.php?error=' . urlencode('Неверные данные'));
        exit;
    }

    $stmt = mysqli_prepare($connection, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_get_result($stmt)->num_rows > 0) {
        header('Location: register.php?error=' . urlencode('Email уже занят'));
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($connection, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hash);

    if (mysqli_stmt_execute($stmt)) {
        header('Location: login.php?success=' . urlencode('Регистрация успешна! Войдите.'));
        exit;
    } else {
        die('Ошибка вставки: ' . mysqli_error($connection));
    }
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
                <h2>Create Account on <span>Illuminos</span></h2>

                <?php if (!empty($_GET['error'])): ?>
                    <div class="error"><?= htmlspecialchars($_GET['error']) ?></div>
                <?php endif; ?>

                <?php if (!empty($_GET['success'])): ?>
                    <div class="success"><?= htmlspecialchars($_GET['success']) ?></div>
                <?php endif; ?>

                <form action="/register.php" method="POST">
                    <input type="text" name="username" placeholder="FULL NAME" required />
                    <input type="email" name="email" placeholder="EMAIL" required />
                    <input type="password" name="password" placeholder="PASSWORD" required />
                    <button type="submit">SIGN UP</button>
                </form>

                <div class="copy">
                    <p>Privacy Policy</p>
                    <p>Copyright 2025</p>
                </div>

                <p style="text-align: center; margin-top: 24px;">
                    <a href="login.php" style="color: #ca529a; text-decoration: none;">Уже есть аккаунт?</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>