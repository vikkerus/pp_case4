<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Сортировка
$sort = $_GET['sort'] ?? 'title';
$allowed_sorts = ['title', 'author', 'category', 'year'];
if (!in_array($sort, $allowed_sorts)) $sort = 'title';

$sql = "SELECT books.*, authors.name as author_name, categories.name as category_name 
        FROM books 
        LEFT JOIN authors ON books.author_id = authors.id 
        LEFT JOIN categories ON books.category_id = categories.id 
        ORDER BY $sort";
$stmt = $pdo->query($sql);
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Каталог книг</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <h1>Каталог книг</h1>
    <div>
        Сортировать по:
        <a href="?sort=title">Названию</a> |
        <a href="?sort=author">Автору</a> |
        <a href="?sort=category">Категории</a> |
        <a href="?sort=year">Году</a>
    </div>
    <div class="books">
        <?php foreach ($books as $book): ?>
            <div class="book">
                <h3><?= htmlspecialchars($book['title']) ?></h3>
                <p>Автор: <?= htmlspecialchars($book['author_name']) ?></p>
                <p>Категория: <?= htmlspecialchars($book['category_name']) ?></p>
                <p>Год: <?= $book['year'] ?></p>
                <p>Цена покупки: <?= $book['price'] ?> руб.</p>
                <p>Аренда: 2 недели – <?= $book['rent_price_2weeks'] ?> руб., месяц – <?= $book['rent_price_month'] ?> руб., 3 месяца – <?= $book['rent_price_3months'] ?> руб.</p>
                <?php if ($book['available']): ?>
                    <a href="rent.php?book_id=<?= $book['id'] ?>">Арендовать / Купить</a>
                <?php else: ?>
                    <span>Нет в наличии</span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>