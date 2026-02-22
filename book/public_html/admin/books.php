<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

// Добавление книги
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = $_POST['title'];
    $author_id = $_POST['author_id'] ?: null;
    $category_id = $_POST['category_id'] ?: null;
    $year = $_POST['year'] ?: null;
    $price = $_POST['price'];
    $rent_2w = $_POST['rent_2weeks'];
    $rent_m = $_POST['rent_month'];
    $rent_3m = $_POST['rent_3months'];
    $available = isset($_POST['available']) ? 1 : 0;

    $stmt = $pdo->prepare("
        INSERT INTO books (title, author_id, category_id, year, price, rent_price_2weeks, rent_price_month, rent_price_3months, available)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$title, $author_id, $category_id, $year, $price, $rent_2w, $rent_m, $rent_3m, $available]);
    header('Location: books.php');
    exit;
}

// Получаем все книги для отображения
$books = $pdo->query("
    SELECT books.*, authors.name as author_name, categories.name as category_name
    FROM books
    LEFT JOIN authors ON books.author_id = authors.id
    LEFT JOIN categories ON books.category_id = categories.id
    ORDER BY books.id DESC
")->fetchAll();

// Для выпадающих списков
$authors = $pdo->query("SELECT * FROM authors ORDER BY name")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Управление книгами</title>
</head>
<body>
    <h1>Книги</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Автор</th>
            <th>Категория</th>
            <th>Год</th>
            <th>Цена</th>
            <th>Аренда 2н</th>
            <th>Аренда 1м</th>
            <th>Аренда 3м</th>
            <th>Доступна</th>
            <th>Действия</th>
        </tr>
        <?php foreach ($books as $book): ?>
        <tr>
            <td><?= $book['id'] ?></td>
            <td><?= htmlspecialchars($book['title']) ?></td>
            <td><?= htmlspecialchars($book['author_name']) ?></td>
            <td><?= htmlspecialchars($book['category_name']) ?></td>
            <td><?= $book['year'] ?></td>
            <td><?= $book['price'] ?></td>
            <td><?= $book['rent_price_2weeks'] ?></td>
            <td><?= $book['rent_price_month'] ?></td>
            <td><?= $book['rent_price_3months'] ?></td>
            <td><?= $book['available'] ? 'Да' : 'Нет' ?></td>
            <td>
                <a href="book_edit.php?id=<?= $book['id'] ?>">Редактировать</a> |
                <a href="book_delete.php?id=<?= $book['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Добавить книгу</h2>
    <form method="post">
        <p>
            <label>Название: <input type="text" name="title" required></label>
        </p>
        <p>
            <label>Автор: 
                <select name="author_id">
                    <option value="">-- выберите автора --</option>
                    <?php foreach ($authors as $author): ?>
                        <option value="<?= $author['id'] ?>"><?= htmlspecialchars($author['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            (можно добавить автора отдельно)
        </p>
        <p>
            <label>Категория:
                <select name="category_id">
                    <option value="">-- выберите категорию --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>Год: <input type="number" name="year"></label>
        </p>
        <p>
            <label>Цена покупки: <input type="number" step="0.01" name="price" required></label>
        </p>
        <p>
            <label>Аренда 2 недели: <input type="number" step="0.01" name="rent_2weeks" required></label>
        </p>
        <p>
            <label>Аренда месяц: <input type="number" step="0.01" name="rent_month" required></label>
        </p>
        <p>
            <label>Аренда 3 месяца: <input type="number" step="0.01" name="rent_3months" required></label>
        </p>
        <p>
            <label><input type="checkbox" name="available" checked> Доступна для аренды/покупки</label>
        </p>
        <p>
            <button type="submit" name="add">Добавить</button>
        </p>
    </form>
</body>
</html>