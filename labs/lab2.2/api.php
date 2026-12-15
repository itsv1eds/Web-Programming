<?php
$product = ['name' => 'Клавиатура', 'price' => 1500];

if (isset($_GET['view'])) {
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><title>JSON ответ</title><style>body { font: 20px Arial, sans-serif; margin: 48px; } pre { background: #f3f6f8; padding: 18px; }</style></head>
<body><h1>JSON ответ api.php</h1><p>Content-Type: application/json; charset=utf-8</p><pre><?= htmlspecialchars(json_encode($product, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), ENT_QUOTES, 'UTF-8') ?></pre></body></html><?php
    exit;
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode($product, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
