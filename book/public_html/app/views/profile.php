<h1><?= htmlspecialchars($title) ?></h1>

<?php if (empty($transactions)): ?>
    <p>У вас пока нет операций.</p>
<?php else: ?>
    <h2>Ваши операции</h2>
    <table>
        <thead>
            <tr>
                <th>Книга</th>
                <th>Тип</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Дата начала</th>
                <th>Дата окончания</th>
                <th>Дата операции</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['book_title'] ?? 'Книга #' . $t['book_id']) ?></td>
                    <td><?= $t['type'] === 'purchase' ? 'Покупка' : 'Аренда' ?></td>
                    <td><?= $t['amount'] ?> руб.</td>
                    <td><?= $t['status'] ?></td>
                    <td><?= $t['start_date'] ?? '—' ?></td>
                    <td><?= $t['end_date'] ?? '—' ?></td>
                    <td><?= $t['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>