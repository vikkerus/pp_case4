<h1><?= htmlspecialchars($title) ?></h1>
<p><?= htmlspecialchars($content) ?></p>

<div class="contact">
    <p>Если у вас есть вопросы, предложения или замечания, пожалуйста, свяжитесь с нами любым удобным способом.</p>
    
    <form method="post" action="/contact">
        <div>
            <label for="name">Ваше имя:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="message">Сообщение:</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>
        <button type="submit">Отправить</button>
    </form>
</div>