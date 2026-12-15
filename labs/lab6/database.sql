-- Перед импортом выберите базу site в phpMyAdmin.
CREATE TABLE IF NOT EXISTS news (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Учебные записи добавляются только при отсутствии новости с таким заголовком.
INSERT INTO news (title, content)
SELECT 'Открытие ИТ-лаборатории',
       'В университете открыта лаборатория для практических занятий по веб-технологиям.'
WHERE NOT EXISTS (
    SELECT 1 FROM news WHERE title = 'Открытие ИТ-лаборатории'
);

INSERT INTO news (title, content)
SELECT 'Старт осеннего семестра',
       'Студенты приступили к занятиям по дисциплине «Веб-программирование».'
WHERE NOT EXISTS (
    SELECT 1 FROM news WHERE title = 'Старт осеннего семестра'
);
