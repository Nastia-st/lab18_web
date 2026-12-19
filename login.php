<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: catalog.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Заповніть E-mail і пароль.';
    } else {
        $stmt = $pdo->prepare('SELECT ID, Name, Password, `E-mail`, Role FROM USER WHERE `E-mail` = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, (string)$user['Password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']    = (int)$user['ID'];
            $_SESSION['user_name']  = (string)$user['Name'];
            $_SESSION['user_email'] = (string)$user['E-mail'];
            $_SESSION['user_role']  = (string)$user['Role'];

            header('Location: catalog.php');
            exit;
        }

        $error = 'Невірний E-mail або пароль.';
    }
}
?>
<!DOCTYPE html>
<head>
    <title>Вхід — Каталог годинників CHRONOS</title>
</head>
<body>
    <h1>Авторизація в каталозі годинників</h1>

    <?php if ($error !== ''): ?>
        <p style="color: #b00020;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form action="login.php" method="post">
        <label>
            E-mail:
            <input type="email" name="email" required autocomplete="username">
        </label><br><br>
        <label>
            Пароль:
            <input type="password" name="password" required autocomplete="current-password">
        </label><br><br>
        <button type="submit">Увійти</button>
    </form>
</body>
</html>