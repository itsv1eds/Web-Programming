<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><title>Задание 2</title><style>body { font: 20px Arial, sans-serif; margin: 48px; } li { margin: 8px 0; }</style></head>
<body><?php $grades = [5, 4, 5, 3, 4]; $average = round(array_sum($grades) / count($grades), 2); ?>
<h1>Оценки</h1><ul><?php foreach ($grades as $grade): ?><li><?= $grade ?></li><?php endforeach; ?></ul>
<p><strong>Средний балл:</strong> <?= $average ?></p></body></html>
