<?php
$news = [
    ['title' => 'Открытие ИТ-лаборатории', 'date' => '10.09.2026', 'views' => 320],
    ['title' => 'Старт осеннего семестра', 'date' => '08.09.2026', 'views' => 180],
    ['title' => 'Хакатон для студентов', 'date' => '05.09.2026', 'views' => 640],
    ['title' => 'Обновление учебного портала', 'date' => '03.09.2026', 'views' => 270],
    ['title' => 'Вебинар по PHP', 'date' => '01.09.2026', 'views' => 510],
];

$total = 0;
foreach ($news as $item) {
    $total += $item['views'];
}
$average = round($total / count($news), 1);

echo 'Общее число просмотров: ' . $total . '<br>';
echo 'Среднее число просмотров: ' . $average;
