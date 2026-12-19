<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$users = [
    ['admin@chronos.local',  'Адміністратор Каталогу', 'Admin123!',  'admin'],
    ['olena@chronos.local',  'Олена Коваленко',        'User123!',   'user'],
    ['maksym@chronos.local', 'Максим Бондар',          'Client123!', 'user'],
];

$pdo->exec('DELETE FROM USER');

$stmt = $pdo->prepare(
    'INSERT INTO USER (Name, Password, `E-mail`, Role) VALUES (:name, :pass, :email, :role)'
);

foreach ($users as [$email, $name, $plainPass, $role]) {
    $stmt->execute([
        'name'  => $name,
        'pass'  => password_hash($plainPass, PASSWORD_DEFAULT),
        'email' => $email,
        'role'  => $role,
    ]);
}

echo 'Готово: 3 користувачів записано з реальними хешами.';