CREATE DATABASE IF NOT EXISTS variant_17 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE variant_17;

DROP TABLE IF EXISTS tickets;
DROP TABLE IF EXISTS contacts;
DROP TABLE IF EXISTS users;

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(191) NOT NULL,
    address VARCHAR(255) NOT NULL,
    working_hours VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(191) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO tickets (title, content, created_at, status) VALUES
('Замятие бумаги в принтере аудитории 304', 'Лазерный принтер на кафедре останавливает печать на втором листе и мигает индикатором ошибки подачи.', '2026-11-01 09:15:00', 'Решена'),
('Замена картриджа принтера в деканате', 'На распечатках ведомостей появились бледные вертикальные полосы, требуется установка нового картриджа.', '2026-11-02 10:30:00', 'Решена'),
('Нет доступа к Wi-Fi в корпусе №2', 'На третьем этаже учебная сеть не выдаёт IP-адрес ноутбукам студентов во время практических занятий.', '2026-11-03 11:00:00', 'В работе'),
('Обрыв кабеля локальной сети в классе 412', 'На рабочем месте №7 отсутствует соединение по Ethernet, разъём на настенной розетке повреждён.', '2026-11-03 11:00:00', 'В работе'),
('Не включается монитор на месте преподавателя', 'В аудитории 215 системный блок запускается, но экран остаётся чёрным после проверки кабеля HDMI.', '2026-11-05 14:20:00', 'Решена'),
('Установка PHP 8 и Git в компьютерном классе', 'Для лабораторных работ требуется обновить интерпретатор PHP и клиент Git на 14 учебных станциях.', '2026-11-06 16:00:00', 'Решена'),
('Проверка вывода тега <b>Тест</b> в заявке', 'Контрольная запись для проверки экранирования: строка <b>Тест</b> и кавычки "двойные" и ''одинарные'' должны выводиться текстом.', '2026-11-07 09:40:00', 'Новая'),
('Настройка микрофона для видеоконференции', 'В конференц-зале настольный микрофон передаёт сильный фоновый шум при подключении к проектору.', '2026-11-08 12:10:00', 'В работе'),
('Не работает проектор в поточной аудитории 101', 'Лампа проектора отключается через две минуты после старта, на экране появляется предупреждение о перегреве.', '2026-11-09 08:45:00', 'Новая'),
('Восстановление учётной записи "Библиотека"', 'Служебный компьютер в читальном зале не пускает в общую сетевую папку с электронным каталогом.', '2026-11-10 13:25:00', 'Решена'),
('Медленная работа принтера по сети в 308', 'Задание на печать PDF-файла уходит в очередь с задержкой более пяти минут после обновления драйвера.', '2026-11-11 15:10:00', 'В работе'),
('Калибровка интерактивной доски в аудитории 209', 'Стилус смещает точку касания вправо на несколько сантиметров, требуется повторная калибровка датчиков.', '2026-11-12 10:05:00', 'Новая');

INSERT INTO contacts (name, email, address, working_hours) VALUES
('Диспетчерская ИТ-поддержки', 'helpdesk@bsau.example.test', 'Главный корпус, каб. 114', 'Пн–Пт 08:30–17:30'),
('Инженеры компьютерных классов', 'labs-it@bsau.example.test', 'Учебный корпус №2, каб. 305', 'Пн–Сб 09:00–18:00');
