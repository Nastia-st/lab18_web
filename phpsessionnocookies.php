<?php
ini_set('session.use_cookies', '0');
ini_set('session.use_only_cookies', '0');

session_start();
$_SESSION['temperature'] = '36.6';
$sid = session_id();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Передача ідентифікатора сеансу без cookies</title>
</head>
<body>
    <div style="text-align: center;">
        <h1>Передача ідентифікатора сеансу без cookies</h1>
        <p>Температура: <?= htmlspecialchars((string)$_SESSION['temperature'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Для відображення температури на наступній сторінці натисніть OK:</p>

        <form action="phpsession2.php" method="POST">
            <input type="hidden" name="PHPSESSID" value="<?= htmlspecialchars($sid, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">OK</button>
        </form>
    </div>
</body>
</html>