<h1><?= $title ?></h1>

<div class="sort">
    Сортировать по:
    <a href="?sort=title">Названию</a> |
    <a href="?sort=author">Автору</a> |
    <a href="?sort=category">Категории</a> |
    <a href="?sort=year">Году</a>
</div>

<div class="books">
    <?php foreach ($books as $book): ?>
        <div class="book-item">
            <h3><a href="/book/<?= $book['id'] ?>"><?= htmlspecialchars($book['title']) ?></a></h3>
            <p>Автор: <?= htmlspecialchars($book['author_name']) ?></p>
            <p>Категория: <?= htmlspecialchars($book['category_name']) ?></p>
            <p>Год: <?= $book['year'] ?></p>
            <p class="price">Цена покупки: <?= $book['price'] ?> руб.</p>
            <p>Аренда: 2 нед. - <?= $book['rent_price_2weeks'] ?> руб., 1 мес. - <?= $book['rent_price_month'] ?> руб., 3 мес. - <?= $book['rent_price_3months'] ?> руб.</p>
            <?php if ($book['available']): ?>
                <a href="/book/<?= $book['id'] ?>" class="btn">Подробнее</a>
            <?php else: ?>
                <span>Нет в наличии</span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>