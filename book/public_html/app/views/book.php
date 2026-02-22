<h1><?= htmlspecialchars($book['title']) ?></h1>

<p><strong>Автор:</strong> <?= htmlspecialchars($book['author_name']) ?></p>
<p><strong>Категория:</strong> <?= htmlspecialchars($book['category_name']) ?></p>
<p><strong>Год:</strong> <?= $book['year'] ?></p>
<p><strong>Цена покупки:</strong> <?= $book['price'] ?> руб.</p>
<p><strong>Аренда:</strong></p>
<ul>
    <li>2 недели: <?= $book['rent_price_2weeks'] ?> руб.</li>
    <li>1 месяц: <?= $book['rent_price_month'] ?> руб.</li>
    <li>3 месяца: <?= $book['rent_price_3months'] ?> руб.</li>
</ul>

<?php if ($book['available']): ?>
    <h2>Оформить заказ</h2>
    <form method="post" action="/rent">
        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
        <div>
            <label>
                <input type="radio" name="type" value="purchase" required> Купить
            </label>
        </div>
        <div>
            <label>
                <input type="radio" name="type" value="rent" required> Арендовать
            </label>
        </div>
        <div id="rent-options" style="display:none; margin-left:20px;">
            <div>
                <label><input type="radio" name="duration" value="2weeks"> 2 недели</label>
            </div>
            <div>
                <label><input type="radio" name="duration" value="month"> 1 месяц</label>
            </div>
            <div>
                <label><input type="radio" name="duration" value="3months"> 3 месяца</label>
            </div>
        </div>
        <button type="submit">Оформить</button>
    </form>
    <script>
        document.querySelectorAll('input[name="type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('rent-options').style.display = this.value === 'rent' ? 'block' : 'none';
            });
        });
    </script>
<?php else: ?>
    <p>Книга временно недоступна.</p>
<?php endif; ?>

<p><a href="/catalog">← Вернуться в каталог</a></p>