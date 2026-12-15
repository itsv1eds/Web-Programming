# Лабораторная работа №12 — Аутентификация

Файлы:
- `config.php`, `bootstrap.php`, `schema.sql` — подключение к БД `site`, сессия и CSRF
- `register.php` — регистрация со ссылкой на вход
- `auth.php` — `auth_user()` и `auth_require_user()`
- `login.php` — вход с `password_verify()` и `session_regenerate_id(true)`
- `profile.php`, `account-help.php` — закрытые страницы профиля
- `logout.php` — выход через POST и CSRF
