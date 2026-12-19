<?php
session_start();

if (isset($_SESSION['logged_user'])) {
    header('Location: secretplace.php');
    exit;
}
?>
<!DOCTYPE html>
<head>
    <title>Введіть пароль</title>
</head>
<body>
    <form action="authorize.php" method="post">
        Логін: <input type="text" name="user_name" required><br>
        Пароль: <input type="password" name="user_pass" required><br>
        <input type="submit" name="Submit" value="Увійти">
    </form>

    <?php if (isset($_GET['logged_out'])): ?>
        <p>Сеанс завершено.</p>
    <?php endif; ?>

    <form action="logout.php" method="post" style="margin-top: 12px;">
        <button type="submit">Logout</button>
    </form>
</body>
</html>