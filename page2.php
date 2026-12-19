<?php
session_start();

echo "Ви перейшли на другу сторінку. Виведемо на екран змінну, задану на першій сторінці: <br>";
echo isset($_SESSION['test'])
    ? htmlspecialchars($_SESSION['test'], ENT_QUOTES, 'UTF-8')
    : 'Змінну не задано';
echo "<br>";
?>
<a href="page3.php">Перейти на сторінку 3</a>