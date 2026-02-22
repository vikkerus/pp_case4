<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireLogin();

$book_id = $_GET['book_id'] ?? 0;
$error = '';

// Получаем информацию о книге
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if (!$book) {
    die('Книга не найдена');
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type']; // purchase или rent
    $duration = $_POST['duration'] ?? null; // 2weeks, month, 3months
    $userId = $_SESSION['user_id'];

    // Определяем цену
    if ($type === 'purchase') {
        $amount = $book['price'];
        $rent_duration = null;
        $start_date = null;
        $end_date = null;
    } else {
        switch ($duration) {
            case '2weeks':
                $amount = $book['rent_price_2weeks'];
                $end_date = date('Y-m-d', strtotime('+14 days'));
                break;
            case 'month':
                $amount = $book['rent_price_month'];
                $end_date = date('Y-m-d', strtotime('+1 month'));
                break;
            case '3months':
                $amount = $book['rent_price_3months'];
                $end_date = date('Y-m-d', strtotime('+3 months'));
                break;
            default:
                $error = 'Неверный срок аренды';
        }
        $start_date = date('Y-m-d');
    }

    if (!$error) {
        $insert = $pdo->prepare("
            INSERT INTO transactions (user_id, book_id, type, rent_duration, start_date, end_date, amount, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'active')
        ");
        $insert->execute([$userId, $book_id, $type, $duration, $start_date ?? null, $end_date ?? null, $amount]);

        header('Location: profile.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Аренда / покупка</title>
</head>
<body>
    <h1><?= htmlspecialchars($book['title']) ?></h1>
    <?php if ($error): ?>
        <p style="color:red"><?= $error ?></p>
    <?php endif; ?>
    <form method="post">
        <label>
            <input type="radio" name="type" value="purchase" required> Купить (<?= $book['price'] ?> руб.)
        </label><br>
        <label>
            <input type="radio" name="type" value="rent" required> Арендовать
        </label><br>
        <div id="rent_options" style="display:none;">
            <label>
                <input type="radio" name="duration" value="2weeks"> 2 недели (<?= $book['rent_price_2weeks'] ?> руб.)
            </label><br>
            <label>
                <input type="radio" name="duration" value="month"> Месяц (<?= $book['rent_price_month'] ?> руб.)
            </label><br>
            <label>
                <input type="radio" name="duration" value="3months"> 3 месяца (<?= $book['rent_price_3months'] ?> руб.)
            </label><br>
        </div>
        <button type="submit">Оформить</button>
    </form>
    <script>
        document.querySelectorAll('input[name="type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('rent_options').style.display = this.value === 'rent' ? 'block' : 'none';
            });
        });
    </script>
</body>
</html>