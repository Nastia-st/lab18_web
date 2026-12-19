<?php
session_start();

if (!isset($_SESSION['logged_user'])) {
    header('Location: index.php');
    exit;
}

$user = htmlspecialchars((string)$_SESSION['logged_user'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Закритий розділ</title>
</head>
<body>
    <p>Вітаємо, <?= $user ?>, ви перейшли на закриту сторінку сайта!!!</p>
    <button type="button" onclick="window.location.href='logout.php'">Logout</button>
</body>
</html>