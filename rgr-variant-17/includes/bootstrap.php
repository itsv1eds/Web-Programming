<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'path' => '/',
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once dirname(__DIR__) . '/config.php';

$siteTitle = 'Технические заявки';
$perPage = 3;

function allowedStatuses(): array
{
    return ['Новая', 'В работе', 'Решена'];
}

function statusClass(string $status): string
{
    if ($status === 'Новая') {
        return 'tag tag-new';
    }
    if ($status === 'В работе') {
        return 'tag tag-work';
    }
    if ($status === 'Решена') {
        return 'tag tag-done';
    }
    return 'tag';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(array $source, string $key): ?string
{
    if (!array_key_exists($key, $source)) {
        return '';
    }
    if (!is_string($source[$key])) {
        return null;
    }
    return $source[$key];
}

function positiveId($value): int
{
    if (!is_int($value) && !is_string($value)) {
        return 0;
    }
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : (int) $id;
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function isValidCsrf($token): bool
{
    return is_string($token) && hash_equals(csrfToken(), $token);
}

function checkPostCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Метод не поддерживается.');
    }
    if (!isValidCsrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Неверный или устаревший CSRF-токен.');
    }
}

function currentUser(): ?array
{
    global $pdo;
    $id = $_SESSION['user_id'] ?? null;
    if (!is_int($id) || $id < 1) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        unset($_SESSION['user_id']);
        return null;
    }
    return $user;
}

function requireUser(): array
{
    $user = currentUser();
    if ($user === null) {
        header('Location: login.php', true, 303);
        exit;
    }
    return $user;
}

function requireAdmin(): array
{
    $user = requireUser();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Доступ запрещён. Требуются права администратора.');
    }
    return $user;
}

function ticketStats(array $items): array
{
    $total = count($items);
    if ($total === 0) {
        return [
            'total' => 0,
            'avg_title' => 0.0,
            'resolved_count' => 0,
            'resolved_percent' => null,
        ];
    }
    $sumLen = 0;
    $resolved = 0;
    foreach ($items as $item) {
        $sumLen += mb_strlen((string) $item['title'], 'UTF-8');
        if ($item['status'] === 'Решена') {
            $resolved++;
        }
    }
    return [
        'total' => $total,
        'avg_title' => round($sumLen / $total, 1),
        'resolved_count' => $resolved,
        'resolved_percent' => round(($resolved / $total) * 100, 1),
    ];
}

function validateTicketInput(?string $rawTitle, ?string $rawContent, ?string $rawStatus): array
{
    $errors = [];
    if ($rawTitle === null || $rawContent === null || $rawStatus === null) {
        return ['Некорректный тип переданных полей.'];
    }
    $title = trim($rawTitle);
    $content = trim($rawContent);
    $status = trim($rawStatus);

    if (!mb_check_encoding($title, 'UTF-8') || mb_strlen($title, 'UTF-8') < 3 || mb_strlen($title, 'UTF-8') > 120) {
        $errors[] = 'Заголовок должен содержать от 3 до 120 символов.';
    }
    if (!mb_check_encoding($content, 'UTF-8') || mb_strlen($content, 'UTF-8') < 20 || mb_strlen($content, 'UTF-8') > 3000) {
        $errors[] = 'Описание должно содержать от 20 до 3000 символов.';
    }
    if (!in_array($status, allowedStatuses(), true)) {
        $errors[] = 'Статус должен быть одним из значений: Новая, В работе, Решена.';
    }
    return $errors;
}

function shortText(string $text, int $limit = 140): string
{
    if (mb_strlen($text, 'UTF-8') <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit, 'UTF-8') . '…';
}
