<?php
require_once __DIR__ . '/includes/bootstrap.php';

$rawId = field($_GET, 'id');
if ($rawId === null) {
    http_response_code(400);
    exit('Некорректный идентификатор заявки.');
}
$id = positiveId($rawId);
if ($id === 0) {
    http_response_code(400);
    exit('Идентификатор заявки должен быть положительным целым числом.');
}

$stmt = $pdo->prepare('SELECT id, title, content, created_at, status FROM tickets WHERE id = ?');
$stmt->execute([$id]);
$ticket = $stmt->fetch();

if (!$ticket) {
    http_response_code(404);
    $pageTitle = 'Заявка не найдена';
    $currentPage = 'catalog';
    require __DIR__ . '/includes/header.php';
    echo '<h1>Заявка не найдена</h1><p>Запрошенная запись отсутствует.</p><p><a href="catalog.php">Вернуться к каталогу</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$savedIds = isset($_SESSION['saved_tickets']) && is_array($_SESSION['saved_tickets']) ? $_SESSION['saved_tickets'] : [];
$isSaved = in_array((int) $ticket['id'], $savedIds, true);

$pageTitle = $ticket['title'];
$currentPage = 'catalog';
require __DIR__ . '/includes/header.php';
?>
<p><a href="catalog.php">← Вернуться к списку заявок</a></p>
<article class="card">
    <span class="<?= e(statusClass($ticket['status'])) ?>">Статус: <?= e($ticket['status']) ?></span>
    <h1><?= e($ticket['title']) ?></h1>
    <p class="meta">Дата создания: <time datetime="<?= e($ticket['created_at']) ?>"><?= e($ticket['created_at']) ?></time></p>
    <p><?= nl2br(e($ticket['content'])) ?></p>
    <div class="actions">
        <form class="inline-form" method="post" action="saved.php">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
            <input type="hidden" name="action" value="<?= $isSaved ? 'remove' : 'add' ?>">
            <button type="submit"><?= $isSaved ? 'Убрать из избранного' : 'Сохранить в избранное' ?></button>
        </form>
    </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
