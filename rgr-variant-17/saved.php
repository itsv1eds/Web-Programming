<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!isset($_SESSION['saved_tickets']) || !is_array($_SESSION['saved_tickets'])) {
    $_SESSION['saved_tickets'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPostCsrf();
    $action = field($_POST, 'action');
    $rawId = field($_POST, 'id');
    $id = positiveId($rawId);

    if ($action === null || !in_array($action, ['add', 'remove'], true) || $id === 0) {
        http_response_code(422);
        exit('Некорректные параметры действия.');
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare('SELECT id FROM tickets WHERE id = ?');
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            exit('Заявка не найдена.');
        }
        if (!in_array($id, $_SESSION['saved_tickets'], true)) {
            $_SESSION['saved_tickets'][] = $id;
        }
        $_SESSION['flash'] = 'Заявка добавлена в избранное.';
    } else {
        $_SESSION['saved_tickets'] = array_values(array_filter(
            $_SESSION['saved_tickets'],
            static fn($item) => (int) $item !== $id
        ));
        $_SESSION['flash'] = 'Заявка удалена из избранного.';
    }

    header('Location: saved.php', true, 303);
    exit;
}

$flash = is_string($_SESSION['flash'] ?? null) ? $_SESSION['flash'] : '';
unset($_SESSION['flash']);

$items = [];
if ($_SESSION['saved_tickets']) {
    $ids = array_values(array_unique(array_filter(array_map('intval', $_SESSION['saved_tickets']), static fn($v) => $v > 0)));
    if ($ids) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT id, title, content, created_at, status FROM tickets WHERE id IN ($placeholders) ORDER BY created_at DESC, id DESC");
        $stmt->execute($ids);
        $items = $stmt->fetchAll();
        $existingIds = array_map(static fn($row) => (int) $row['id'], $items);
        $_SESSION['saved_tickets'] = array_values(array_intersect($ids, $existingIds));
    }
}

$pageTitle = 'Избранное';
$currentPage = 'saved';
require __DIR__ . '/includes/header.php';
?>
<h1>Избранные заявки</h1>
<?php if ($flash !== ''): ?>
    <p class="status-ok" role="status"><?= e($flash) ?></p>
<?php endif; ?>

<?php if (!$items): ?>
    <p>В избранном пока нет заявок. Добавьте нужные записи из <a href="catalog.php">каталога</a>.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($items as $item): ?>
            <article class="card">
                <span class="<?= e(statusClass($item['status'])) ?>">Статус: <?= e($item['status']) ?></span>
                <h2><a href="detail.php?id=<?= (int) $item['id'] ?>"><?= e($item['title']) ?></a></h2>
                <p class="meta"><time datetime="<?= e($item['created_at']) ?>"><?= e($item['created_at']) ?></time></p>
                <p><?= e(shortText($item['content'])) ?></p>
                <div class="actions">
                    <a href="detail.php?id=<?= (int) $item['id'] ?>">Подробнее</a>
                    <form class="inline-form" method="post" action="saved.php">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                        <button type="submit">Убрать</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
