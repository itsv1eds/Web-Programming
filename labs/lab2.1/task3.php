<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><title>Задание 3</title><style>body { font: 20px Arial, sans-serif; margin: 48px; } li { margin: 8px 0; }</style></head>
<body><?php
$grades = [5, 4, 5, 3, 4];
function getGradeLabel(int $grade): string { return match ($grade) { 5 => 'Отлично', 4 => 'Хорошо', 3 => 'Удовлетворительно', 2 => 'Неудовлетворительно', default => 'Неизвестная оценка' }; }
?><h1>Расшифровка оценок</h1><ul><?php foreach ($grades as $grade): ?><li><?= $grade ?> — <?= getGradeLabel($grade) ?></li><?php endforeach; ?></ul></body></html>
