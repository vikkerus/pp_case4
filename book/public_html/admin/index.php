<?php
require_once '../includes/auth.php';
requireAdmin();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Панель администратора</title>
</head>
<body>
    <h1>Администрирование</h1>
    <ul>
        <li><a href="books.php">Управление книгами</a></li>
        <li><a href="rentals.php">Управление арендами</a></li>
        <li><a href="users.php">Пользователи</a></li>
    </ul>
</body>
</html>