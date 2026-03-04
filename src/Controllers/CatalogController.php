<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\SortOrder;

class CatalogController
{
    public function __construct(
        private CategoryRepository $categoryRepository,
        private ProductRepository $productRepository, 
    ){ }

    public function index(): void
    {
        $categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : null;
        $sort = SortOrder::normalize($_GET['sort'] ?? null);

        $categories = $this->categoryRepository->findAllWithProductsCount();
        $products = $this->productRepository->findByCategory($categoryId, $sort);

        $categoriesJson = array_map(
            fn($c) => ['id' => $c->id, 'name' => $c->name, 'products_count' => $c->productsCount],
            $categories
        );
        $productsJson = array_map(fn($p) => $p->toArray(), $products);

        $initialData = [
            'categories'   => $categoriesJson,
            'products'     => $productsJson,
            'category_id'  => $categoryId,
            'sort'         => $sort,
        ];

        $labels = SortOrder::labels();

        require dirname(__DIR__, 2) . '/views/catalog.php';
    }

    public function products(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== ''
            ? (int) $_GET['category_id']
            : null;
        $sort = SortOrder::normalize($_GET['sort'] ?? null);

        $products = $this->productRepository->findByCategory($categoryId, $sort);
        echo json_encode(array_map(fn($p) => $p->toArray(), $products));
    }
}