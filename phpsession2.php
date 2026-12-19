<?php
ini_set('session.use_cookies', '0');
ini_set('session.use_only_cookies', '0');

if (!empty($_POST['PHPSESSID']) && is_string($_POST['PHPSESSID'])) {
    $candidateId = trim($_POST['PHPSESSID']);
    if (preg_match('/^[-,a-zA-Z0-9]{1,128}$/', $candidateId)) {
        session_id($candidateId);
    }
}

session_start();
?>
<!DOCTYPE html>
<head>
    <title>Зчитування даних сеансу</title>
</head>
<body>
    <div style="text-align: center;">
        <h1>Зчитування даних сеансу</h1>
        <?php if (isset($_SESSION['temperature'])): ?>
            <p>Значення температури складає <?= htmlspecialchars((string)$_SESSION['temperature'], ENT_QUOTES, 'UTF-8') ?>.</p>
        <?php else: ?>
            <p>Дані сеансу не знайдено (перевірте передачу PHPSESSID).</p>
            <p><small>POST PHPSESSID: <?= htmlspecialchars((string)($_POST['PHPSESSID'] ?? 'порожньо'), ENT_QUOTES, 'UTF-8') ?> | Save path: <?= htmlspecialchars((string)session_save_path(), ENT_QUOTES, 'UTF-8') ?></small></p>
        <?php endif; ?>
    </div>
</body>
</html>