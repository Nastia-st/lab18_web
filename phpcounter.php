<?php
session_start();

if (!isset($_SESSION['count'])) {
    $_SESSION['count'] = 1;
} else {
    $_SESSION['count']++;
}

$count = (int)$_SESSION['count'];
?>
<!DOCTYPE html>
<head>
    <title>Лічильник відвідувань</title>
</head>
<body>
    <div style="text-align: center;">
        <h1>Лічильник відвідувань</h1>
        <p>Цю сторінку відвідували <?= htmlspecialchars((string)$count, ENT_QUOTES, 'UTF-8') ?> разів.</p>
    </div>
</body>
</html>