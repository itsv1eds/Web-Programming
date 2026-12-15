-- В phpMyAdmin сначала выберите базу site. Старые новости не удаляются.
CREATE TABLE IF NOT EXISTS news (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO news (title, content)
SELECT 'Кружок рисования ЛР8', 'По средам рисуем открытки.'
WHERE NOT EXISTS (SELECT 1 FROM news WHERE title = 'Кружок рисования ЛР8');

INSERT INTO news (title, content)
SELECT 'Спорт ЛР8', 'В пятницу проводим эстафету.'
WHERE NOT EXISTS (SELECT 1 FROM news WHERE title = 'Спорт ЛР8');

INSERT INTO news (title, content)
SELECT 'Кружок робототехники ЛР8', 'Собираем учебную модель.'
WHERE NOT EXISTS (SELECT 1 FROM news WHERE title = 'Кружок робототехники ЛР8');
