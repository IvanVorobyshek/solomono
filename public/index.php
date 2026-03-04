<?php

declare(strict_types=1);

error_reporting(E_ALL);

require dirname(__DIR__) . '/vendor/autoload.php';

$controller = new \App\Controllers\CatalogController(
    new \App\Repositories\CategoryRepository(),
    new \App\Repositories\ProductRepository(),
);

$action = $_GET['action'] ?? 'index';
$contentType = $_SERVER['CONTENT_TYPE'] ?? ($_SERVER['HTTP_CONTENT_TYPE'] ?? '');

if ($action === 'products' && stripos($contentType, 'application/json') === 0) {
    $controller->products();
} else {
    $controller->index();
}