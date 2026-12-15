CREATE DATABASE IF NOT EXISTS site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE site;

CREATE TABLE news (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(50) NOT NULL,
    value VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO news (title, content, created_at) VALUES
('Открытие ИТ-лаборатории', 'В университете открыта новая лаборатория для практических занятий по веб-технологиям.', '2026-09-10 10:00:00'),
('Старт осеннего семестра', 'Студенты приступили к занятиям по дисциплине «Веб-программирование».', '2026-09-08 09:00:00'),
('Хакатон для студентов', 'Объявлен университетский хакатон по разработке цифровых сервисов.', '2026-09-05 12:00:00'),
('Вебинар по PHP', 'Проведен вебинар по основам серверной разработки на PHP.', '2026-09-01 15:00:00');

INSERT INTO contacts (label, value) VALUES
('Кафедра цифровых технологий', 'digital@bsau.ru'),
('Учебный отдел', '+7 (347) 228-07-18'),
('Адрес', 'г. Уфа, ул. 50-летия Октября, 34');
