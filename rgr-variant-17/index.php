<?php
require_once __DIR__ . '/includes/bootstrap.php';

$allTickets = $pdo->query('SELECT id, title, content, created_at, status FROM tickets ORDER BY created_at DESC, id DESC')->fetchAll();
$stats = ticketStats($allTickets);
$latest = array_slice($allTickets, 0, 3);

$pageTitle = 'Главная';
$currentPage = 'index';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1><?= e($siteTitle) ?></h1>
    <p>Учёт и отслеживание заявок на обслуживание аудиторий, компьютеров и учебного оборудования.</p>
    <a class="button" href="catalog.php">Перейти к списку заявок</a>
</section>

<section class="stats-bar" aria-label="Статистика заявок">
    <div class="stat-box">
        <span>Всего заявок</span>
        <strong><?= (int) $stats['total'] ?></strong>
    </div>
    <div class="stat-box">
        <span>Средняя длина заголовка</span>
        <strong><?= e((string) $stats['avg_title']) ?> симв.</strong>
    </div>
    <div class="stat-box">
        <span>Процент решённых заявок</span>
        <strong><?= $stats['resolved_percent'] === null ? 'Нет заявок' : e((string) $stats['resolved_percent']) . '%' ?></strong>
    </div>
</section>

<h2>Последние заявки</h2>
<?php if (!$latest): ?>
    <p>Заявок пока нет.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($latest as $item): ?>
            <article class="card">
                <span class="<?= e(statusClass($item['status'])) ?>">Статус: <?= e($item['status']) ?></span>
                <h3><a href="detail.php?id=<?= (int) $item['id'] ?>"><?= e($item['title']) ?></a></h3>
                <p class="meta"><time datetime="<?= e($item['created_at']) ?>"><?= e($item['created_at']) ?></time></p>
                <p><?= e(shortText($item['content'])) ?></p>
                <a href="detail.php?id=<?= (int) $item['id'] ?>">Подробнее</a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
