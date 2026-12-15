<?php
require __DIR__ . '/config.php';
$latestNews = $pdo->query('SELECT title, content, created_at FROM news ORDER BY created_at DESC LIMIT 3')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная - Мой сайт</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <nav>
        <a href="index.php">Главная</a>
        <a href="news.php">Новости</a>
        <a href="contacts.php">Контакты</a>
    </nav>

    <div class="container">
        <h1>Добро пожаловать на наш сайт!</h1>
        <p>Мы рады приветствовать вас на нашей главной странице. Здесь вы найдёте самую свежую информацию о нашей деятельности, новости и контактные данные.</p>
        <p>Наш сайт создан для того, чтобы делиться полезной информацией и быть на связи с нашими пользователями.</p>
        <p>Используйте меню навигации выше, чтобы перейти к другим разделам сайта:</p>
        <ul>
            <li><strong>Новости</strong> — актуальные события и обновления</li>
            <li><strong>Контакты</strong> — способы связаться с нами</li>
        </ul>

        <h2>Последние новости</h2>
        <?php foreach ($latestNews as $item): ?>
            <article>
                <h2><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="date"><?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><?= htmlspecialchars($item['content'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</body>
</html>
