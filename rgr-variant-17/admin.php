<?php
require_once __DIR__ . '/includes/bootstrap.php';

requireAdmin();
header('Cache-Control: no-store');

function findTicket(PDO $pdo, int $id)
{
    $stmt = $pdo->prepare('SELECT id, title, content, status FROM tickets WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

$errors = [];
$id = 0;
$title = '';
$content = '';
$status = 'Новая';
$editing = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPostCsrf();
    $action = field($_POST, 'action');
    $rawId = field($_POST, 'id');
    $rawTitle = field($_POST, 'title');
    $rawContent = field($_POST, 'content');
    $rawStatus = field($_POST, 'status');

    if ($action === null || $rawId === null) {
        http_response_code(400);
        $errors[] = 'Некорректный формат данных формы.';
    } else {
        $id = positiveId($rawId);
        $editing = $action === 'update';
        if ($rawTitle !== null) {
            $title = $rawTitle;
        }
        if ($rawContent !== null) {
            $content = $rawContent;
        }
        if ($rawStatus !== null && $rawStatus !== '') {
            $status = $rawStatus;
        }

        if (!in_array($action, ['create', 'update', 'delete'], true)) {
            http_response_code(400);
            $errors[] = 'Неизвестное действие.';
        } elseif ($action !== 'create' && ($id === 0 || !findTicket($pdo, $id))) {
            http_response_code(404);
            $errors[] = 'Заявка не найдена.';
        }

        if (!$errors && in_array($action, ['create', 'update'], true)) {
            $valErrors = validateTicketInput($rawTitle, $rawContent, $rawStatus);
            if ($valErrors) {
                http_response_code(400);
                $errors = array_merge($errors, $valErrors);
            }
        }

        if (!$errors) {
            if ($action === 'create') {
                $stmt = $pdo->prepare('INSERT INTO tickets (title, content, status) VALUES (?, ?, ?)');
                $stmt->execute([trim($title), trim($content), trim($status)]);
            } elseif ($action === 'update') {
                $stmt = $pdo->prepare('UPDATE tickets SET title = ?, content = ?, status = ? WHERE id = ?');
                $stmt->execute([trim($title), trim($content), trim($status), $id]);
            } else {
                $stmt = $pdo->prepare('DELETE FROM tickets WHERE id = ?');
                $stmt->execute([$id]);
            }
            header('Location: admin.php', true, 303);
            exit;
        }
    }
} elseif (isset($_GET['edit'])) {
    $rawEdit = field($_GET, 'edit');
    $id = $rawEdit !== null ? positiveId($rawEdit) : 0;
    $item = $id > 0 ? findTicket($pdo, $id) : false;
    if (!$item) {
        http_response_code(404);
        $errors[] = 'Заявка для редактирования не найдена.';
    } else {
        $editing = true;
        $title = $item['title'];
        $content = $item['content'];
        $status = $item['status'];
    }
}

$tickets = $pdo->query('SELECT id, title, content, created_at, status FROM tickets ORDER BY created_at DESC, id DESC')->fetchAll();

$pageTitle = 'Управление заявками';
$currentPage = 'admin';
require __DIR__ . '/includes/header.php';
?>
<h1>Управление заявками</h1>

<?php foreach ($errors as $err): ?>
    <p class="alert" role="alert"><?= e($err) ?></p>
<?php endforeach; ?>

<h2><?= $editing ? 'Редактирование заявки #' . $id : 'Новая заявка' ?></h2>
<form method="post" action="admin.php">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
    <input type="hidden" name="id" value="<?= $id ?>">
    <p>
        <label>Заголовок (3–120 символов)<br>
            <input type="text" name="title" maxlength="120" required value="<?= e($title) ?>">
        </label>
    </p>
    <p>
        <label>Статус<br>
            <select name="status" required>
                <?php foreach (allowedStatuses() as $st): ?>
                    <option value="<?= e($st) ?>"<?= $status === $st ? ' selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
    </p>
    <p>
        <label>Описание (20–3000 символов)<br>
            <textarea name="content" rows="5" maxlength="3000" required><?= e($content) ?></textarea>
        </label>
    </p>
    <button type="submit"><?= $editing ? 'Сохранить изменения' : 'Добавить заявку' ?></button>
    <?php if ($editing): ?>
        <a href="admin.php">Отмена</a>
    <?php endif; ?>
</form>

<h2>Список всех заявок (<?= count($tickets) ?>)</h2>
<div class="grid">
    <?php foreach ($tickets as $item): ?>
        <article class="card">
            <span class="<?= e(statusClass($item['status'])) ?>">Статус: <?= e($item['status']) ?></span>
            <h3><?= e($item['title']) ?></h3>
            <p class="meta"><?= e($item['created_at']) ?></p>
            <p><?= e(shortText($item['content'])) ?></p>
            <div class="actions">
                <a href="admin.php?edit=<?= (int) $item['id'] ?>">Редактировать</a>
                <form class="inline-form" method="post" action="admin.php" onsubmit="return confirm('Удалить заявку?');">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                    <button type="submit">Удалить</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
