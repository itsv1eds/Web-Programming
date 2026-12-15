# Лабораторная работа №13 — Авторизация и роли

Файлы:
- `access.php` — `auth_require_admin()`
- `admin.php` — защищённый CRUD новостей (проверка роли из БД + CSRF)
- `api-news.php` — JSON API с публичным GET и защищённым POST (401/403 + X-CSRF-Token)
- `news-app.html`, `news-app.js` — интерфейс с передачей токена и скрытием форм для не-администраторов
- `profile.php` — профиль со ссылкой на `admin.php` для роли `admin`
