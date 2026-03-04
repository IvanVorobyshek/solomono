<?php

declare(strict_types=1);

error_reporting(E_ALL);

require dirname(__DIR__) . '/vendor/autoload.php';

$builder = new App\CategoryTreeBuilder();
$start = microtime(true);
$tree = $builder->build();
$time = round((microtime(true) - $start) * 1000);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завдання 2 — дерево категорій</title>
    <style>
        body { font-family: sans-serif; margin: 1rem; }
        pre { background: #f5f5f5; padding: 1rem; overflow: auto; max-height: 80vh; }
        .meta { margin-bottom: 1rem; color: #666; }
    </style>
</head>
<body>
    <div class="meta">
        Час виконання: <strong><?= $time ?> ms</strong>
        (ліміт 2000 ms). Кількість кореневих категорій: <?= count($tree) ?>.
    </div>
    <pre><?= htmlspecialchars(json_encode($tree, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
</body>
</html>