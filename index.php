<?php include 'includes/header.php'; ?>

    <h2>Форма обратной связи</h2>

    <form action="https://httpbin.org/post" method="POST">
        <input type="text" name="username" placeholder="Имя" required>
        <input type="email" name="email" placeholder="E-mail" required>

        <select name="type">
            <option value="Жалоба">Жалоба</option>
            <option value="Предложение">Предложение</option>
            <option value="Благодарность">Благодарность</option>
        </select>

        <textarea name="message" placeholder="Текст обращения" required></textarea>

        <div>
            <label><input type="checkbox" name="reply[]" value="sms"> СМС</label>
            <label><input type="checkbox" name="reply[]" value="email"> E-mail</label>
        </div>

        <button type="submit">Отправить</button>
    </form>

    <a href="page2.php" class="button-link">Перейти на страницу 2</a>

<?php include 'includes/footer.php'; ?>
