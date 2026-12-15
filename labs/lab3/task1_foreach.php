<?php
$news = [
    ['title' => 'Открытие ИТ-лаборатории', 'date' => '10.09.2026', 'views' => 320],
    ['title' => 'Старт осеннего семестра', 'date' => '08.09.2026', 'views' => 180],
    ['title' => 'Хакатон для студентов', 'date' => '05.09.2026', 'views' => 640],
    ['title' => 'Обновление учебного портала', 'date' => '03.09.2026', 'views' => 270],
    ['title' => 'Вебинар по PHP', 'date' => '01.09.2026', 'views' => 510],
];

$number = 1;
foreach ($news as $item) {
    echo $number . '. ' . $item['title'] . ' (' . $item['date'] . '), просмотры: ' . $item['views'] . "<br>";
    $number++;
}
