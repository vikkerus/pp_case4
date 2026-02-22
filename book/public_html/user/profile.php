<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];

// Активные аренды
$stmt = $pdo->prepare("
    SELECT t.*, b.title 
    FROM transactions t
    JOIN books b ON t.book_id = b.id
    WHERE t.user_id = ? AND t.status = 'active'
");
$stmt->execute([$userId]);
$activeRentals = $stmt->fetchAll();

// Купленные книги (purchase)
$stmt = $pdo->prepare("
    SELECT t.*, b.title 
    FROM transactions t
    JOIN books b ON t.book_id = b.id
    WHERE t.user_id = ? AND t.type = 'purchase'
");
$stmt->execute([$userId]);
$purchased = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Мой профиль</title>
</head>
<body>
    <h1>Личный кабинет</h1>
    <h2>Активные аренды</h2>
    <?php if ($activeRentals): ?>
        <ul>
            <?php foreach ($activeRentals as $rent): ?>
                <li><?= htmlspecialchars($rent['title']) ?> – до <?= $rent['end_date'] ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Нет активных аренд.</p>
    <?php endif; ?>

    <h2>Купленные книги</h2>
    <?php if ($purchased): ?>
        <ul>
            <?php foreach ($purchased as $item): ?>
                <li><?= htmlspecialchars($item['title']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Вы ещё не купили ни одной книги.</p>
    <?php endif; ?>
    <p><a href="catalog.php">Вернуться в каталог</a></p>
</body>
</html>