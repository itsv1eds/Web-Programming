<?php
require __DIR__ . '/config.php';
$statement = $pdo->query('SELECT id, label, value FROM contacts ORDER BY id');
$contacts = $statement->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - Мой сайт</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <nav>
        <a href="index.php">Главная</a>
        <a href="news.php">Новости</a>
        <a href="contacts.php">Контакты</a>
    </nav>

    <div class="container">
        <h1>Наши контакты</h1>
        <p>Свяжитесь с нами любым удобным способом — мы всегда рады помочь!</p>

        <?php foreach ($contacts as $item): ?>
            <div class="contact-item">
                <span class="label"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>:</span>
                <?= htmlspecialchars($item['value'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
