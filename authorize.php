<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$login = trim((string)($_POST['user_name'] ?? ''));
$pass  = (string)($_POST['user_pass'] ?? '');

if ($login === 'user' && $pass === '111') {
    session_regenerate_id(true);
    $_SESSION['logged_user'] = $login;

    header('Location: secretplace.php');
    exit;
}
?>
<!DOCTYPE html>
<head>
    <title>Помилка авторизації</title>
</head>
<body>
    <p>Ви ввели неправильний пароль!</p>
    <a href="index.php">Повернутися на сторінку входу</a>
</body>
</html>