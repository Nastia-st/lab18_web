<?php
declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id'], $_SESSION['user_role'])) {
    header('Location: login.php');
    exit;
}

$name  = htmlspecialchars((string)$_SESSION['user_name'], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars((string)$_SESSION['user_email'], ENT_QUOTES, 'UTF-8');
$role  = (string)$_SESSION['user_role'];
$isAdmin = ($role === 'admin');
?>
<!DOCTYPE html>
<head>
    <title>Каталог годинників — CHRONOS</title>
</head>
<body>
    <header>
        <p>
            Користувач: <strong><?= $name ?></strong> (<?= $email ?>) |
            Роль: <strong><?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?></strong>
        </p>
        <nav>
            <a href="catalog.php">Каталог годинників</a>
            <?php if ($isAdmin): ?>
                | <a href="admin_goods.php">Управління товарами (CRUD)</a>
                | <a href="admin_categories.php">Категорії</a>
                | <a href="admin_users.php">Користувачі</a>
            <?php else: ?>
                | <a href="cart.php">Кошик</a>
                | <a href="orders.php">Мої замовлення</a>
            <?php endif; ?>
            | <a href="logout.php">Вийти</a>
        </nav>
    </header>
    <hr>

    <main>
        <h1>Каталог годинників</h1>
        <?php if ($isAdmin): ?>
            <section>
                <h2>Панель адміністратора</h2>
                <ul>
                    <li>Додавання, редагування та видалення моделей годинників</li>
                    <li>Керування категоріями та наявністю на складі</li>
                    <li>Перегляд списку зареєстрованих користувачів</li>
                </ul>
            </section>
        <?php else: ?>
            <section>
                <h2>Особистий кабінет покупця</h2>
                <ul>
                    <li>Перегляд каталогу та фільтрація моделей</li>
                    <li>Додавання годинників у кошик і оформлення замовлення</li>
                </ul>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>