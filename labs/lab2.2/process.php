<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><title>Приветствие</title><style>body { font: 20px Arial, sans-serif; margin: 48px; }</style></head>
<body><?php $name = $_POST['name'] ?? ''; $safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
<h1>Здравствуйте, <?= $safeName ?>!</h1><p><a href="form.html">Вернуться к форме</a></p></body></html>
